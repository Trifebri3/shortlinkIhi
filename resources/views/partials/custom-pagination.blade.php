@if ($paginator->hasPages())
    <div class="flex flex-col sm:flex-row items-center justify-between px-6 py-4 bg-emerald-50/10 border-t border-emerald-50/50 gap-4 mt-2 rounded-2xl">
        <div class="text-[11px] text-emerald-800/60 font-bold uppercase tracking-wider">
            Menampilkan {{ $paginator->firstItem() ?? 0 }} - {{ $paginator->lastItem() ?? 0 }} dari {{ number_format($paginator->total()) }} Data
        </div>
        
        <div class="flex items-center space-x-1">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="px-3.5 py-2 text-[10px] font-bold text-emerald-800/30 bg-emerald-50/20 rounded-xl cursor-not-allowed uppercase tracking-widest">&larr; Sblm</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3.5 py-2 text-[10px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-600 hover:text-white rounded-xl transition-all uppercase tracking-widest shadow-sm">&larr; Sblm</a>
            @endif

            {{-- Pages Numbers --}}
            @php
                $start = max($paginator->currentPage() - 2, 1);
                $end = min($start + 4, $paginator->lastPage());
                if ($end - $start < 4) {
                    $start = max($end - 4, 1);
                }
            @endphp
            @for ($i = $start; $i <= $end; $i++)
                @if ($i == $paginator->currentPage())
                    <span class="px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 rounded-xl shadow-sm">{{ $i }}</span>
                @else
                    <a href="{{ $paginator->url($i) }}" class="px-3 py-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-all">{{ $i }}</a>
                @endif
            @endfor

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3.5 py-2 text-[10px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-600 hover:text-white rounded-xl transition-all uppercase tracking-widest shadow-sm">Lanj &rarr;</a>
            @else
                <span class="px-3.5 py-2 text-[10px] font-bold text-emerald-800/30 bg-emerald-50/20 rounded-xl cursor-not-allowed uppercase tracking-widest">Lanj &rarr;</span>
            @endif
        </div>
    </div>
@else
    <div class="px-6 py-4 bg-emerald-50/10 border-t border-emerald-50/50 rounded-2xl flex items-center justify-between mt-2">
        <div class="text-[11px] text-emerald-800/60 font-bold uppercase tracking-wider">
            Menampilkan {{ $paginator->firstItem() ?? 0 }} - {{ $paginator->lastItem() ?? 0 }} dari {{ number_format($paginator->total()) }} Data
        </div>
    </div>
@endif
