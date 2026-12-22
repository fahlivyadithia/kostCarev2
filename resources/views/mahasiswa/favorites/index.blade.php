@extends('layouts.app')

@section('title', 'Favorit Saya')

@section('content')
@include('partials.alerts')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <span class="kc-section-eyebrow"><i class="bi bi-heart-fill"></i> Koleksi Pribadi</span>
        <h1 class="h2 fw-bold mb-2 mt-1">Layanan Favorit</h1>
        <p class="kc-muted mb-0">Simpan layanan yang ingin kamu pesan nanti.</p>
    </div>
    <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i> Cari Layanan
    </a>
</div>

@if($favorites->isEmpty())
    <div class="card kc-card p-5 text-center">
        <div class="kc-icon-box mx-auto mb-3" style="width: 68px; height: 68px; background: var(--kc-green-soft); color: var(--kc-green);">
            <i class="bi bi-heart fs-2"></i>
        </div>
        <h2 class="h5 fw-bold mb-2">Belum Ada Layanan Favorit</h2>
        <p class="kc-muted mb-4">Buka detail layanan lalu pilih “Simpan ke Favorit” agar mudah ditemukan lagi.</p>
        <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-success mx-auto">Jelajahi Katalog</a>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 g-lg-4">
        @foreach($favorites as $favorite)
            <div class="col">
                <x-service-card :service="$favorite->service" />
                <form method="POST" action="{{ route('mahasiswa.favorites.destroy', $favorite->service) }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-heartbreak me-1"></i> Hapus dari Favorit
                    </button>
                </form>
            </div>
        @endforeach
    </div>

    <x-pagination :paginator="$favorites" />
@endif
@endsection
