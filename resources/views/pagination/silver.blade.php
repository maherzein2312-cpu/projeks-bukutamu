@if ($paginator->hasPages())
<nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3 text-sm">
  <p class="text-silver-600">
    Menampilkan <span class="font-semibold text-plum-900">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-plum-900">{{ $paginator->lastItem() }}</span>
    dari <span class="font-semibold text-plum-900">{{ $paginator->total() }}</span> data
  </p>

  <div class="flex flex-wrap items-center gap-1">
    @if ($paginator->onFirstPage())
      <span class="pg pg-off" aria-disabled="true" aria-label="Sebelumnya"><x-icon name="chevron-left" size="size-4"/></span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pg" aria-label="Sebelumnya"><x-icon name="chevron-left" size="size-4"/></a>
    @endif

    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="pg pg-off" aria-disabled="true">{{ $element }}</span>
      @endif
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="pg pg-on" aria-current="page">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="pg" aria-label="Halaman {{ $page }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pg" aria-label="Berikutnya"><x-icon name="chevron-right" size="size-4"/></a>
    @else
      <span class="pg pg-off" aria-disabled="true" aria-label="Berikutnya"><x-icon name="chevron-right" size="size-4"/></span>
    @endif
  </div>
</nav>
@endif
