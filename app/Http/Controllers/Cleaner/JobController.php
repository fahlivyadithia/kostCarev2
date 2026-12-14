<?php

namespace App\Http\Controllers\Cleaner;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Order;
use App\Models\WorkEvidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    public function index()
    {
        $availableOrders = Order::with(['service', 'user'])
            ->where('status', 'verified')->whereDoesntHave('assignment')
            ->orderBy('order_date')->paginate(10, ['*'], 'available_page');
        $assignments = Assignment::with(['order.service', 'order.user'])
            ->where('cleaner_id', auth()->id())->latest()->paginate(10, ['*'], 'jobs_page');

        return view('cleaner.jobs.index', compact('availableOrders', 'assignments'));
    }

    public function show(Assignment $assignment)
    {
        $this->authorizeAssignment($assignment);
        $assignment->load(['order.service', 'order.user', 'evidence']);

        return view('cleaner.jobs.show', compact('assignment'));
    }

    public function accept(Order $order)
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedOrder->status === 'verified' && ! $lockedOrder->assignment()->exists(), 409, 'Pekerjaan sudah diambil atau tidak tersedia.');
            Assignment::create([
                'order_id' => $lockedOrder->id,
                'cleaner_id' => auth()->id(),
                'accepted_at' => now(),
                'status' => 'diterima',
            ]);
        });

        return redirect()->route('cleaner.jobs.index')->with('success', 'Pekerjaan berhasil diterima.');
    }

    public function update(Request $request, Assignment $assignment)
    {
        $this->authorizeAssignment($assignment);
        $data = $request->validate([
            'status' => ['required', 'in:sedang_dikerjakan,selesai'],
            'photo_before' => ['nullable', 'image', 'max:5120'],
            'photo_after' => ['nullable', 'image', 'max:5120'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        abort_unless(
            ($assignment->status === 'diterima' && $data['status'] === 'sedang_dikerjakan')
            || ($assignment->status === 'sedang_dikerjakan' && $data['status'] === 'selesai'),
            422,
            'Perubahan status pekerjaan tidak valid.'
        );

        $evidence = $assignment->evidence;
        if ($data['status'] === 'sedang_dikerjakan' && ! $request->hasFile('photo_before') && ! $evidence?->photo_before) {
            return back()->withErrors(['photo_before' => 'Foto sebelum wajib diunggah sebelum pekerjaan dimulai.'])->withInput();
        }
        if ($data['status'] === 'selesai' && ! $request->hasFile('photo_after') && ! $evidence?->photo_after) {
            return back()->withErrors(['photo_after' => 'Foto sesudah wajib diunggah untuk menyelesaikan pekerjaan.'])->withInput();
        }

        DB::transaction(function () use ($request, $assignment, $data, $evidence) {
            $attributes = ['status' => $data['status']];
            if ($data['status'] === 'sedang_dikerjakan') {
                $attributes['started_at'] = $assignment->started_at ?? now();
            } else {
                $attributes['completed_at'] = now();
            }
            $assignment->update($attributes);

            $evidence ??= new WorkEvidence(['assignment_id' => $assignment->id]);
            foreach (['photo_before', 'photo_after'] as $field) {
                if ($request->hasFile($field)) {
                    if ($evidence->{$field}) {
                        Storage::disk('public')->delete($evidence->{$field});
                    }
                    $evidence->{$field} = $request->file($field)->store('work-evidences', 'public');
                }
            }
            $evidence->description = $data['description'] ?? $evidence->description;
            $evidence->save();
            $assignment->order()->update([
                'status' => $data['status'] === 'selesai' ? 'completed' : 'in_progress',
            ]);
        });

        return redirect()->route('cleaner.jobs.show', $assignment)->with('success', 'Status pekerjaan berhasil diperbarui.');
    }

    private function authorizeAssignment(Assignment $assignment): void
    {
        abort_unless($assignment->cleaner_id === auth()->id(), 404);
    }
}
