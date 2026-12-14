@extends('layouts.app')

@section('title', 'Katalog Layanan KostCare')

@section('content')
@include('partials.alerts')

{{-- Marketplace Header --}}
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
    <div>
        <span class="kc-section-eyebrow mb-2">
            <i class="bi bi-shop"></i>
            <span>Marketplace Kebersihan Telkom University</span>
        </span>
        <h1 class="h2 fw-bold mb-2">Katalog Layanan KostCare</h1>
        <p class="kc-muted mb-0" style="max-width: 620px;">
            Pilih layanan kebersihan kamar kos, kamar mandi, dapur, hingga deep cleaning dengan tarif transparan dan petugas terpercaya.
        </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge rounded-pill text-bg-light border px-3 py-2 fw-semibold kc-heading">
            <i class="bi bi-stars text-success me-1"></i>{{ $totalActiveServices }} Layanan Aktif
        </span>
        <a href="{{ route('mahasiswa.orders.index') }}" class="btn btn-outline-secondary kc-btn-soft">
            <i class="bi bi-receipt me-1"></i> Pesanan Saya
        </a>
    </div>
</div>

{{-- Search, Filters & Category Chips --}}
<section class="card kc-card p-3 p-lg-4 mb-5">
    <form method="GET" action="{{ route('mahasiswa.services.index') }}" class="row g-3 align-items-center">
        @if($filters['category'] !== '')
            <input type="hidden" name="category" value="{{ $filters['category'] }}">
        @endif

        <div class="col-12 col-lg-6">
            <x-search-bar
                :action="route('mahasiswa.services.index', collect($filters)->except('search')->filter()->all())"
                :value="$filters['search']"
            />
        </div>

        <div class="col-6 col-lg-3">
            <label for="price_range" class="visually-hidden">Rentang Harga</label>
            <div class="kc-select-shell d-flex align-items-center px-3">
                <i class="bi bi-cash-coin kc-muted me-2 d-none d-sm-inline"></i>
                <select id="price_range" name="price_range" class="form-select border-0 bg-transparent shadow-none px-0" onchange="this.form.submit()">
                    <option value="">Semua Harga</option>
                    <option value="under_30" @selected($filters['price_range'] === 'under_30')>Hemat (≤ Rp30rb)</option>
                    <option value="30_60" @selected($filters['price_range'] === '30_60')>Menengah (Rp30rb – Rp60rb)</option>
                    <option value="60_100" @selected($filters['price_range'] === '60_100')>Lengkap (Rp60rb – Rp100rb)</option>
                    <option value="over_100" @selected($filters['price_range'] === 'over_100')>Premium (&gt; Rp100rb)</option>
                </select>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <label for="sort" class="visually-hidden">Urutkan Layanan</label>
            <div class="kc-select-shell d-flex align-items-center px-3">
                <i class="bi bi-sort-down kc-muted me-2 d-none d-sm-inline"></i>
                <select id="sort" name="sort" class="form-select border-0 bg-transparent shadow-none px-0" onchange="this.form.submit()">
                    <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                    <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga Termurah</option>
                    <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga Termahal</option>
                    <option value="popular" @selected($filters['sort'] === 'popular')>Paling Populer</option>
                </select>
            </div>
        </div>
    </form>

    <div class="mt-3 pt-3 border-top border-light-subtle">
        <div class="small kc-muted fw-semibold mb-2 d-flex align-items-center gap-1">
            <i class="bi bi-funnel"></i> Filter Kategori
        </div>
        <x-category-filter
            :categories="$categories"
            :categoryCounts="$categoryCounts"
            :activeCategory="$filters['category']"
            :totalCount="$totalActiveServices"
            routeName="mahasiswa.services.index"
            :queryParams="$filters"
        />
    </div>
</section>

