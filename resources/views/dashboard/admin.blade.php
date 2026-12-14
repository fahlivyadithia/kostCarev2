@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="kc-admin-dashboard">
    <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-success fw-semibold text-uppercase small mb-1">Pusat Operasional</p>
            <h1 class="h3 fw-bold mb-1">Dashboard Admin</h1>
            <p class="text-muted mb-0">Selamat datang kembali! Pantau seluruh aktivitas operasional KostCare.</p>
        </div>
        <div class="kc-dashboard-date d-flex align-items-center gap-3">
            <span class="kc-dashboard-date-icon"><i class="bi bi-calendar3"></i></span>
            <span><small class="text-muted d-block">Hari ini</small><strong>{{ $today }}</strong></span>
        </div>
    </header>

    @php
        $stats = [
            ['Total Pesanan', $orders, 'bi-bag-check-fill', 'primary'],
            ['Menunggu Verifikasi', $pending, 'bi-clock-history', 'warning'],
            ['Sedang Berjalan', $running, 'bi-person-workspace', 'info'],
            ['Pesanan Selesai', $completed, 'bi-check-circle-fill', 'success'],
            ['Total Petugas', $cleaners, 'bi-people-fill', 'secondary'],
            ['Layanan Aktif', $activeServices, 'bi-box-seam-fill', 'danger'],
        ];
    @endphp

    <section class="row g-3 mb-4" aria-label="Statistik operasional">
        @foreach($stats as [$label, $value, $icon, $accent])
            <div class="col-6 col-xl-4">
                <article class="kc-dashboard-stat kc-dashboard-stat-{{ $accent }} h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="kc-dashboard-stat-icon"><i class="bi {{ $icon }}"></i></span>
                        <span class="small text-muted">Total</span>
                    </div>
                    <div class="kc-dashboard-stat-value">{{ number_format($value) }}</div>
                    <div class="kc-dashboard-stat-label">{{ $label }}</div>
                </article>
            </div>
        @endforeach
    </section>

    <section class="row g-4 mb-4" aria-label="Grafik operasional">
        <div class="col-xl-8">
            <article class="card kc-dashboard-panel h-100">
                <div class="kc-dashboard-panel-heading">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Pesanan 30 Hari Terakhir</h2>
                        <p class="text-muted small mb-0">Jumlah pesanan berdasarkan tanggal</p>
                    </div>
                    <span class="kc-panel-icon"><i class="bi bi-bar-chart-line"></i></span>
                </div>
                @if($dailyOrders->isEmpty())
                    <div class="kc-dashboard-empty"><i class="bi bi-bar-chart"></i><span>Belum ada data pesanan untuk ditampilkan.</span></div>
                @else
                    <div class="kc-chart-frame kc-chart-frame-orders"><canvas id="dailyOrdersChart"></canvas></div>
                @endif
            </article>
        </div>
        <div class="col-xl-4">
            <article class="card kc-dashboard-panel h-100">
                <div class="kc-dashboard-panel-heading">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Distribusi Status</h2>
                        <p class="text-muted small mb-0">Status seluruh pesanan</p>
                    </div>
                    <span class="kc-panel-icon"><i class="bi bi-pie-chart"></i></span>
                </div>
                @if($statusDistribution->isEmpty())
                    <div class="kc-dashboard-empty"><i class="bi bi-pie-chart"></i><span>Belum ada pesanan.</span></div>
                @else
                    <div class="kc-chart-frame kc-chart-frame-status"><canvas id="statusChart"></canvas></div>
                @endif
            </article>
        </div>
    </section>

    <section class="card kc-dashboard-panel mb-4">
        <div class="kc-dashboard-panel-heading">
            <div>
                <h2 class="h5 fw-bold mb-1">Pendapatan Bulanan</h2>
                <p class="text-muted small mb-0">Berdasarkan pesanan yang sedang berjalan dan selesai</p>
            </div>
            <span class="kc-panel-icon"><i class="bi bi-currency-exchange"></i></span>
        </div>
        @if($monthlyRevenue->isEmpty())
            <div class="kc-dashboard-empty"><i class="bi bi-graph-up"></i><span>Belum ada pendapatan untuk ditampilkan.</span></div>
        @else
            <div class="kc-chart-frame kc-chart-frame-revenue"><canvas id="revenueChart"></canvas></div>
        @endif
    </section>

    <section class="card kc-dashboard-panel mb-4">
        <div class="kc-dashboard-panel-heading">
            <div>
                <h2 class="h5 fw-bold mb-1">Pesanan Terbaru</h2>
                <p class="text-muted small mb-0">Pantau pesanan yang baru masuk ke KostCare</p>
            </div>
            <a class="btn btn-sm btn-outline-success" href="{{ route('admin.orders.index') }}">Lihat Semua Pesanan <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table kc-dashboard-table align-middle mb-0">
                <thead><tr><th>Nomor</th><th>Mahasiswa</th><th>Layanan</th><th>Tanggal</th><th>Harga</th><th>Status</th><th class="text-end">Detail</th></tr></thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="fw-semibold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->service->name }}</td>
                            <td>{{ $order->order_date->format('d M Y') }}</td>
                            <td class="text-nowrap">{{ $order->formatted_total_price }}</td>
                            <td><span class="badge text-bg-{{ match($order->status) {'completed' => 'success', 'cancelled' => 'danger', 'in_progress' => 'primary', 'verified' => 'info', default => 'warning'} }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></td>
                            <td class="text-end"><a class="btn btn-sm btn-light border" aria-label="Lihat pesanan #{{ $order->id }}" href="{{ route('admin.orders.show', $order) }}"><i class="bi bi-arrow-up-right"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="kc-dashboard-empty"><i class="bi bi-inbox"></i><span>Belum ada pesanan.</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card kc-dashboard-panel">
        <div class="kc-dashboard-panel-heading">
            <div>
                <h2 class="h5 fw-bold mb-1">Aktivitas Terbaru</h2>
                <p class="text-muted small mb-0">Aktivitas mahasiswa dan cleaner yang tercatat</p>
            </div>
            <span class="kc-panel-icon"><i class="bi bi-activity"></i></span>
        </div>
        @if($activities->isEmpty())
            <div class="kc-dashboard-empty"><i class="bi bi-activity"></i><span>Belum ada aktivitas.</span></div>
        @else
            <div class="row g-3">
                @foreach($activities as $activity)
                    <div class="col-md-6 col-xl-4">
                        <article class="kc-dashboard-activity">
                            <span class="kc-dashboard-activity-icon text-{{ $activity['color'] }} bg-{{ $activity['color'] }} bg-opacity-10"><i class="bi {{ $activity['icon'] }}"></i></span>
                            <div class="min-w-0">
                                <div class="small fw-semibold">{{ $activity['title'] }}</div>
                                <div class="small text-muted text-truncate">{{ $activity['detail'] }}</div>
                                <time class="small text-muted">{{ $activity['time']?->diffForHumans() }}</time>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection

