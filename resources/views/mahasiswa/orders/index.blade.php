@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none kc-muted">Dashboard</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--kc-navy);">Pesanan Saya</li>
            </ol>
        </nav>
        <h1 class="h2 fw-bold mb-1">Pesanan Saya</h1>
        <p class="kc-muted mb-0">Pantau seluruh status pemesanan layanan kebersihan kamu.</p>
    </div>
    <a class="btn btn-success fw-semibold px-4 align-self-start align-self-md-auto" href="{{ route('mahasiswa.services.index') }}">
        <i class="bi bi-plus-lg me-1"></i> Pesan Layanan
    </a>
</div>

@include('partials.alerts')

{{-- Status Filter Tabs & Search --}}
<section class="card kc-card p-3 p-lg-4 mb-4">
    <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        @php
            $tabs = [
                'all' => ['label' => 'Semua Pesanan', 'icon' => 'bi-list-ul', 'count' => $statusCounts['all']],
                'pending' => ['label' => 'Menunggu', 'icon' => 'bi-clock', 'count' => $statusCounts['pending']],
                'processing' => ['label' => 'Diproses', 'icon' => 'bi-arrow-repeat', 'count' => $statusCounts['processing']],
                'completed' => ['label' => 'Selesai', 'icon' => 'bi-check-circle', 'count' => $statusCounts['completed']],
                'cancelled' => ['label' => 'Dibatalkan', 'icon' => 'bi-x-circle', 'count' => $statusCounts['cancelled']],
            ];
        @endphp

        <div class="d-flex flex-wrap gap-2">
            @foreach($tabs as $key => $tab)
                <a href="{{ route('mahasiswa.orders.index', array_filter(['status' => $key === 'all' ? null : $key, 'search' => $search ?: null])) }}"
                   class="kc-filter-pill {{ $statusFilter === $key ? 'active' : '' }}">
                    <i class="bi {{ $tab['icon'] }}"></i>
                    <span>{{ $tab['label'] }}</span>
                    <span class="kc-pill-count">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('mahasiswa.orders.index') }}" class="d-flex gap-2" style="min-width: 260px;">
            @if($statusFilter !== 'all')
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <div class="input-group kc-input-group">
                <span class="input-group-text bg-white border-end-0 kc-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="search" name="search" value="{{ $search }}" class="form-control border-start-0 bg-white shadow-none" placeholder="Cari pesanan / alamat...">
                <button class="btn btn-primary btn-sm px-3" type="submit">Cari</button>
            </div>
        </form>
    </div>
</section>

{{-- Orders List --}}
<div class="card kc-card p-3 p-lg-4">
    @if($orders->isEmpty())
        <div class="text-center py-5">
            <div class="kc-icon-box mx-auto mb-3" style="width: 68px; height: 68px; background: var(--kc-bg); color: var(--kc-muted);">
                <i class="bi bi-inbox fs-2"></i>
            </div>
            <h2 class="h5 fw-bold mb-2">
                @if($statusFilter !== 'all' || $search !== '')
                    Tidak Ada Pesanan yang Cocok
                @else
                    Kamu Belum Memiliki Pesanan
                @endif
            </h2>
            <p class="kc-muted mb-4 mx-auto" style="max-width: 420px;">
                @if($statusFilter !== 'all' || $search !== '')
                    Coba pilih tab status lain atau hapus kata kunci pencarian.
                @else
                    Yuk jelajahi katalog layanan KostCare dan buat kamar kos kamu lebih bersih dan nyaman!
                @endif
            </p>
            @if($statusFilter !== 'all' || $search !== '')
                <a href="{{ route('mahasiswa.orders.index') }}" class="btn btn-outline-secondary kc-btn-soft px-4">
                    Tampilkan Semua Pesanan
                </a>
            @else
                <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-success px-4">
                    Jelajahi Katalog Layanan
                </a>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Layanan</th>
                        <th>Jadwal</th>
                        <th>Alamat</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="fw-semibold kc-muted">#{{ $order->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img
                                        src="{{ $order->service->image_url }}"
                                        alt="{{ $order->service->name }}"
                                        class="rounded-3 object-fit-cover flex-shrink-0"
                                        style="width: 48px; height: 48px;"
                                        onerror="this.onerror=null;this.src='{{ $order->service->fallback_image_url }}';"
                                    >
                                    <div>
                                        <div class="fw-semibold kc-heading">{{ $order->service->name }}</div>
                                        <div class="small kc-muted">
                                            {{ $order->service->category }}
                                            @if($order->assignment?->cleaner)
                                                · Petugas: {{ $order->assignment->cleaner->name }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $order->order_date->format('d M Y') }}</div>
                                <div class="small kc-muted">{{ substr($order->order_time, 0, 5) }} WIB</div>
                            </td>
                            <td class="small">{{ Str::limit($order->address, 36) }}</td>
                            <td class="fw-semibold kc-heading">{{ $order->formatted_total_price }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary kc-btn-soft" href="{{ route('mahasiswa.orders.show', $order) }}">
                                    Detail
                                </a>
                                @if($order->status === 'pending')
                                    <a class="btn btn-sm btn-outline-primary ms-1" href="{{ route('mahasiswa.orders.edit', $order) }}">
                                        Edit
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$orders" />
    @endif
</div>
@endsection