{{-- Curated Marketplace Sections (Shown on default catalog view) --}}
@if(! $hasActiveFilter)
    {{-- 1. Layanan Paling Populer --}}
    @if($popularServices->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <span class="kc-section-eyebrow">
                        <i class="bi bi-fire"></i> Pilihan Teratas
                    </span>
                    <h2 class="h4 fw-bold mb-1 mt-1">Layanan Paling Populer</h2>
                    <p class="small kc-muted mb-0">Layanan yang paling sering dipesan oleh mahasiswa di sekitar Telkom University.</p>
                </div>
                <a href="{{ route('mahasiswa.services.index', ['sort' => 'popular']) }}" class="text-decoration-none fw-semibold kc-link-green small">
                    Urutkan terpopuler <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 g-lg-4">
                @foreach($popularServices as $service)
                    <div class="col">
                        <x-service-card :service="$service" badgeText="Populer" badgeTone="amber" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 2. Rekomendasi Untuk Anak Kos --}}
    @if($recommendedForKos->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <span class="kc-section-eyebrow">
                        <i class="bi bi-house-heart"></i> Praktis & Terjangkau
                    </span>
                    <h2 class="h4 fw-bold mb-1 mt-1">Rekomendasi Untuk Anak Kos</h2>
                    <p class="small kc-muted mb-0">Solusi praktis menjaga kamar, sprei, dan pakaian tetap rapi di tengah jadwal kuliah padat.</p>
                </div>
                <a href="{{ route('mahasiswa.services.index', ['category' => 'Cleaning Kamar']) }}" class="text-decoration-none fw-semibold kc-link-green small">
                    Lihat layanan kamar <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 g-lg-4">
                @foreach($recommendedForKos as $service)
                    <div class="col">
                        <x-service-card :service="$service" badgeText="Favorit Anak Kos" badgeTone="green" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 3. Paket Hemat --}}
    @if($budgetServices->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <span class="kc-section-eyebrow">
                        <i class="bi bi-piggy-bank"></i> Ramah Kantong Mahasiswa
                    </span>
                    <h2 class="h4 fw-bold mb-1 mt-1">Paket Hemat</h2>
                    <p class="small kc-muted mb-0">Layanan kebersihan pilihan mulai Rp20.000 dengan kualitas pengerjaan tetap maksimal.</p>
                </div>
                <a href="{{ route('mahasiswa.services.index', ['price_range' => 'under_30', 'sort' => 'price_asc']) }}" class="text-decoration-none fw-semibold kc-link-green small">
                    Lihat semua paket hemat <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 g-lg-4">
                @foreach($budgetServices as $service)
                    <div class="col">
                        <x-service-card :service="$service" badgeText="Paket Hemat" badgeTone="green" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 4. Layanan Deep Cleaning --}}
    @if($deepCleaningServices->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <span class="kc-section-eyebrow">
                        <i class="bi bi-stars"></i> Kebersihan Ekstra Menyeluruh
                    </span>
                    <h2 class="h4 fw-bold mb-1 mt-1">Layanan Deep Cleaning</h2>
                    <p class="small kc-muted mb-0">Pembersihan mendalam untuk kamar, kasur, sofa, dan pindahan kos baru.</p>
                </div>
                <a href="{{ route('mahasiswa.services.index', ['category' => 'Deep Cleaning']) }}" class="text-decoration-none fw-semibold kc-link-green small">
                    Semua Deep Cleaning <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 g-lg-4">
                @foreach($deepCleaningServices as $service)
                    <div class="col">
                        <x-service-card :service="$service" badgeText="Deep Clean" badgeTone="navy" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endif

{{-- Complete Searchable / Filterable Catalog Grid --}}
<section id="semua-layanan">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
        <div>
            <span class="kc-section-eyebrow">
                <i class="bi bi-grid-3x3-gap"></i> Katalog Lengkap
            </span>
            <h2 class="h4 fw-bold mb-1 mt-1">
                @if($filters['category'] !== '')
                    Kategori: {{ $filters['category'] }}
                @elseif($hasActiveFilter)
                    Hasil Pencarian & Filter
                @else
                    Semua Layanan KostCare
                @endif
            </h2>
            <p class="small kc-muted mb-0">
                Menampilkan <strong class="kc-heading">{{ $services->total() }}</strong> layanan aktif
                @if($filters['search'] !== '')
                    untuk kata kunci "<strong class="kc-heading">{{ $filters['search'] }}</strong>"
                @endif
            </p>
        </div>

        @if($hasActiveFilter)
            <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-sm btn-outline-secondary kc-btn-soft">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Semua Filter
            </a>
        @endif
    </div>

    @if($services->isEmpty())
        <div class="card kc-card p-5 text-center">
            <div class="kc-icon-box mx-auto mb-3" style="width: 68px; height: 68px; background: var(--kc-bg); color: var(--kc-muted);">
                <i class="bi bi-search fs-2"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Layanan Tidak Ditemukan</h3>
            <p class="kc-muted mb-4 mx-auto" style="max-width: 420px;">
                Tidak ada layanan yang sesuai dengan kata kunci atau filter harga/kategori yang kamu pilih.
            </p>
            <div>
                <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-success px-4">
                    Tampilkan Semua Layanan
                </a>
            </div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 g-lg-4">
            @foreach($services as $service)
                <div class="col">
                    <x-service-card :service="$service" />
                </div>
            @endforeach
        </div>

        <x-pagination :paginator="$services" />
    @endif
</section>
@endsection
