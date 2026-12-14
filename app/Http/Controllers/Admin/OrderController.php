<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'service', 'assignment.cleaner'])->latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'service', 'assignment.cleaner', 'assignment.evidence']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', 'in:pending,verified,cancelled']]);
        if ($data['status'] === 'cancelled') {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                abort_if($lockedOrder->status === 'completed', 422, 'Pesanan yang selesai tidak dapat dibatalkan.');
                $lockedOrder->assignment?->delete();
                $lockedOrder->update(['status' => 'cancelled']);
            });
        } else {
            abort_if($order->status === 'cancelled' || $order->status === 'completed', 422, 'Status akhir tidak dapat diubah.');
            abort_if($order->assignment()->whereNotNull('cleaner_id')->exists(), 422, 'Pesanan yang sudah ditugaskan tidak dapat dikembalikan ke tahap verifikasi.');
            $order->update(['status' => $data['status']]);
        }

        return redirect()->route('admin.orders.show', $order)->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
