@extends('layouts.app')
@section('title', 'Pekerjaan Cleaner')
@section('content')
<div class="mb-4"><p class="text-success fw-semibold mb-1">MODUL PETUGAS</p><h1 class="h3 fw-bold">Pekerjaan Kebersihan</h1><p class="text-muted">Terima pekerjaan yang tersedia dan perbarui progresnya.</p></div>
@include('partials.alerts')
<section class="card p-3 p-lg-4 mb-4"><h2 class="h5 fw-bold">Pekerjaan tersedia</h2><div class="table-responsive"><table class="table"><thead><tr><th>Layanan</th><th>Pelanggan</th><th>Jadwal</th><th>Lokasi</th><th></th></tr></thead><tbody>
@forelse($availableOrders as $order)<tr><td>{{ $order->service->name }}</td><td>{{ $order->user->name }}</td><td>{{ $order->order_date->format('d M Y') }} · {{ substr($order->order_time,0,5) }}</td><td>{{ Str::limit($order->address,38) }}</td><td><form method="POST" action="{{ route('cleaner.jobs.accept',$order) }}">@csrf<button class="btn btn-sm btn-success">Ambil tugas</button></form></td></tr>@empty<tr><td colspan="5" class="text-center text-muted">Belum ada pekerjaan tersedia.</td></tr>@endforelse
</tbody></table></div>{{ $availableOrders->links() }}</section>
<section class="card p-3 p-lg-4"><h2 class="h5 fw-bold">Tugas saya</h2><div class="table-responsive"><table class="table"><thead><tr><th>Layanan</th><th>Jadwal</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($assignments as $assignment)<tr><td>{{ $assignment->order->service->name }}</td><td>{{ $assignment->order->order_date->format('d M Y') }}</td><td>{{ ucfirst($assignment->status) }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('cleaner.jobs.show',$assignment) }}">Detail / Update</a></td></tr>@empty<tr><td colspan="4" class="text-center text-muted">Belum memiliki pekerjaan.</td></tr>@endforelse
</tbody></table></div>{{ $assignments->links() }}</section>
@endsection
