@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
@include('partials.alerts')

{{-- 1. Hero Section --}}
<section class="kc-hero p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="kc-hero-badge d-inline-flex align-items-center gap-2 mb-3">
                <i class="bi bi-stars"></i>
                <span>Marketplace Kebersihan Kos · Area Telkom University</span>
            </span>
            <h1 class="display-6 fw-bold mb-3" style="line-height: 1.22;">
                Ruangan Bersih, Pikiran Lebih Tenang
            </h1>
            <p class="lead text-white-50 mb-4" style="font-size: 1.05rem; max-width: 540px;">
                Temukan layanan kebersihan terbaik untuk kamar kos dan asrama kamu. Pesan dalam hitungan detik, petugas terverifikasi siap datang sesuai jadwal kuliahmu.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-success btn-lg px-4 fw-semibold shadow-sm">
                    <i class="bi bi-grid-fill me-2"></i>Jelajahi Layanan
                </a>
                <a href="{{ route('mahasiswa.orders.index') }}" class="btn btn-outline-light btn-lg px-4 fw-semibold">
                    <i class="bi bi-receipt me-2"></i>Lihat Pesanan
                </a>
            </div>
            <div class="d-flex flex-wrap gap-4 mt-4 pt-2 text-white-50 small">
                <span class="d-inline-flex align-items-center gap-2">
                    <i class="bi bi-shield-check text-success"></i> Harga transparan tanpa biaya tersembunyi
                </span>
                <span class="d-inline-flex align-items-center gap-2">
                    <i class="bi bi-camera text-success"></i> Dokumentasi foto sebelum & sesudah
                </span>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="position-relative">
                <img
                    src="{{ asset('images/hero-cleaning.svg') }}"
                    alt="Ilustrasi layanan kebersihan kamar kos KostCare"
                    class="img-fluid rounded-4 shadow-lg w-100"
                    style="max-height: 320px; object-fit: cover;"
                    onerror="this.onerror=null;this.src='{{ asset('images/services/default.svg') }}';"
                >
            </div>
        </div>
    </div>
</section>

{{-- 2. Summary Cards --}}
<section class="mb-5">
    <div class="row g-3 g-lg-4">
        <div class="col-md-4">
            <x-summary-card
                label="Total Pesanan"
                :value="$orders"
                icon="bi-bag-check"
                accent="navy"
                subtitle="Riwayat pemesanan kamu"
                :href="route('mahasiswa.orders.index')"
            />
        </div>
        <div class="col-md-4">
            <x-summary-card
                label="Pesanan Aktif"
                :value="$activeOrders"
                icon="bi-hourglass-split"
                accent="amber"
                subtitle="Menunggu atau sedang diproses"
                :href="route('mahasiswa.orders.index', ['status' => 'processing'])"
            />
        </div>
        <div class="col-md-4">
            <x-summary-card
                label="Layanan Tersedia"
                :value="$services"
                icon="bi-stars"
                accent="green"
                subtitle="Siap dipesan kapan saja"
                :href="route('mahasiswa.services.index')"
            />
        </div>
    </div>
</section>

<section class="d-flex flex-wrap gap-2 mb-5" aria-label="Menu pribadi">
    <a href="{{ route('mahasiswa.favorites.index') }}" class="btn btn-outline-danger kc-btn-soft">
        <i class="bi bi-heart me-1"></i> Layanan Favorit
    </a>
    <a href="{{ route('mahasiswa.addresses.index') }}" class="btn btn-outline-secondary kc-btn-soft">
        <i class="bi bi-geo-alt me-1"></i> Alamat Tersimpan
    </a>
</section>

