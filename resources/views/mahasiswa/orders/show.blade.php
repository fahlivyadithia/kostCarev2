@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id)

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none kc-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('mahasiswa.orders.index') }}" class="text-decoration-none kc-muted">Pesanan Saya</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--kc-navy);">Pesanan #{{ $order->id }}</li>
            </ol>
        </nav>
        <h1 class="h2 fw-bold mb-1">Pesanan #{{ $order->id }}</h1>
        <p class="small kc-muted mb-0">Dibuat pada {{ $order->created_at?->format('d M Y, H:i') }} WIB</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <x-status-badge :status="$order->status" class="fs-6 px-3 py-2" />
    </div>
</div>

@include('partials.alerts')

{{-- Order Progress Bar --}}
@if($order->status !== 'cancelled')
    @php
        $stepMap = ['pending' => 1, 'verified' => 2, 'in_progress' => 3, 'completed' => 4];
        $currentStep = $stepMap[$order->status] ?? 1;
        $steps = [
            1 => ['label' => 'Menunggu Verifikasi', 'icon' => 'bi-clock'],
            2 => ['label' => 'Terverifikasi', 'icon' => 'bi-patch-check'],
            3 => ['label' => 'Sedang Dikerjakan', 'icon' => 'bi-stars'],
            4 => ['label' => 'Selesai', 'icon' => 'bi-check-circle-fill'],
        ];
    @endphp
    <div class="card kc-card p-4 mb-4">
        <div class="row g-3 text-center">
            @foreach($steps as $num => $step)
                @php $done = $currentStep >= $num; @endphp
                <div class="col-6 col-md-3">
                    <div class="d-flex flex-column align-items-center">
                        <div class="kc-icon-box mb-2" style="width: 44px; height: 44px; background: {{ $done ? 'var(--kc-green)' : 'var(--kc-bg)' }}; color: {{ $done ? '#FFFFFF' : 'var(--kc-muted)' }};">
                            <i class="bi {{ $step['icon'] }}"></i>
                        </div>
                        <div class="small fw-semibold {{ $done ? 'kc-heading' : 'kc-muted' }}">{{ $step['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        {{-- Service & Schedule Info --}}
        <section class="card kc-card p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Informasi Layanan & Jadwal</h2>

            <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-4" style="background: var(--kc-bg);">
                <img
                    src="{{ $order->service->image_url }}"
                    alt="{{ $order->service->name }}"
                    class="rounded-3 object-fit-cover flex-shrink-0"
                    style="width: 84px; height: 64px;"
                    onerror="this.onerror=null;this.src='{{ $order->service->fallback_image_url }}';"
                >
                <div class="flex-grow-1">
                    <div class="small fw-semibold kc-link-green">{{ $order->service->category }}</div>
                    <div class="fw-bold kc-heading">{{ $order->service->name }}</div>
                    <div class="small kc-muted">Estimasi {{ $order->service->duration }} menit</div>
                </div>
                <div class="text-end">
                    <div class="small kc-muted">Total Harga</div>
                    <div class="h5 fw-bold mb-0" style="color: var(--kc-green);">{{ $order->formatted_total_price }}</div>
                </div>
            </div>

            <dl class="row mb-0 g-2">
                <dt class="col-sm-4 kc-muted small fw-semibold">Tanggal & Waktu</dt>
                <dd class="col-sm-8 fw-medium mb-2">
                    <i class="bi bi-calendar-event me-1 kc-link-green"></i>
                    {{ $order->order_date->format('d M Y') }}, pukul {{ substr($order->order_time, 0, 5) }} WIB
                </dd>

                <dt class="col-sm-4 kc-muted small fw-semibold">Alamat Kos / Asrama</dt>
                <dd class="col-sm-8 mb-2">
                    <i class="bi bi-geo-alt me-1 kc-link-green"></i>
                    {{ $order->address }}
                </dd>

                <dt class="col-sm-4 kc-muted small fw-semibold">Catatan Tambahan</dt>
                <dd class="col-sm-8 mb-0">{{ $order->notes ?: 'Tidak ada catatan tambahan.' }}</dd>
            </dl>
        </section>

        {{-- Cleaner & Photo Evidence --}}
        <section class="card kc-card p-4">
            <h2 class="h5 fw-bold mb-3">Petugas & Dokumentasi Pekerjaan</h2>

            @if($order->assignment)
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded-3 mb-3" style="background: var(--kc-bg);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="kc-icon-box" style="background: var(--kc-navy); color: #FFFFFF;">
                            <i class="bi bi-person-badge fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-bold kc-heading">{{ $order->assignment->cleaner?->name ?? 'Menunggu Penugasan Petugas' }}</div>
                            <div class="small kc-muted">
                                @if($order->assignment->cleaner?->phone)
                                    <i class="bi bi-telephone me-1"></i>{{ $order->assignment->cleaner->phone }}
                                @else
                                    Petugas kebersihan resmi KostCare
                                @endif
                            </div>
                        </div>
                    </div>
                    <x-status-badge :status="$order->assignment->status" type="assignment" />
                </div>

                @if($order->assignment->evidence && ($order->assignment->evidence->photo_before || $order->assignment->evidence->photo_after))
                    <div class="mt-3">
                        <h3 class="h6 fw-bold mb-3">Dokumentasi Foto</h3>
                        <div class="row g-3">
                            @foreach(['Sebelum Pengerjaan' => 'photo_before', 'Sesudah Pengerjaan' => 'photo_after'] as $label => $field)
                                @if($order->assignment->evidence->$field)
                                    <div class="col-sm-6">
                                        <div class="border rounded-3 overflow-hidden h-100">
                                            <a href="{{ Storage::url($order->assignment->evidence->$field) }}" target="_blank" class="d-block">
                                                <img
                                                    src="{{ Storage::url($order->assignment->evidence->$field) }}"
                                                    alt="{{ $label }}"
                                                    class="w-100 object-fit-cover"
                                                    style="height: 180px;"
                                                >
                                            </a>
                                            <div class="p-2 px-3 d-flex justify-content-between align-items-center bg-light">
                                                <span class="small fw-semibold">{{ $label }}</span>
                                                <a href="{{ Storage::url($order->assignment->evidence->$field) }}" target="_blank" class="small text-decoration-none kc-link-green fw-semibold">
                                                    Buka <i class="bi bi-box-arrow-up-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        @if($order->assignment->evidence->description)
                            <div class="mt-3 p-3 rounded-3 small" style="background: var(--kc-bg);">
                                <strong>Catatan Petugas:</strong> {{ $order->assignment->evidence->description }}
                            </div>
                        @endif
                    </div>
                @else
                    <p class="small kc-muted mb-0">
                        <i class="bi bi-camera me-1"></i> Foto dokumentasi sebelum dan sesudah akan muncul di sini saat petugas mulai mengerjakan pesanan.
                    </p>
                @endif
            @else
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--kc-bg);">
                    <i class="bi bi-hourglass-split fs-4 kc-muted"></i>
                    <div class="small kc-muted">
                        @if($order->status === 'cancelled')
                            Pesanan telah dibatalkan sehingga tidak ada petugas yang ditugaskan.
                        @else
                            Admin sedang memverifikasi pesanan atau menunggu petugas kebersihan mengambil tugas ini.
                        @endif
                    </div>
                </div>
            @endif
        </section>
    </div>

    {{-- Actions & Help --}}
    <div class="col-lg-5">
        <section class="card kc-card p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Tindakan Pesanan</h2>

            <div class="d-grid gap-2">
                @if($order->status === 'pending')
                    <a class="btn btn-primary fw-semibold" href="{{ route('mahasiswa.orders.edit', $order) }}">
                        <i class="bi bi-pencil-square me-2"></i>Ubah Detail Pesanan
                    </a>
                @endif

                @if(in_array($order->status, ['pending', 'verified'], true) && ! $order->assignment?->cleaner_id)
                    <button type="button" class="btn btn-outline-danger fw-semibold" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                        <i class="bi bi-x-circle me-2"></i>Batalkan Pesanan
                    </button>
                @elseif($order->status !== 'pending')
                    <div class="p-3 rounded-3 small kc-muted" style="background: var(--kc-bg);">
                        <i class="bi bi-info-circle me-1"></i>
                        Pesanan tidak dapat diubah atau dibatalkan pada tahap ini.
                    </div>
                @endif

                <a href="{{ route('mahasiswa.services.show', $order->service->slug ?: $order->service->id) }}" class="btn btn-outline-secondary kc-btn-soft">
                    <i class="bi bi-arrow-repeat me-1"></i>Lihat Detail Layanan
                </a>
                <a href="{{ route('mahasiswa.orders.index') }}" class="btn btn-link text-decoration-none kc-muted">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Pesanan Saya
                </a>
            </div>
        </section>
    </div>
</div>

@if(in_array($order->status, ['pending', 'verified'], true) && ! $order->assignment?->cleaner_id)
    <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="cancelOrderModalLabel">Batalkan Pesanan #{{ $order->id }}?</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body kc-muted">
                    Pesanan untuk layanan <strong>{{ $order->service->name }}</strong> pada {{ $order->order_date->format('d M Y') }} akan dibatalkan secara permanen.
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary kc-btn-soft" data-bs-dismiss="modal">Kembali</button>
                    <form method="POST" action="{{ route('mahasiswa.orders.destroy', $order) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger fw-semibold">Ya, Batalkan Pesanan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
