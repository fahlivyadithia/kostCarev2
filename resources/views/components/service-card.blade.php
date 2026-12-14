@props([
    'service',
    'badgeText' => null,
    'badgeTone' => 'green',
])

@php
    $categoryColors = [
        'Cleaning Kamar' => '#20A879',
        'Cleaning Kamar Mandi' => '#0EA5E9',
        'Cleaning Dapur' => '#D97706',
        'Cleaning Area Bersama' => '#4F46E5',
        'Laundry' => '#0D9488',
        'Deep Cleaning' => '#142D46',
    ];
    $catColor = $categoryColors[$service->category] ?? '#20A879';

    $highlightStyles = [
        'green' => 'background: rgba(32, 168, 121, 0.94); color: #FFFFFF;',
        'amber' => 'background: rgba(245, 158, 11, 0.95); color: #FFFFFF;',
        'navy' => 'background: rgba(20, 45, 70, 0.94); color: #FFFFFF;',
    ];
    $highlightStyle = $highlightStyles[$badgeTone] ?? $highlightStyles['green'];
@endphp

<article {{ $attributes->merge(['class' => 'card kc-card kc-service-card h-100 d-flex flex-column overflow-hidden']) }}>
    <a href="{{ route('mahasiswa.services.show', $service->slug ?: $service->id) }}" class="position-relative kc-service-thumb d-block text-decoration-none">
        <img
            src="{{ $service->image_url }}"
            alt="{{ $service->name }}"
            loading="lazy"
            class="w-100 h-100 object-fit-cover kc-service-img"
            onerror="this.onerror=null;this.src='{{ $service->fallback_image_url }}';"
        >
        <div class="kc-thumb-overlay"></div>

        <span class="kc-category-pill position-absolute top-0 start-0 m-3 d-inline-flex align-items-center gap-1">
            <span class="kc-cat-dot" style="background: {{ $catColor }};"></span>
            <i class="bi {{ $service->category_meta['icon'] }}" style="color: {{ $catColor }};"></i>
            <span>{{ $service->category }}</span>
        </span>

        @if($badgeText)
            <span class="kc-highlight-pill position-absolute bottom-0 start-0 m-3" style="{{ $highlightStyle }}">
                {{ $badgeText }}
            </span>
        @endif
    </a>

    <div class="card-body p-3 p-sm-4 d-flex flex-column flex-grow-1">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <span class="kc-duration-pill">
                <i class="bi bi-clock me-1"></i>{{ $service->duration }} menit
            </span>
            @if(($service->orders_count ?? 0) > 0)
                <span class="small kc-muted d-inline-flex align-items-center gap-1" style="font-size: .75rem;">
                    <i class="bi bi-bag-check text-success"></i> {{ $service->orders_count }}x dipesan
                </span>
            @endif
        </div>

        <h3 class="kc-card-title mb-2">
            <a href="{{ route('mahasiswa.services.show', $service->slug ?: $service->id) }}" class="text-decoration-none text-reset kc-card-title-link">
                {{ $service->name }}
            </a>
        </h3>

        <p class="kc-card-desc kc-muted mb-3">
            {{ $service->description }}
        </p>

        <div class="mt-auto pt-3 border-top border-light-subtle">
            <div class="d-flex align-items-end justify-content-between gap-2 mb-3">
                <div>
                    <div class="kc-muted" style="font-size: .72rem; line-height: 1.1;">Mulai dari</div>
                    <div class="kc-price-tag">{{ $service->formatted_price }}</div>
                </div>
                <span class="small fw-medium text-success d-inline-flex align-items-center gap-1" style="font-size: .76rem;">
                    <i class="bi bi-patch-check-fill"></i> Siap Dipesan
                </span>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('mahasiswa.services.show', $service->slug ?: $service->id) }}" class="btn btn-outline-secondary kc-btn-soft kc-btn-detail flex-shrink-0">
                    Detail
                </a>
                <a href="{{ route('mahasiswa.orders.create', ['service_id' => $service->id]) }}" class="btn btn-success kc-btn-book flex-grow-1 fw-semibold">
                    <span>Pesan Sekarang</span>
                    <i class="bi bi-arrow-right-short fs-5 lh-1"></i>
                </a>
            </div>
        </div>
    </div>
</article>
