@if ($material->file_path)
    <a href="{{ route('admin.courses.materials.show', [$courseId, $material]) }}" target="_blank" rel="noopener" class="shrink-0 text-xs font-bold text-emerald-700 hover:underline">
        {{ $material->presentationPreviewPath() ? 'Preview slides' : (in_array($material->type, ['video', 'pdf', 'image'], true) ? 'Open file' : 'Download file') }} &rarr;
    </a>
@elseif ($material->external_url)
    <a href="{{ $material->external_url }}" target="_blank" rel="noopener" class="shrink-0 text-xs font-bold text-emerald-700 hover:underline">Open resource &rarr;</a>
@endif
