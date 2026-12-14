<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $statusFilter = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = Order::with(['service', 'assignment.cleaner'])
            ->where('user_id', $userId);

        match ($statusFilter) {
            'pending' => $query->where('status', 'pending'),
            'processing' => $query->whereIn('status', ['verified', 'in_progress']),
            'verified' => $query->where('status', 'verified'),
            'in_progress' => $query->where('status', 'in_progress'),
            'completed' => $query->where('status', 'completed'),
            'cancelled' => $query->where('status', 'cancelled'),
            default => $statusFilter = 'all',
        };

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->whereHas('service', fn ($sq) => $sq->where('name', 'like', "%{$search}%"))
                    ->orWhere('address', 'like', "%{$search}%");
                if (is_numeric(ltrim($search, '#'))) {
                    $builder->orWhere('id', (int) ltrim($search, '#'));
                }
            });
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        $baseQuery = Order::where('user_id', $userId);
        $statusCounts = [
            'all' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'processing' => (clone $baseQuery)->whereIn('status', ['verified', 'in_progress'])->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'cancelled' => (clone $baseQuery)->where('status', 'cancelled')->count(),
        ];

        return view('mahasiswa.orders.index', compact('orders', 'statusFilter', 'statusCounts', 'search'));
    }

    public function create(Request $request)
    {
        $services = Service::where('status', true)->orderBy('category')->orderBy('name')->get();
        $selectedService = null;

        if ($request->filled('service_id')) {
            $candidate = Service::find($request->query('service_id'));
            if (! $candidate || ! $candidate->status) {
                return redirect()->route('mahasiswa.services.index')
                    ->with('error', 'Layanan yang dipilih tidak tersedia atau sedang dinonaktifkan.');
            }
            $selectedService = $candidate;
        }

        return view('mahasiswa.orders.create', compact('services', 'selectedService'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $service = Service::where('status', true)->findOrFail($data['service_id']);

        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';
        // Harga pesanan selalu ditentukan dari database layanan, bukan dari input form.
        $data['total_price'] = $service->price;

        Order::create($data);

        return redirect()->route('mahasiswa.orders.index')->with('success', 'Pesanan berhasil dibuat dan sedang menunggu verifikasi.');
    }

    public function show(Order $order)
    {
        $this->authorizeOwner($order);
        $order->load(['service', 'assignment.cleaner', 'assignment.evidence']);

        return view('mahasiswa.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $this->authorizeOwner($order);
        abort_unless($order->status === 'pending', 403, 'Pesanan yang sudah diverifikasi tidak dapat diubah.');
        $services = Service::where('status', true)->orderBy('category')->orderBy('name')->get();

        return view('mahasiswa.orders.edit', compact('order', 'services'));
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeOwner($order);
        $data = $this->validated($request);
        $service = Service::where('status', true)->findOrFail($data['service_id']);
        $data['total_price'] = $service->price;

        DB::transaction(function () use ($order, $data) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedOrder->user_id === auth()->id() && $lockedOrder->status === 'pending', 403, 'Pesanan yang sudah diverifikasi tidak dapat diubah.');
            $lockedOrder->update($data);
        });

        return redirect()->route('mahasiswa.orders.show', $order)->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $this->authorizeOwner($order);
        abort_unless(in_array($order->status, ['pending', 'verified'], true), 403, 'Pesanan ini tidak dapat dibatalkan.');

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($lockedOrder->status, ['pending', 'verified'], true)
                && ! $lockedOrder->assignment()->whereNotNull('cleaner_id')->exists(), 403, 'Pesanan sudah ditugaskan.');
            $lockedOrder->update(['status' => 'cancelled']);
            $lockedOrder->assignment()->whereNull('cleaner_id')->delete();
        });

        return redirect()->route('mahasiswa.orders.index')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'service_id' => ['required', Rule::exists('services', 'id')->where('status', true)],
            'order_date' => ['required', 'date', 'after_or_equal:today'],
            'order_time' => ['required', 'date_format:H:i'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function authorizeOwner(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 404);
    }
}
