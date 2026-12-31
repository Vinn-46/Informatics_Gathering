{{-- Pindah halaman: tema terang dan Bahasa Indonesia (pengganti bawaan Laravel) --}}
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="{{ __('Pindah halaman') }}">
        <p class="text-sm text-slate-600">
            {{ __('Menampilkan') }} <span class="font-semibold">{{ $paginator->firstItem() }}</span>–<span
                class="font-semibold">{{ $paginator->lastItem() }}</span>
            {{ __('dari') }} <span class="font-semibold">{{ $paginator->total() }}</span> {{ __('peserta') }}
        </p>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-link" aria-disabled="true"><i data-lucide="chevron-left" class="size-4"></i></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-link" rel="prev"
                    aria-label="{{ __('Halaman sebelumnya') }}"><i data-lucide="chevron-left" class="size-4"></i></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-link">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-link" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-link"
                                aria-label="{{ __('Halaman :page', ['page' => $page]) }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-link" rel="next"
                    aria-label="{{ __('Halaman berikutnya') }}"><i data-lucide="chevron-right" class="size-4"></i></a>
            @else
                <span class="page-link" aria-disabled="true"><i data-lucide="chevron-right" class="size-4"></i></span>
            @endif
        </div>
    </nav>
@endif
