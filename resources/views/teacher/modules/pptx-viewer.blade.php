<section x-data="pptxPreview(@js($previewUrl))" :aria-busy="loading"
         class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <p x-show="loading" x-cloak role="status" class="p-4 text-sm text-slate-600">Preparing PowerPoint preview…</p>
    <p x-show="error" x-cloak role="alert" class="p-4 text-sm text-rose-700">The presentation preview could not be loaded. Use Download PPTX to open the file.</p>
    <div x-ref="viewport" x-show="!error" class="max-h-[min(70vh,48rem)] overflow-auto bg-slate-100 p-2 sm:p-4">
        <div x-ref="slides"></div>
    </div>
</section>
