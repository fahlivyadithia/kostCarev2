@extends('layouts.app')
@section('title', 'Detail Pesanan Admin')
@section('content')
<div class="mb-4"><a href="{{ route('admin.orders.index') }}">← Semua pesanan</a><h1 class="h3 fw-bold mt-2">Pesanan #{{ $order->id }}</h1></div>
@include('partials.alerts')
<div class="row g-4"><div class="col-lg-7"><section class="card p-4"><h2 class="h5 fw-bold">Detail pesanan</h2><dl class="row mt-3 mb-0"><dt class="col-sm-4">Mahasiswa</dt><dd class="col-sm-8">{{ $order->user->name }} ({{ $order->user->email }})</dd><dt class="col-sm-4">Paket</dt><dd class="col-sm-8">{{ $order->service->name }} · Rp{{ number_format($order->service->price,0,',','.') }}</dd><dt class="col-sm-4">Jadwal</dt><dd class="col-sm-8">{{ $order->order_date->format('d M Y') }} · {{ substr($order->order_time,0,5) }}</dd><dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $order->address }}</dd><dt class="col-sm-4">Catatan</dt><dd class="col-sm-8">{{ $order->notes ?: '—' }}</dd><dt class="col-sm-4">Petugas</dt><dd class="col-sm-8">{{ $order->assignment?->cleaner?->name ?? 'Belum ditugaskan' }}</dd></dl>
@if($order->assignment?->evidence)<hr><div class="d-flex gap-3">@foreach(['Sebelum'=>'photo_before','Sesudah'=>'photo_after'] as $label=>$field)@if($order->assignment->evidence->$field)<a href="{{ Storage::url($order->assignment->evidence->$field) }}" target="_blank">{{ $label }} · lihat foto</a>@endif @endforeach</div>@endif</section></div>
<div class="col-lg-5"><section class="card p-4"><h2 class="h5 fw-bold">Verifikasi / status</h2><p>Status saat ini: <strong>{{ ucfirst($order->status) }}</strong></p>
@if(!in_array($order->status,['completed','cancelled'],true))<form method="POST" action="{{ route('admin.orders.update',$order) }}">@csrf @method('PATCH')
<label class="form-label">Status pesanan</label><select class="form-select mb-3" name="status"><option value="pending" @selected($order->status==='pending')>Menunggu verifikasi</option><option value="verified" @selected($order->status==='verified')>Terverifikasi</option><option value="cancelled">Batalkan</option></select><button class="btn btn-success">Simpan Status</button></form>
@endif
@if($order->status === 'verified' && ! $order->assignment)<a class="btn btn-outline-primary d-block mt-3" href="{{ route('admin.assignments.index') }}">Buat penugasan</a>@endif
</section></div></div>
@endsection
