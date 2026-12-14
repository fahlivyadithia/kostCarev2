@extends('layouts.app')
@section('title', 'Detail Pekerjaan')
@section('content')
<div class="mb-4"><a href="{{ route('cleaner.jobs.index') }}">← Daftar pekerjaan</a><h1 class="h3 fw-bold mt-2">Pekerjaan #{{ $assignment->id }}</h1></div>
@include('partials.alerts')
<div class="row g-4"><div class="col-lg-6"><section class="card p-4"><h2 class="h5 fw-bold">Informasi lokasi</h2><dl class="row mt-3 mb-0"><dt class="col-sm-4">Paket</dt><dd class="col-sm-8">{{ $assignment->order->service->name }}</dd><dt class="col-sm-4">Pelanggan</dt><dd class="col-sm-8">{{ $assignment->order->user->name }} · {{ $assignment->order->user->phone ?: 'Kontak tidak tersedia' }}</dd><dt class="col-sm-4">Jadwal</dt><dd class="col-sm-8">{{ $assignment->order->order_date->format('d M Y') }} · {{ substr($assignment->order->order_time,0,5) }}</dd><dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $assignment->order->address }}</dd><dt class="col-sm-4">Catatan</dt><dd class="col-sm-8">{{ $assignment->order->notes ?: '—' }}</dd><dt class="col-sm-4">Status</dt><dd class="col-sm-8">{{ ucfirst($assignment->status) }}</dd></dl></section>
@if($assignment->evidence)<section class="card p-4 mt-4"><h2 class="h5 fw-bold">Bukti pekerjaan</h2><div class="d-flex gap-3 flex-wrap">@foreach(['Sebelum'=>'photo_before','Sesudah'=>'photo_after'] as $label=>$field)@if($assignment->evidence->$field)<a href="{{ Storage::url($assignment->evidence->$field) }}" target="_blank"><img src="{{ Storage::url($assignment->evidence->$field) }}" alt="Foto {{ strtolower($label) }}" class="rounded" style="width:140px;height:110px;object-fit:cover"><div>{{ $label }}</div></a>@endif @endforeach</div></section>@endif
</div><div class="col-lg-6"><section class="card p-4"><h2 class="h5 fw-bold">Perbarui progres</h2>
@if(in_array($assignment->status,['diterima','sedang_dikerjakan'],true))
<form method="POST" enctype="multipart/form-data" action="{{ route('cleaner.jobs.update',$assignment) }}">@csrf @method('PATCH')
    @if($assignment->status === 'diterima')<input type="hidden" name="status" value="sedang_dikerjakan"><label class="form-label">Foto sebelum mulai <span class="text-danger">*</span></label><input type="file" name="photo_before" accept="image/*" class="form-control mb-3" required>
    @else<input type="hidden" name="status" value="selesai"><label class="form-label">Foto sesudah selesai <span class="text-danger">*</span></label><input type="file" name="photo_after" accept="image/*" class="form-control mb-3" required>@endif
    <label class="form-label">Catatan pekerjaan</label><textarea name="description" rows="3" class="form-control mb-3">{{ old('description',$assignment->evidence?->description) }}</textarea><button class="btn btn-success">{{ $assignment->status === 'diterima' ? 'Mulai Pekerjaan' : 'Selesaikan Pekerjaan' }}</button>
</form>
@else<p class="text-muted mb-0">Pekerjaan ini telah selesai.</p>@endif
</section></div></div>
@endsection
