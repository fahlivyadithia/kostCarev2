@props(['paginator'])

@if($paginator->hasPages() || $paginator->total() > 0)
    <div {{ $attributes->merge(['class' => 'd-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-4 pt-3 border-top border-light-subtle']) }}>
        <div class="small kc-muted">
            @if($paginator->total() > 0)
                Menampilkan <strong class="kc-heading">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> dari <strong class="kc-heading">{{ $paginator->total() }}</strong> data
            @endif
        </div>
        @if($paginator->hasPages())
            <div class="kc-pagination">
                {{ $paginator->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endif
