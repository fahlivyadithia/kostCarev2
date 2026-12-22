<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['order.user', 'order.service', 'cleaner', 'evidence'])
            ->latest()
            ->paginate(15);

        return response()->json($assignments);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'cleaner_id' => ['required', Rule::exists('users', 'id')->where('role', 'cleaner')],
        ]);

        $assignment = DB::transaction(function () use ($data) {
            $order = Order::whereKey($data['order_id'])->lockForUpdate()->firstOrFail();
            abort_unless(
                $order->status === 'verified' && ! $order->assignment()->exists(),
                409,
                'Pesanan tidak lagi tersedia untuk ditugaskan.'
            );

            return Assignment::create([
                'order_id' => $order->id,
                'cleaner_id' => $data['cleaner_id'],
                'accepted_at' => now(),
                'status' => 'diterima',
            ]);
        });

        return response()->json([
            'data' => $assignment->load(['order.user', 'order.service', 'cleaner']),
        ], 201);
    }

    public function show(Assignment $assignment): JsonResponse
    {
        return response()->json([
            'data' => $assignment->load(['order.user', 'order.service', 'cleaner', 'evidence']),
        ]);
    }

    public function update(Request $request, Assignment $assignment): JsonResponse
    {
        $data = $request->validate([
            'cleaner_id' => ['required', Rule::exists('users', 'id')->where('role', 'cleaner')],
        ]);
        abort_unless($assignment->status === 'diterima', 422, 'Cleaner hanya dapat diganti sebelum pekerjaan dimulai.');

        $assignment->update($data);

        return response()->json([
            'data' => $assignment->fresh()->load(['order.user', 'order.service', 'cleaner']),
        ]);
    }

    public function destroy(Assignment $assignment): JsonResponse
    {
        abort_unless(
            in_array($assignment->status, ['menunggu', 'diterima'], true),
            422,
            'Pekerjaan yang sudah dimulai tidak dapat dilepas.'
        );

        DB::transaction(function () use ($assignment) {
            $assignment->order()->update(['status' => 'verified']);
            $assignment->delete();
        });

        return response()->json(['message' => 'Penugasan berhasil dilepas.']);
    }
}
