<footer class="kc-footer mt-auto">
    <div class="container py-4">
        <div class="row align-items-center gy-3">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="fw-bold" style="color: var(--kc-navy);">KOST<span style="color: var(--kc-green);">CARE</span></span>
                    <span class="badge rounded-pill text-bg-light border small fw-normal">Telkom University Area</span>
                </div>
                <p class="small kc-muted mb-0">
                    Platform layanan jasa kebersihan kamar kos dan asrama mahasiswa yang cepat, transparan, dan terpercaya.
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                @auth
                    @if(auth()->user()->role === 'mahasiswa')
                        <div class="d-flex flex-wrap justify-content-md-end gap-3 small mb-2">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none kc-muted hover-dark">Dashboard</a>
                            <a href="{{ route('mahasiswa.services.index') }}" class="text-decoration-none kc-muted hover-dark">Katalog Layanan</a>
                            <a href="{{ route('mahasiswa.orders.index') }}" class="text-decoration-none kc-muted hover-dark">Pesanan Saya</a>
                            <a href="{{ route('mahasiswa.orders.create') }}" class="text-decoration-none kc-link-green fw-semibold">Pesan Layanan</a>
                        </div>
                    @endif
                @endauth
                <div class="small kc-muted">&copy; {{ date('Y') }} KostCare. Kebersihan nyaman untuk produktivitas kampus.</div>
            </div>
        </div>
    </div>
</footer>
