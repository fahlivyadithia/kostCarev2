@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none kc-muted">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('mahasiswa.services.index') }}" class="text-decoration-none kc-muted">Katalog Layanan</a></li>
            <li class="breadcrumb-item active fw-semibold" style="color: var(--kc-navy);">Form Pemesanan</li>
        </ol>
    </nav>
    <h1 class="h2 fw-bold mb-1">Pesan Layanan Kebersihan</h1>
    <p class="kc-muted mb-0">Lengkapi jadwal dan alamat kamar kos/asrama kamu di area Telkom University.</p>
</div>

@include('partials.alerts')

@if($services->isEmpty())
    <div class="card kc-card p-5 text-center">
        <i class="bi bi-exclamation-circle fs-1 kc-muted mb-2"></i>
        <p class="kc-muted mb-0">Belum ada layanan aktif yang tersedia untuk dipesan.</p>
    </div>
@else
    <form method="POST" action="{{ route('mahasiswa.orders.store') }}">
        @csrf
        @include('mahasiswa.orders.form', [
            'order' => null,
            'selectedService' => $selectedService ?? null,
            'submitLabel' => 'Konfirmasi Pesanan',
        ])
    </form>
@endif
@endsection
