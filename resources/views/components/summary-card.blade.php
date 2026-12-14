@props([
    'label',
    'value',
    'icon' => 'bi-grid',
    'accent' => 'green',
    'subtitle' => null,
    'href' => null,
])

@php
    $accents = [
        'green' => ['bg' => '#E8F7F1', 'color' => '#20A879'],
        'navy' => ['bg' => '#E8EEF5', 'color' => '#142D46'],
        'amber' => ['bg' => '#FEF3C7', 'color' => '#D97706'],
        'sky' => ['bg' => '#E0F2FE', 'color' => '#0284C7'],
    ];
    $theme = $accents[$accent] ?? $accents['green'];
@endphp

<div {{ $attributes->merge(['class' => 'card kc-card kc-stat-card h-100']) }}>
    <div class="card-body p-4 d-flex flex-column justify-content-between">
        <div class="d-flex align-items-start justify-content-between gap-3">
            <div>
                <div class="kc-muted small fw-semibold text-uppercase mb-2" style="letter-spacing: .04em; font-size: .75rem;">
                    {{ $label }}
                </div>
                <div class="kc-stat-value">{{ $value }}</div>
            </div>
            <div class="kc-icon-box flex-shrink-0" style="background: {{ $theme['bg'] }}; color: {{ $theme['color'] }};">
                <i class="bi {{ $icon }} fs-4"></i>
            </div>
        </div>
        @if($subtitle || $href)
            <div class="mt-3 pt-2 border-top border-light-subtle d-flex align-items-center justify-content-between small">
                <span class="kc-muted">{{ $subtitle }}</span>
                @if($href)
                    <a href="{{ $href }}" class="text-decoration-none fw-semibold kc-link-green">
                        Lihat <i class="bi bi-arrow-right-short"></i>
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
