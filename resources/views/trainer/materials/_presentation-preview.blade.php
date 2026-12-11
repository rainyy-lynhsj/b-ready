<div x-show="materialType === 'presentation'" x-cloak>
    <label for="preview_pdf" class="mb-1.5 block text-sm font-semibold text-slate-800">Slide preview (PDF, optional)</label>
    <input id="preview_pdf" name="preview_pdf" type="file" accept="application/pdf,.pdf" :disabled="materialType !== 'presentation'" class="w-full text-sm text-slate-700">
    <p class="mt-1 text-xs text-slate-600">Add the PDF export of your PowerPoint so teachers can read the slides inside B-READY.</p>
    @error('preview_pdf')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
</div>