{{-- 3. Kategori Layanan --}}
<section class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <span class="small fw-bold text-uppercase kc-link-green" style="letter-spacing: .06em;">Kategori Populer</span>
            <h2 class="h4 fw-bold mb-0 mt-1">Pilih Sesuai Kebutuhan Kos Kamu</h2>
        </div>
        <a href="{{ route('mahasiswa.services.index') }}" class="text-decoration-none fw-semibold kc-link-green small">
            Lihat seluruh katalog <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3">
        @foreach($categories as $categoryName => $meta)
            @php $count = $categoryCounts[$categoryName] ?? 0; @endphp
            <div class="col">
                <a href="{{ route('mahasiswa.services.index', ['category' => $categoryName]) }}" class="kc-category-card">
                    <div class="kc-icon-box mb-3" style="background: var(--kc-green-soft); color: var(--kc-green);">
                        <i class="bi {{ $meta['icon'] }} fs-4"></i>
                    </div>
                    <div class="fw-bold small kc-heading mb-1">{{ $categoryName }}</div>
                    <div class="kc-muted mt-auto" style="font-size: .78rem;">
                        {{ $count }} layanan
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- 4. Layanan Populer --}}
<section class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <span class="small fw-bold text-uppercase kc-link-green" style="letter-spacing: .06em;">Rekomendasi</span>
            <h2 class="h4 fw-bold mb-0 mt-1">Layanan Paling Banyak Dipesan</h2>
        </div>
        <a href="{{ route('mahasiswa.services.index', ['sort' => 'popular']) }}" class="btn btn-sm btn-outline-secondary kc-btn-soft px-3">
            Jelajahi {{ $services }} Layanan <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @if($popularServices->isEmpty())
        <div class="card kc-card p-5 text-center">
            <i class="bi bi-inbox fs-1 kc-muted mb-2"></i>
            <p class="kc-muted mb-0">Belum ada layanan aktif yang tersedia saat ini.</p>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">
            @foreach($popularServices as $service)
                <div class="col">
                    <x-service-card :service="$service" />
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- 5. Pesanan Terbaru --}}
<section class="card kc-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Pesanan Terbaru</h2>
            <p class="small kc-muted mb-0">Pantau status kebersihan kamar kos kamu secara langsung.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('mahasiswa.orders.create') }}" class="btn btn-sm btn-success fw-semibold">
                <i class="bi bi-plus-lg me-1"></i>Pesan Baru
            </a>
            <a href="{{ route('mahasiswa.orders.index') }}" class="btn btn-sm btn-outline-secondary kc-btn-soft">
                Lihat Semua
            </a>
        </div>
    </div>

    @if($recentOrders->isEmpty())
        <div class="text-center py-5">
            <div class="kc-icon-box mx-auto mb-3" style="width: 60px; height: 60px; background: var(--kc-bg); color: var(--kc-muted);">
                <i class="bi bi-receipt fs-3"></i>
            </div>
            <h3 class="h6 fw-bold kc-heading mb-1">Belum Ada Pesanan</h3>
            <p class="small kc-muted mb-3">Mulai pesan layanan kebersihan pertama kamu dari katalog KostCare.</p>
            <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-success btn-sm px-4">
                Pilih Layanan Sekarang
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Tanggal Pengerjaan</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img
                                        src="{{ $order->service->image_url }}"
                                        alt="{{ $order->service->name }}"
                                        class="rounded-3 object-fit-cover flex-shrink-0"
                                        style="width: 46px; height: 46px;"
                                        onerror="this.onerror=null;this.src='{{ $order->service->fallback_image_url }}';"
                                    >
                                    <div>
                                        <div class="fw-semibold kc-heading">{{ $order->service->name }}</div>
                                        <div class="small kc-muted">{{ $order->service->category }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $order->order_date->format('d M Y') }}</div>
                                <div class="small kc-muted">{{ substr($order->order_time, 0, 5) }} WIB</div>
                            </td>
                            <td class="fw-semibold" style="color: var(--kc-navy);">
                                {{ $order->formatted_total_price }}
                            </td>
                            <td>
                                <x-status-badge :status="$order->status" />
                            </td>
                            <td class="text-end">
                                <a href="{{ route('mahasiswa.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary kc-btn-soft">
                                    Detail <i class="bi bi-chevron-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
