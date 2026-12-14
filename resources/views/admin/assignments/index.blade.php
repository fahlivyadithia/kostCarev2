@extends('layouts.app')
@section('title', 'Kelola Penugasan')
@section('content')
<div class="mb-4"><p class="text-success fw-semibold mb-1">OPERASIONAL</p><h1 class="h3 fw-bold">Penugasan Petugas</h1></div>
@include('partials.alerts')
<section class="card p-4 mb-4"><h2 class="h5 fw-bold">Tugaskan pesanan</h2>@if($availableOrders->isEmpty() || $cleaners->isEmpty())<p class="text-muted mb-0">{{ $availableOrders->isEmpty() ? 'Tidak ada pesanan terverifikasi yang belum ditugaskan.' : 'Tambahkan akun cleaner terlebih dahulu.' }}</p>@else<form class="row g-3 align-items-end" method="POST" action="{{ route('admin.assignments.store') }}">@csrf
<div class="col-md-5"><label class="form-label">Pesanan</label><select name="order_id" class="form-select" required><option value="">Pilih pesanan</option>@foreach($availableOrders as $order)<option value="{{ $order->id }}">#{{ $order->id }} · {{ $order->service->name }} · {{ $order->order_date->format('d/m/Y') }}</option>@endforeach</select></div>
<div class="col-md-5"><label class="form-label">Petugas</label><select name="cleaner_id" class="form-select" required><option value="">Pilih petugas</option>@foreach($cleaners as $cleaner)<option value="{{ $cleaner->id }}">{{ $cleaner->name }}</option>@endforeach</select></div><div class="col-md-2"><button class="btn btn-success w-100">Tugaskan</button></div></form>@endif</section>
<section class="card p-3 p-lg-4"><h2 class="h5 fw-bold">Daftar penugasan</h2><div class="table-responsive"><table class="table"><thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Petugas</th><th>Status</th><th>Ganti petugas / aksi</th></tr></thead><tbody>
@forelse($assignments as $assignment)<tr><td>#{{ $assignment->order_id }} · {{ $assignment->order->service->name }}</td><td>{{ $assignment->order->user->name }}</td><td>{{ $assignment->cleaner?->name ?? 'Belum diambil' }}</td><td>{{ ucfirst($assignment->status) }}</td><td class="text-nowrap">
@if($assignment->status === 'diterima' && $cleaners->isNotEmpty())<form class="d-inline-flex gap-1" method="POST" action="{{ route('admin.assignments.update',$assignment) }}">@csrf @method('PUT')<select name="cleaner_id" class="form-select form-select-sm">@foreach($cleaners as $cleaner)<option value="{{ $cleaner->id }}" @selected($cleaner->id===$assignment->cleaner_id)>{{ $cleaner->name }}</option>@endforeach</select><button class="btn btn-sm btn-outline-primary">Ganti</button></form>@endif
@if(in_array($assignment->status,['menunggu','diterima'],true))<form class="d-inline" method="POST" action="{{ route('admin.assignments.destroy',$assignment) }}" onsubmit="return confirm('Lepas penugasan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Lepas</button></form>@endif
</td></tr>@empty<tr><td colspan="5" class="text-center text-muted">Belum ada penugasan.</td></tr>@endforelse
</tbody></table></div>{{ $assignments->links() }}</section>
@endsection
