@php
    $previewUrl = $previewUrl ?? '';
    $hiddenTarget = $hiddenTarget ?? '';
    $previewTarget = $previewTarget ?? '';
    $type = $type ?? 'image';
    $label = $label ?? 'View file';
    $imgStyle = $imgStyle ?? 'max-height:120px;';
@endphp
@if (!empty($previewUrl))
<div class="media-preview-wrap position-relative d-inline-block border rounded p-1">
    @if ($type === 'link')
        <a href="{{ $previewUrl }}" target="_blank" class="btn btn-sm btn-label-primary">{{ $label }}</a>
    @else
        <img src="{{ $previewUrl }}" alt="Preview" style="{{ $imgStyle }}" class="rounded">
    @endif
    <button type="button"
        class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-media-item"
        style="line-height:1;padding:2px 6px;"
        data-target="{{ $hiddenTarget }}"
        data-preview="{{ $previewTarget }}">×</button>
</div>
@endif
