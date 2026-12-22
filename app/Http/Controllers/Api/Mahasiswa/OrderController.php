<?php

namespace App\Http\Controllers\Api\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('service:id,name,slug')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $service = Service::where('status', true)->findOrFail($data['service_id']);

        $order = Order::create([
            ...$data,
            'user_id' => $request->user()->id,
            'total_price' => $service->price,
            'status' => 'pending',
        ])->load('service:id,name,slug');

        return response()->json(['data' => $order], 201);
    }

    public function show(Order $order)
    {
        $this->authorizeOwner($order);

        return response()->json(['data' => $order->load('service:id,name,slug')]);
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeOwner($order);
        $data = $this->validated($request, partial: $request->isMethod('patch'));
        $service = isset($data['service_id'])
            ? Service::where('status', true)->findOrFail($data['service_id'])
            : null;

        DB::transaction(function () use ($order, $data, $service, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless(
                $lockedOrder->user_id === $request->user()->id && $lockedOrder->status === 'pending',
                403,
                'Pesanan yang sudah diverifikasi tidak dapat diubah.'
            );

            if ($service) {
                $data['total_price'] = $service->price;
            }

            $lockedOrder->update($data);
        });

        return response()->json([
            'data' => Order::with('service:id,name,slug')->findOrFail($order->id),
        ]);
    }

    public function destroy(Request $request, Order $order)
    {
        $this->authorizeOwner($order);

        DB::transaction(function () use ($order, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless(
                in_array($lockedOrder->status, ['pending', 'verified'], true)
                    && ! $lockedOrder->assignment()->whereNotNull('cleaner_id')->exists(),
                403,
                'Pesanan ini tidak dapat dibatalkan.'
            );

            abort_unless($lockedOrder->user_id === $request->user()->id, 404);
            $lockedOrder->update(['status' => 'cancelled']);
            $lockedOrder->assignment()->whereNull('cleaner_id')->delete();
        });

        return response()->json(['message' => 'Pesanan berhasil dibatalkan.']);
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'service_id' => [
                $required,
                Rule::exists('services', 'id')->where(fn ($query) => $query->where('status', true)),
            ],
            'order_date' => [$required, 'date', 'after_or_equal:today'],
            'order_time' => [$required, 'date_format:H:i'],
            'address' => [$required, 'string', 'max:1000'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ]);
    }

    private function authorizeOwner(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 404);
    }
}
