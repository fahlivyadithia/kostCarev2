@extends('layouts.app')
@section('title', 'Kelola Penugasan')
@section('content')
<div class="mb-4"><p class="text-success fw-semibold mb-1">OPERASIONAL LAPANGAN</p><h1 class="h3 fw-bold mb-1">Penugasan Cleaner</h1><p class="text-muted mb-0">Kelola petugas, pantau pekerjaan, dan lihat bukti pengerjaan.</p></div>
@include('partials.alerts')
<section class="card p-4 mb-4"><h2 class="h5 fw-bold mb-3">Buat Penugasan Baru</h2>@if($availableOrders->isEmpty() || $cleaners->isEmpty())<div class="rounded-3 bg-light p-3 text-muted"><i class="bi bi-info-circle me-1"></i>{{ $availableOrders->isEmpty() ? 'Tidak ada pesanan terverifikasi yang belum ditugaskan.' : 'Tambahkan akun cleaner terlebih dahulu.' }}</div>@else<form class="row g-3 align-items-end" method="POST" action="{{ route('admin.assignments.store') }}">@csrf
<div class="col-md-5"><label class="form-label">Pesanan</label><select name="order_id" class="form-select" required><option value="">Pilih pesanan</option>@foreach($availableOrders as $order)<option value="{{ $order->id }}">#{{ str_pad($order->id,5,'0',STR_PAD_LEFT) }} · {{ $order->service->name }} · {{ $order->order_date->format('d/m/Y') }}</option>@endforeach</select></div>
<div class="col-md-5"><label class="form-label">Petugas</label><select name="cleaner_id" class="form-select" required><option value="">Pilih petugas</option>@foreach($cleaners as $cleaner)<option value="{{ $cleaner->id }}">{{ $cleaner->name }}</option>@endforeach</select></div><div class="col-md-2"><button class="btn btn-success w-100"><i class="bi bi-person-check me-1"></i>Tugaskan</button></div></form>@endif</section>
<section class="card p-3 p-lg-4"><div class="d-flex justify-content-between mb-3"><h2 class="h5 fw-bold mb-0">Daftar Penugasan</h2><span class="badge text-bg-light border">{{ $assignments->total() }} penugasan</span></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Petugas</th><th>Tanggal Penugasan</th><th>Status</th><th>Bukti</th><th>Aksi</th></tr></thead><tbody>
@forelse($assignments as $assignment)<tr><td><strong>#{{ str_pad($assignment->order_id,5,'0',STR_PAD_LEFT) }}</strong><div class="small text-muted">{{ $assignment->order->service->name }}</div></td><td>{{ $assignment->order->user->name }}</td><td>{{ $assignment->cleaner?->name ?? 'Belum diambil' }}</td><td>{{ $assignment->accepted_at?->format('d M Y') ?? $assignment->created_at->format('d M Y') }}</td><td><span class="badge text-bg-{{ match($assignment->status) {'selesai'=>'success','sedang_dikerjakan'=>'primary','diterima'=>'info',default=>'warning'} }}">{{ ucfirst(str_replace('_',' ', $assignment->status)) }}</span></td><td>
@if($assignment->evidence)
<div class="d-flex gap-1">
@if($assignment->evidence->photo_before)<a class="btn btn-sm btn-light border" href="{{ Storage::url($assignment->evidence->photo_before) }}" target="_blank">Sebelum</a>@endif
@if($assignment->evidence->photo_after)<a class="btn btn-sm btn-light border" href="{{ Storage::url($assignment->evidence->photo_after) }}" target="_blank">Sesudah</a>@endif
</div>
@else<span class="text-muted">—</span>@endif
</td><td class="text-nowrap">
@if($assignment->status === 'diterima' && $cleaners->isNotEmpty())<form class="d-inline-flex gap-1" method="POST" action="{{ route('admin.assignments.update',$assignment) }}">@csrf @method('PUT')<select name="cleaner_id" class="form-select form-select-sm">@foreach($cleaners as $cleaner)<option value="{{ $cleaner->id }}" @selected($cleaner->id===$assignment->cleaner_id)>{{ $cleaner->name }}</option>@endforeach</select><button class="btn btn-sm btn-outline-primary">Ganti</button></form>@endif
@if(in_array($assignment->status,['menunggu','diterima'],true))<form class="d-inline" method="POST" action="{{ route('admin.assignments.destroy',$assignment) }}" onsubmit="return confirm('Lepas penugasan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger ms-1">Lepas</button></form>@endif
</td></tr>@empty<tr><td colspan="7" class="text-center text-muted py-5">Belum ada penugasan.</td></tr>@endforelse
</tbody></table></div>{{ $assignments->links() }}</section>
@endsection
