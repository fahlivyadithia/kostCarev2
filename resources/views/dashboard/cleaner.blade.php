@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4"><div><p class="text-success fw-semibold mb-1">DASHBOARD PETUGAS</p><h1 class="h3 fw-bold">Halo, {{ auth()->user()->name }}</h1><p class="text-muted mb-0">Kelola pekerjaan kebersihan Anda.</p></div><a class="btn btn-success" href="{{ route('cleaner.jobs.index') }}">Lihat Pekerjaan</a></div>
<div class="row g-3 mb-4"><div class="col-md-4"><div class="card p-4"><div class="text-muted">Pekerjaan tersedia</div><div class="stat-number">{{ $available }}</div></div></div><div class="col-md-4"><div class="card p-4"><div class="text-muted">Tugas saya</div><div class="stat-number">{{ auth()->user()->assignments()->count() }}</div></div></div></div>
<section class="card p-4"><h2 class="h5 fw-bold">Tugas terbaru</h2>
    @forelse($myAssignments as $assignment)<div class="border-bottom py-3 d-flex justify-content-between"><div><strong>{{ $assignment->order->service->name }}</strong><div class="text-muted small">{{ $assignment->order->order_date->format('d M Y') }} · {{ $assignment->order->address }}</div></div><a href="{{ route('cleaner.jobs.show',$assignment) }}">Kelola · {{ ucfirst($assignment->status) }}</a></div>@empty<p class="text-muted mb-0">Belum ada tugas yang diterima.</p>@endforelse
</section>
@endsection
