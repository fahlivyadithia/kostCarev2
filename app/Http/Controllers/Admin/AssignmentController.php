<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['order.user', 'order.service', 'cleaner'])
            ->with(['evidence'])
            ->latest()
            ->paginate(15);
        $cleaners = User::where('role', 'cleaner')->orderBy('name')->get();
        $availableOrders = Order::where('status', 'verified')->whereDoesntHave('assignment')->orderBy('order_date')->get();

        return view('admin.assignments.index', compact('assignments', 'cleaners', 'availableOrders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'cleaner_id' => ['required', Rule::exists('users', 'id')->where('role', 'cleaner')],
        ]);

        DB::transaction(function () use ($data) {
            $order = Order::whereKey($data['order_id'])->lockForUpdate()->firstOrFail();
            abort_unless($order->status === 'verified' && ! $order->assignment()->exists(), 409, 'Pesanan tidak lagi tersedia untuk ditugaskan.');
            Assignment::create([
                'order_id' => $order->id,
                'cleaner_id' => $data['cleaner_id'],
                'accepted_at' => now(),
                'status' => 'diterima',
            ]);
        });

        return redirect()->route('admin.assignments.index')->with('success', 'Petugas berhasil ditugaskan.');
    }

    public function update(Request $request, Assignment $assignment)
    {
        $data = $request->validate([
            'cleaner_id' => ['required', Rule::exists('users', 'id')->where('role', 'cleaner')],
        ]);
        abort_unless($assignment->status === 'diterima', 422, 'Petugas hanya dapat diganti sebelum pekerjaan dimulai.');
        $assignment->update($data);

        return back()->with('success', 'Penugasan berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        abort_unless(in_array($assignment->status, ['menunggu', 'diterima'], true), 422, 'Pekerjaan yang sudah dimulai tidak dapat dilepas.');
        DB::transaction(function () use ($assignment) {
            $assignment->order()->update(['status' => 'verified']);
            $assignment->delete();
        });

        return back()->with('success', 'Penugasan berhasil dilepas.');
    }
}
