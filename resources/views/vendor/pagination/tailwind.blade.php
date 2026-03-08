@if ($paginator->hasPages())
<div class="mt-6">

    {{-- Info --}}
    <div class="text-center text-sm text-gray-500 mb-3">
        Menampilkan
        <span class="font-semibold text-gray-700">{{ $paginator->firstItem() }}</span>
        -
        <span class="font-semibold text-gray-700">{{ $paginator->lastItem() }}</span>
        dari
        <span class="font-semibold text-gray-700">{{ $paginator->total() }}</span>
        data
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">

        <div class="flex items-center gap-1 bg-white shadow-sm rounded-full px-2 py-1">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1 text-gray-300 text-sm cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m14.25 4.75l-6.19 6.19a1.5 1.5 0 0 0 0 2.12l6.19 6.19"/></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="px-3 py-1 text-sm rounded-full hover:bg-gray-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m14.25 4.75l-6.19 6.19a1.5 1.5 0 0 0 0 2.12l6.19 6.19"/></svg>
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)

                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <span class="px-3 py-1 text-sm rounded-full bg-green-500 text-white shadow">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3 py-1 text-sm rounded-full hover:bg-gray-100 transition">
                                {{ $page }}
                            </a>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="px-3 py-1 text-sm rounded-full hover:bg-gray-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m9.75 4.75l6.19 6.19a1.5 1.5 0 0 1 0 2.12l-6.19 6.19"/></svg>
                </a>
            @else
                <span class="px-3 py-1 text-gray-300 text-sm cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m9.75 4.75l6.19 6.19a1.5 1.5 0 0 1 0 2.12l-6.19 6.19"/></svg>
                </span>
            @endif

        </div>

    </div>

</div>
@endif
