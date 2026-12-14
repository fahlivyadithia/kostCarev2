@props([
    'action' => null,
    'value' => '',
    'placeholder' => 'Cari layanan kebersihan (mis. kamar mandi, sprei, deep cleaning)...',
    'name' => 'search',
])

<div {{ $attributes->merge(['class' => 'kc-search-shell']) }}>
    <div class="input-group kc-search-group align-items-center">
        <span class="input-group-text kc-search-icon border-0 bg-transparent ps-3 pe-2">
            <i class="bi bi-search fs-5"></i>
        </span>
        <input
            type="search"
            name="{{ $name }}"
            value="{{ $value }}"
            class="form-control border-0 bg-transparent shadow-none py-2 ps-1"
            placeholder="{{ $placeholder }}"
            aria-label="{{ $placeholder }}"
        >
        @if($value !== '')
            <a href="{{ $action ?? url()->current() }}"
               class="btn btn-link text-decoration-none kc-muted px-2 d-inline-flex align-items-center"
               title="Hapus kata kunci">
                <i class="bi bi-x-circle-fill"></i>
            </a>
        @endif
        <button class="btn btn-success kc-search-submit px-3 px-sm-4 fw-semibold" type="submit">
            <i class="bi bi-search d-sm-none"></i>
            <span class="d-none d-sm-inline">Cari Layanan</span>
        </button>
    </div>
</div>
