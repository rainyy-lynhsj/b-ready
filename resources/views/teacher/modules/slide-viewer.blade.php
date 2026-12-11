<section x-data="slideViewer(@js($previewUrl))" tabindex="0" aria-label="PowerPoint slide viewer"
         @keydown.left.prevent="move(-1)" @keydown.right.prevent="move(1)"
         class="overflow-hidden rounded-xl border border-slate-200 bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-700">
    <div class="bg-slate-100 p-2 sm:p-4">
        <div x-ref="stage" :aria-busy="loading" class="relative flex h-[min(65vh,42rem)] min-h-48 items-center justify-center">
            <p x-show="loading" role="status" class="text-sm text-slate-600">Loading slide…</p>
            <p x-show="error" x-cloak role="alert" class="text-sm text-rose-700">The slide could not load. Use Open full size to view the deck.</p>
            <canvas x-ref="slide" x-show="!loading && !error" x-cloak role="img" :aria-label="'Slide ' + page + ' of ' + pageCount"></canvas>
        </div>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-3 py-3 sm:px-4">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="move(-1)" :disabled="page <= 1" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 disabled:cursor-default disabled:opacity-50">Previous</button>
            <span x-show="pageCount" x-cloak role="status" class="px-1 text-sm font-semibold text-slate-700" x-text="'Slide ' + page + ' of ' + pageCount"></span>
            <button type="button" @click="move(1)" :disabled="page >= pageCount" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 disabled:cursor-default disabled:opacity-50">Next</button>
        </div>
        <a href="{{ $previewUrl }}#page=1&view=Fit" target="_blank" rel="noopener" class="text-sm font-semibold text-teal-800 hover:underline">Open full size</a>
    </div>
</section>
