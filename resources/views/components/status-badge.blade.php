@props([
    'status' => 'pending',
    'type' => 'order',
])

@php
    $normalized = strtolower((string) $status);
    $map = [
        'pending' => [
            'label' => 'Menunggu',
            'bg' => '#FEF3C7',
            'color' => '#92400E',
            'dot' => '#F59E0B',
            'icon' => 'bi-clock',
        ],
        'verified' => [
            'label' => 'Terverifikasi',
            'bg' => '#E0F2FE',
            'color' => '#075985',
            'dot' => '#0EA5E9',
            'icon' => 'bi-patch-check',
        ],
        'in_progress' => [
            'label' => 'Diproses',
            'bg' => '#EDE9FE',
            'color' => '#5B21B6',
            'dot' => '#7C3AED',
            'icon' => 'bi-arrow-repeat',
        ],
        'completed' => [
            'label' => 'Selesai',
            'bg' => '#DCFCE7',
            'color' => '#166534',
            'dot' => '#20A879',
            'icon' => 'bi-check-circle-fill',
        ],
        'cancelled' => [
            'label' => 'Dibatalkan',
            'bg' => '#FEE2E2',
            'color' => '#991B1B',
            'dot' => '#EF4444',
            'icon' => 'bi-x-circle',
        ],
        'menunggu' => [
            'label' => 'Menunggu Petugas',
            'bg' => '#FEF3C7',
            'color' => '#92400E',
            'dot' => '#F59E0B',
            'icon' => 'bi-hourglass-split',
        ],
        'diterima' => [
            'label' => 'Petugas Ditugaskan',
            'bg' => '#E0F2FE',
            'color' => '#075985',
            'dot' => '#0EA5E9',
            'icon' => 'bi-person-check',
        ],
        'sedang_dikerjakan' => [
            'label' => 'Sedang Dikerjakan',
            'bg' => '#EDE9FE',
            'color' => '#5B21B6',
            'dot' => '#7C3AED',
            'icon' => 'bi-stars',
        ],
        'selesai' => [
            'label' => 'Selesai Dikerjakan',
            'bg' => '#DCFCE7',
            'color' => '#166534',
            'dot' => '#20A879',
            'icon' => 'bi-check-circle-fill',
        ],
    ];

    $meta = $map[$normalized] ?? [
        'label' => ucfirst(str_replace('_', ' ', $normalized)),
        'bg' => '#F1F5F9',
        'color' => '#334155',
        'dot' => '#64748B',
        'icon' => 'bi-dot',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'kc-status-badge d-inline-flex align-items-center gap-1 fw-semibold']) }}
      style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }};">
    <i class="bi {{ $meta['icon'] }}" style="font-size: .78rem;"></i>
    <span>{{ $meta['label'] }}</span>
</span>
