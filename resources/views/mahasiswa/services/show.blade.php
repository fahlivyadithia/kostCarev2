@extends('layouts.app')

@section('title', $service->name)

@section('content')
@include('partials.alerts')

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none kc-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('mahasiswa.services.index') }}" class="text-decoration-none kc-muted">Katalog Layanan</a></li>
        <li class="breadcrumb-item active fw-semibold" style="color: var(--kc-navy);">{{ $service->name }}</li>
    </ol>
</nav>

<div class="row g-4 mb-5">
    {{-- Left Column: Image & Description & Included Work --}}
    <div class="col-lg-7">
        <div class="card kc-card overflow-hidden mb-4">
            <div class="position-relative" style="height: 360px; background: #EDF4F8;">
                <img
                    src="{{ $service->image_url }}"
                    alt="{{ $service->name }}"
                    class="w-100 h-100 object-fit-cover"
                    onerror="this.onerror=null;this.src='{{ $service->fallback_image_url }}';"
                >
                <span class="badge kc-category-pill position-absolute top-0 start-0 m-3 fs-6 px-3 py-2">
                    <i class="bi {{ $service->category_meta['icon'] }} me-1"></i>
                    {{ $service->category }}
                </span>
            </div>
            <div class="card-body p-4">
                <h1 class="h2 fw-bold mb-3">{{ $service->name }}</h1>
                <p class="mb-0" style="line-height: 1.75; color: var(--kc-text);">
                    {{ $service->description }}
                </p>
            </div>
        </div>

        <div class="card kc-card p-4">
            <h2 class="h5 fw-bold mb-3 d-flex align-items-center gap-2">
                <span class="kc-icon-box" style="width: 36px; height: 36px; background: var(--kc-green-soft); color: var(--kc-green);">
                    <i class="bi bi-check2-square"></i>
                </span>
                <span>Pekerjaan yang Termasuk dalam Layanan</span>
            </h2>
            <div class="row g-3">
                @foreach($service->included_items as $item)
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2 p-3 rounded-3 h-100" style="background: var(--kc-bg);">
                            <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" style="color: var(--kc-green);"></i>
                            <span class="small fw-medium" style="line-height: 1.5;">{{ $item }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right Column: Sticky Booking Summary Card --}}
    <div class="col-lg-5">
        <div class="card kc-card p-4 position-sticky" style="top: 88px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="small fw-semibold text-uppercase kc-muted" style="letter-spacing: .05em;">Ringkasan Layanan</span>
                <span class="badge rounded-pill text-bg-success bg-opacity-10 text-success px-3 py-2 fw-semibold">
                    <i class="bi bi-dot"></i> Tersedia
                </span>
            </div>

            <div class="mb-4 pb-3 border-bottom border-light-subtle">
                <div class="small kc-muted mb-1">Harga Layanan</div>
                <div class="display-6 fw-bold" style="color: var(--kc-green); font-family: 'Poppins', sans-serif;">
                    {{ $service->formatted_price }}
                </div>
            </div>

            <div class="d-flex flex-column gap-3 mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="kc-muted small"><i class="bi bi-tag me-2"></i>Kategori</span>
                    <span class="fw-semibold small kc-heading">{{ $service->category }}</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="kc-muted small"><i class="bi bi-clock me-2"></i>Estimasi Durasi</span>
                    <span class="fw-semibold small kc-heading">{{ $service->duration }} menit</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="kc-muted small"><i class="bi bi-shield-check me-2"></i>Petugas</span>
                    <span class="fw-semibold small kc-heading">Cleaner Terverifikasi</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="kc-muted small"><i class="bi bi-camera me-2"></i>Bukti Kerja</span>
                    <span class="fw-semibold small kc-heading">Foto Sebelum & Sesudah</span>
                </div>
            </div>

            <a href="{{ route('mahasiswa.orders.create', ['service_id' => $service->id]) }}" class="btn btn-success btn-lg w-100 fw-semibold mb-2">
                <i class="bi bi-calendar-check me-2"></i>Pesan Sekarang
            </a>
            @if($isFavorite)
                <form method="POST" action="{{ route('mahasiswa.favorites.destroy', $service) }}" class="mb-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-heartbreak me-2"></i>Hapus dari Favorit
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('mahasiswa.favorites.store', $service) }}" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-heart me-2"></i>Simpan ke Favorit
                    </button>
                </form>
            @endif
            <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-outline-secondary kc-btn-soft w-100">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
            </a>

            <div class="mt-3 p-3 rounded-3 small kc-muted" style="background: var(--kc-bg);">
                <i class="bi bi-info-circle me-1 text-primary"></i>
                Kamu dapat mengubah atau membatalkan pesanan selama pesanan belum diverifikasi atau ditugaskan ke petugas.
            </div>
        </div>
    </div>
</div>

{{-- Related Services --}}
@if($relatedServices->isNotEmpty())
    <section>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0">Layanan Terkait Lainnya</h2>
            <a href="{{ route('mahasiswa.services.index', ['category' => $service->category]) }}" class="small fw-semibold text-decoration-none kc-link-green">
                Lihat semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($relatedServices as $related)
                <div class="col">
                    <x-service-card :service="$related" />
                </div>
            @endforeach
        </div>
    </section>
@endif
@endsection
