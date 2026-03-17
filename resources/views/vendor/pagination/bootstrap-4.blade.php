@if ($paginator->hasPages())
    <div class="flex flex-col items-center justify-center gap-4 py-6">
        <!-- Optional: Page Info -->
        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
            Page <span class="text-indigo-600">{{ $paginator->currentPage() }}</span> of {{ $paginator->lastPage() }}
        </p>

        <nav class="group">
            <ul
                class="inline-flex flex-wrap items-center gap-1.5 rounded-[1.25rem] bg-white/50 p-1.5 backdrop-blur-md border border-slate-200/60 shadow-xl shadow-slate-200/20">

                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li>
                        <span
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50/50 text-slate-300 cursor-not-allowed border border-transparent">
                            <i data-lucide="chevron-left" class="h-4 w-4"></i>
                        </span>
                    </li>
                @else
                    <li>
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-slate-600 shadow-sm border border-slate-100 transition-all hover:border-indigo-200 hover:text-indigo-600 hover:shadow-indigo-100 active:scale-90">
                            <i data-lucide="chevron-left" class="h-4 w-4"></i>
                        </a>
                    </li>
                @endif

                {{-- First Page --}}
                @if ($paginator->currentPage() > 3)
                    <li>
                        <a href="{{ $paginator->url(1) }}"
                            class="flex h-10 min-w-[40px] items-center justify-center rounded-xl bg-white px-3 text-xs font-black text-slate-600 shadow-sm border border-slate-100 transition-all hover:border-indigo-200 hover:text-indigo-600 hover:shadow-indigo-100 active:scale-95">
                            1
                        </a>
                    </li>
                    @if ($paginator->currentPage() > 4)
                        <li><span class="mx-1 text-slate-300 font-bold select-none">···</span></li>
                    @endif
                @endif

                {{-- Pages around current page --}}
                @for ($i = max(1, $paginator->currentPage() - 2); $i <= min($paginator->lastPage(), $paginator->currentPage() + 2); $i++)
                    @if ($i == $paginator->currentPage())
                        <li>
                            <span
                                class="relative flex h-10 min-w-[40px] items-center justify-center rounded-xl bg-indigo-600 px-3 text-xs font-black text-white shadow-xl shadow-indigo-200 border border-indigo-500">
                                <span
                                    class="absolute inset-0 rounded-xl bg-gradient-to-tr from-white/20 to-transparent opacity-50"></span>
                                <span class="relative">{{ $i }}</span>
                            </span>
                        </li>
                    @else
                        <li>
                            <a href="{{ $paginator->url($i) }}"
                                class="flex h-10 min-w-[40px] items-center justify-center rounded-xl bg-white px-3 text-xs font-black text-slate-500 shadow-sm border border-slate-100 transition-all hover:border-indigo-200 hover:text-indigo-600 hover:shadow-indigo-100 active:scale-95">
                                {{ $i }}
                            </a>
                        </li>
                    @endif
                @endfor

                {{-- Trailing ellipsis + last page --}}
                @if ($paginator->currentPage() < $paginator->lastPage() - 3)
                    @if ($paginator->currentPage() < $paginator->lastPage() - 4)
                        <li><span class="mx-1 text-slate-300 font-bold select-none">···</span></li>
                    @endif
                    <li>
                        <a href="{{ $paginator->url($paginator->lastPage()) }}"
                            class="flex h-10 min-w-[40px] items-center justify-center rounded-xl bg-white px-3 text-xs font-black text-slate-600 shadow-sm border border-slate-100 transition-all hover:border-indigo-200 hover:text-indigo-600 hover:shadow-indigo-100 active:scale-95">
                            {{ $paginator->lastPage() }}
                        </a>
                    </li>
                @endif

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li>
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-slate-600 shadow-sm border border-slate-100 transition-all hover:border-indigo-200 hover:text-indigo-600 hover:shadow-indigo-100 active:scale-90">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </li>
                @else
                    <li>
                        <span
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50/50 text-slate-300 cursor-not-allowed border border-transparent">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </span>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
@endif

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
