@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-xs sm:text-sm text-cocoa/75 font-medium">
            Showing
            <span class="font-bold text-cocoa">{{ $paginator->firstItem() }}</span>
            to
            <span class="font-bold text-cocoa">{{ $paginator->lastItem() }}</span>
            of
            <span class="font-bold text-cocoa">{{ $paginator->total() }}</span>
            locations
        </p>

        <div class="flex flex-wrap items-center justify-center gap-2">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center px-4 py-2 rounded-full text-xs font-subheading font-semibold bg-[#F8E2BE]/60 text-cocoa/35 border-2 border-caramel/15 cursor-not-allowed">
                    &lsaquo; Prev
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-4 py-2 rounded-full text-xs font-subheading font-semibold bg-[#F8E2BE] text-cocoa border-2 border-caramel/30 hover:border-gorilla hover:bg-amber/20 transition">
                    &lsaquo; Prev
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex items-center justify-center px-2 py-2 text-xs font-bold text-cocoa/50">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-xs font-subheading font-bold bg-gorilla text-white border-2 border-gorilla shadow-sm">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full text-xs font-subheading font-semibold bg-[#F8E2BE] text-cocoa border-2 border-caramel/30 hover:border-gorilla hover:bg-amber/20 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-4 py-2 rounded-full text-xs font-subheading font-semibold bg-[#F8E2BE] text-cocoa border-2 border-caramel/30 hover:border-gorilla hover:bg-amber/20 transition">
                    Next &rsaquo;
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center px-4 py-2 rounded-full text-xs font-subheading font-semibold bg-[#F8E2BE]/60 text-cocoa/35 border-2 border-caramel/15 cursor-not-allowed">
                    Next &rsaquo;
                </span>
            @endif
        </div>
    </nav>
@endif
