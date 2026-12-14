@php
    $currentServiceId = old('service_id', $order?->service_id ?? ($selectedService?->id ?? null));
    $activeService = $services->firstWhere('id', (int) $currentServiceId) ?? $services->first();
@endphp

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card kc-card p-4">
            <h2 class="h5 fw-bold mb-3">Detail Pemesanan</h2>
            <div class="row g-3">
                <div class="col-12">
                    <label for="service_id" class="form-label fw-semibold small">Layanan yang Dipilih <span class="text-danger">*</span></label>
                    <select id="service_id" name="service_id" class="form-select form-select-lg fs-6" required>
                        <option value="">Pilih layanan kebersihan</option>
                        @foreach($services as $service)
                            <option
                                value="{{ $service->id }}"
                                data-name="{{ $service->name }}"
                                data-category="{{ $service->category }}"
                                data-price="{{ $service->formatted_price }}"
                                data-duration="{{ $service->duration }} menit"
                                data-image="{{ $service->image_url }}"
                                data-fallback="{{ $service->fallback_image_url }}"
                                @selected((string) $currentServiceId === (string) $service->id)
                            >
                                {{ $service->name }} ({{ $service->category }}) · {{ $service->formatted_price }} · {{ $service->duration }} mnt
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="order_date" class="form-label fw-semibold small">Tanggal Pengerjaan <span class="text-danger">*</span></label>
                    <input
                        id="order_date"
                        type="date"
                        name="order_date"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('order_date', $order?->order_date?->format('Y-m-d') ?? now()->addDay()->toDateString()) }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="order_time" class="form-label fw-semibold small">Jam Pengerjaan <span class="text-danger">*</span></label>
                    <input
                        id="order_time"
                        type="time"
                        name="order_time"
                        value="{{ old('order_time', $order ? substr($order->order_time, 0, 5) : '09:00') }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="col-12">
                    <label for="address" class="form-label fw-semibold small">Alamat Kos / Asrama <span class="text-danger">*</span></label>
                    <textarea
                        id="address"
                        name="address"
                        class="form-control"
                        rows="2"
                        placeholder="Contoh: Asrama Putra Telkom University Gedung 3 Kamar 204 / Kos Sukabirus No. 12"
                        required
                    >{{ old('address', $order?->address) }}</textarea>
                </div>

                <div class="col-12">
                    <label for="notes" class="form-label fw-semibold small">Catatan Tambahan <span class="kc-muted fw-normal">(opsional)</span></label>
                    <textarea
                        id="notes"
                        name="notes"
                        class="form-control"
                        rows="3"
                        placeholder="Contoh: Tolong fokus bersihkan sudut bawah meja dan hubungi WA sebelum masuk gerbang kos."
                    >{{ old('notes', $order?->notes) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Live Price & Service Summary --}}
    <div class="col-lg-5">
        <div class="card kc-card p-4 position-sticky" style="top: 88px;">
            <h2 class="h5 fw-bold mb-3">Ringkasan Harga</h2>

            @if($activeService)
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-4" style="background: var(--kc-bg);">
                    <img
                        id="summary-image"
                        src="{{ $activeService->image_url }}"
                        alt="{{ $activeService->name }}"
                        class="rounded-3 object-fit-cover flex-shrink-0"
                        style="width: 72px; height: 56px;"
                        onerror="this.onerror=null;this.src='{{ $activeService->fallback_image_url }}';"
                    >
                    <div>
                        <div id="summary-category" class="small fw-semibold kc-link-green">{{ $activeService->category }}</div>
                        <div id="summary-name" class="fw-bold kc-heading">{{ $activeService->name }}</div>
                        <div id="summary-duration" class="small kc-muted"><i class="bi bi-clock me-1"></i>{{ $activeService->duration }} menit</div>
                    </div>
                </div>
            @endif

            <div class="d-flex flex-column gap-2 pb-3 mb-3 border-bottom border-light-subtle small">
                <div class="d-flex justify-content-between">
                    <span class="kc-muted">Harga Layanan</span>
                    <span id="summary-subtotal" class="fw-semibold kc-heading">{{ $activeService?->formatted_price ?? 'Rp0' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="kc-muted">Biaya Platform</span>
                    <span class="fw-semibold text-success">Gratis</span>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="fw-bold kc-heading">Total Pembayaran</span>
                <span id="summary-total" class="h4 fw-bold mb-0" style="color: var(--kc-green); font-family: 'Poppins', sans-serif;">
                    {{ $activeService?->formatted_price ?? 'Rp0' }}
                </span>
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100 fw-semibold mb-2">
                <i class="bi bi-check2-circle me-2"></i>{{ $submitLabel ?? 'Konfirmasi Pesanan' }}
            </button>
            <a href="{{ route('mahasiswa.services.index') }}" class="btn btn-outline-secondary kc-btn-soft w-100">
                Batal & Kembali ke Katalog
            </a>

            <div class="mt-3 small kc-muted d-flex align-items-start gap-2">
                <i class="bi bi-lock-fill mt-1"></i>
                <span>Harga ditentukan otomatis dari tarif resmi katalog KostCare.</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('service_id');
    if (!select) return;

    const updateSummary = () => {
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) return;
        const nameEl = document.getElementById('summary-name');
        const catEl = document.getElementById('summary-category');
        const durEl = document.getElementById('summary-duration');
        const subEl = document.getElementById('summary-subtotal');
        const totEl = document.getElementById('summary-total');
        const imgEl = document.getElementById('summary-image');

        if (nameEl) nameEl.textContent = opt.dataset.name || '';
        if (catEl) catEl.textContent = opt.dataset.category || '';
        if (durEl) durEl.innerHTML = '<i class="bi bi-clock me-1"></i>' + (opt.dataset.duration || '');
        if (subEl) subEl.textContent = opt.dataset.price || 'Rp0';
        if (totEl) totEl.textContent = opt.dataset.price || 'Rp0';
        if (imgEl && opt.dataset.image) {
            imgEl.src = opt.dataset.image;
            imgEl.onerror = function() {
                this.onerror = null;
                this.src = opt.dataset.fallback || '';
            };
        }
    };

    select.addEventListener('change', updateSummary);
});
</script>
@endpush
