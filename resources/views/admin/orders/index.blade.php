@extends('layouts.app')
@section('title', 'Kelola Pesanan')
@section('content')
<div class="mb-4"><p class="text-success fw-semibold mb-1">OPERASIONAL</p><h1 class="h3 fw-bold">Semua Pesanan</h1></div>@include('partials.alerts')
<div class="card p-3 p-lg-4"><div class="table-responsive"><table class="table"><thead><tr><th>#</th><th>Mahasiswa</th><th>Layanan</th><th>Jadwal</th><th>Petugas</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($orders as $order)<tr><td>{{ $order->id }}</td><td>{{ $order->user->name }}</td><td>{{ $order->service->name }}</td><td>{{ $order->order_date->format('d M Y') }}</td><td>{{ $order->assignment?->cleaner?->name ?? '—' }}</td><td>{{ ucfirst($order->status) }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.show',$order) }}">Kelola</a></td></tr>@empty<tr><td colspan="7" class="text-center text-muted">Belum ada pesanan.</td></tr>@endforelse
</tbody></table></div>{{ $orders->links() }}</div>
@endsection
