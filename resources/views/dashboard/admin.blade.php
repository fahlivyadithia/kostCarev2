@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="mb-4"><p class="text-success fw-semibold mb-1">PUSAT OPERASIONAL</p><h1 class="h3 fw-bold">Dashboard Admin</h1><p class="text-muted mb-0">Pantau pesanan, petugas, dan pelaksanaan layanan.</p></div>
<div class="row g-3 mb-4">
    @foreach([['Seluruh pesanan',$orders],['Perlu verifikasi',$pending],['Penugasan',$assignments],['Petugas aktif',$cleaners]] as [$label,$value])
        <div class="col-sm-6 col-xl-3"><div class="card p-4"><div class="text-muted">{{ $label }}</div><div class="stat-number">{{ $value }}</div></div></div>
    @endforeach
</div>
<section class="card p-3 p-lg-4"><div class="d-flex justify-content-between mb-3"><h2 class="h5 fw-bold">Pesanan terbaru</h2><a href="{{ route('admin.orders.index') }}">Semua pesanan</a></div>
    <div class="table-responsive"><table class="table"><thead><tr><th>Pelanggan</th><th>Layanan</th><th>Tanggal</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($recentOrders as $order)<tr><td>{{ $order->user->name }}</td><td>{{ $order->service->name }}</td><td>{{ $order->order_date->format('d M Y') }}</td><td>{{ ucfirst($order->status) }}</td><td><a href="{{ route('admin.orders.show',$order) }}">Kelola</a></td></tr>@empty<tr><td colspan="5" class="text-center text-muted">Belum ada pesanan.</td></tr>@endforelse
    </tbody></table></div>
</section>
@endsection
