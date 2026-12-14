@props([
    'categories' => [],
    'categoryCounts' => collect(),
    'activeCategory' => '',
    'totalCount' => null,
    'routeName' => 'mahasiswa.services.index',
    'queryParams' => [],
])

@php
    $baseParams = collect($queryParams)->except(['category', 'page'])->filter(fn($v) => $v !== null && $v !== '')->all();
@endphp

<div {{ $attributes->merge(['class' => 'kc-chips-scroll d-flex flex-nowrap flex-md-wrap gap-2 align-items-center']) }}>
    <a href="{{ route($routeName, $baseParams) }}"
       class="kc-chip {{ $activeCategory === '' ? 'active' : '' }}">
        <i class="bi bi-grid-fill"></i>
        <span>Semua</span>
        @if(!is_null($totalCount))
            <span class="kc-chip-count">{{ $totalCount }}</span>
        @endif
    </a>

    @foreach($categories as $name => $meta)
        @php
            $count = $categoryCounts[$name] ?? 0;
            $isActive = $activeCategory === $name;
        @endphp
        <a href="{{ route($routeName, array_merge($baseParams, ['category' => $name])) }}"
           class="kc-chip {{ $isActive ? 'active' : '' }}">
            <i class="bi {{ $meta['icon'] ?? 'bi-stars' }}"></i>
            <span>{{ $name }}</span>
            <span class="kc-chip-count">{{ $count }}</span>
        </a>
    @endforeach
</div>
