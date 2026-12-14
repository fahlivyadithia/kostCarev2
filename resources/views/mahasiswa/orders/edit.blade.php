@extends('layouts.app')

@section('title', 'Ubah Pesanan')

@section('content')
<div class="mb-4">
    <a href="{{ route('mahasiswa.orders.show', $order) }}" class="text-decoration-none small fw-semibold kc-link-green">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Detail Pesanan #{{ $order->id }}
    </a>
    <h1 class="h2 fw-bold mt-2 mb-1">Ubah Pesanan #{{ $order->id }}</h1>
    <p class="kc-muted mb-0">Perubahan dapat dilakukan sebelum pesanan diverifikasi admin.</p>
</div>

@include('partials.alerts')

<form method="POST" action="{{ route('mahasiswa.orders.update', $order) }}">
    @csrf
    @method('PUT')
    @include('mahasiswa.orders.form', [
        'order' => $order,
        'selectedService' => $order->service,
        'submitLabel' => 'Simpan Perubahan',
    ])
</form>
@endsection