@push('styles')
<style>
    .kc-admin-dashboard { --dash-border: #e7edf2; }
    .kc-dashboard-date { padding: .7rem 1rem; border: 1px solid var(--dash-border); border-radius: .85rem; background: #fff; }
    .kc-dashboard-date-icon, .kc-panel-icon { display: grid; place-items: center; flex: 0 0 auto; width: 40px; height: 40px; border-radius: .75rem; color: #168b64; background: #e8f7f1; }
    .kc-dashboard-stat { min-height: 142px; padding: 1rem 1.1rem; border: 1px solid var(--dash-border); border-radius: 1rem; background: #fff; box-shadow: 0 5px 18px rgba(20,45,70,.045); }
    .kc-dashboard-stat-icon { display: grid; place-items: center; width: 42px; height: 42px; border-radius: .8rem; font-size: 1.05rem; }
    .kc-dashboard-stat-primary .kc-dashboard-stat-icon { color: #3166c5; background: #edf3ff; }
    .kc-dashboard-stat-warning .kc-dashboard-stat-icon { color: #bd8300; background: #fff5d9; }
    .kc-dashboard-stat-info .kc-dashboard-stat-icon { color: #16859d; background: #e5f7fb; }
    .kc-dashboard-stat-success .kc-dashboard-stat-icon { color: #168b64; background: #e8f7f1; }
    .kc-dashboard-stat-secondary .kc-dashboard-stat-icon { color: #687889; background: #eef1f4; }
    .kc-dashboard-stat-danger .kc-dashboard-stat-icon { color: #c34f5c; background: #fff0f1; }
    .kc-dashboard-stat-value { margin-top: .65rem; color: var(--kc-navy); font-size: 1.65rem; line-height: 1.2; font-weight: 750; }
    .kc-dashboard-stat-label { margin-top: .18rem; color: var(--kc-muted); font-size: .83rem; }
    .kc-dashboard-panel { padding: 1.25rem; border-color: var(--dash-border); }
    .kc-dashboard-panel-heading { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.15rem; }
    .kc-dashboard-panel-heading h2 { font-size: 1rem; }
    .kc-panel-icon { width: 36px; height: 36px; }
    .kc-chart-frame { position: relative; width: 100%; }
    .kc-chart-frame-orders { height: 290px; }
    .kc-chart-frame-status { height: 290px; }
    .kc-chart-frame-revenue { height: 250px; }
    .kc-dashboard-empty { display: flex; min-height: 180px; flex-direction: column; align-items: center; justify-content: center; gap: .6rem; color: var(--kc-muted); text-align: center; }
    .kc-dashboard-empty i { font-size: 1.7rem; color: #aab6c2; }
    .kc-dashboard-table { min-width: 760px; }
    .kc-dashboard-table thead th { white-space: nowrap; background: #f8fafb; }
    .kc-dashboard-table tbody tr:last-child td { border-bottom: 0; }
    .kc-dashboard-activity { display: flex; align-items: flex-start; gap: .8rem; height: 100%; padding: .9rem; border: 1px solid var(--dash-border); border-radius: .8rem; }
    .kc-dashboard-activity-icon { display: grid; place-items: center; flex: 0 0 auto; width: 36px; height: 36px; border-radius: 50%; }
    @media (max-width: 575.98px) {
        .kc-dashboard-panel { padding: 1rem; }
        .kc-dashboard-panel-heading { align-items: flex-start; }
        .kc-dashboard-date { width: 100%; }
        .kc-dashboard-stat { min-height: 128px; padding: .85rem; }
        .kc-dashboard-stat-value { font-size: 1.45rem; }
        .kc-chart-frame-orders, .kc-chart-frame-status { height: 250px; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const chartFont = {family: 'Inter', color: '#8493A3'};
@if($dailyOrders->isNotEmpty())
new Chart(document.getElementById('dailyOrdersChart'), {
    type: 'bar',
    data: {
        labels: @json($dailyOrders->pluck('date')->map(fn ($date) => \Carbon\Carbon::parse($date)->format('d M'))),
        datasets: [{label: 'Pesanan', data: @json($dailyOrders->pluck('total')), backgroundColor: '#20A879', borderRadius: 6, maxBarThickness: 28}],
    },
    options: {maintainAspectRatio: false, plugins: {legend: {display: false}}, scales: {x: {grid: {display: false}, ticks: {...chartFont, maxRotation: 0, autoSkip: true}}, y: {beginAtZero: true, grid: {color: '#EDF1F4'}, ticks: {...chartFont, precision: 0}}}},
});
@endif
@if($statusDistribution->isNotEmpty())
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: @json($statusDistribution->keys()->map(fn ($status) => ucfirst(str_replace('_', ' ', (string) $status)))),
        datasets: [{data: @json($statusDistribution->values()), backgroundColor: ['#FFC107', '#20A879', '#5B8DEF', '#8493A3', '#DC3545'], borderWidth: 0}],
    },
    options: {maintainAspectRatio: false, cutout: '68%', plugins: {legend: {position: 'bottom', labels: {...chartFont, usePointStyle: true, padding: 14}}}},
});
@endif
@if($monthlyRevenue->isNotEmpty())
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: @json($monthlyRevenue->pluck('month')),
        datasets: [{label: 'Pendapatan', data: @json($monthlyRevenue->pluck('total')->map(fn ($value) => (float) $value)), borderColor: '#142D46', backgroundColor: 'rgba(20,45,70,.08)', fill: true, tension: .35}],
    },
    options: {maintainAspectRatio: false, plugins: {legend: {display: false}, tooltip: {callbacks: {label: (context) => 'Rp' + new Intl.NumberFormat('id-ID').format(context.raw)}}}, scales: {x: {grid: {display: false}, ticks: chartFont}, y: {beginAtZero: true, grid: {color: '#EDF1F4'}, ticks: {...chartFont, callback: (value) => 'Rp' + new Intl.NumberFormat('id-ID', {notation: 'compact'}).format(value)}}}},
});
@endif
</script>
@endpush
