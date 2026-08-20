@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $filePreview = $d->file_path ?? '';
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Banner</h4>
        <a href="{{ url('admin/cms/banner/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cms/banner/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Banner Type</label>
                                <select class="form-select" name="banner_type_id">
                                    <option value="">Select Banner Type</option>
                                    @foreach ($bannerTypes ?? [] as $type)
                                        @php
                                            $typeId = is_array($type) ? ($type['id'] ?? '') : ($type->id ?? '');
                                            $typeName = is_array($type) ? ($type['name'] ?? '') : ($type->name ?? '');
                                        @endphp
                                        <option value="{{ $typeId }}" @selected(old('banner_type_id', (string) ($d->banner_type_id ?? '')) === (string) $typeId)>{{ $typeName }}</option>
                                    @endforeach
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Image or Video</label>
                                <input type="file" class="form-control" id="file_input" accept="image/*,video/*">
                                <input type="hidden" name="file" id="file" value="{{ old('file', $d->file ?? '') }}">
                                <small class="text-muted d-block mt-1">Image must be 1350 X 600 pixels</small>
                                <div id="file-preview" class="mt-2">
                                    @include('admin.partials.media-preview-item', [
                                        'previewUrl' => $filePreview ?? '',
                                        'hiddenTarget' => '#file',
                                        'previewTarget' => '#file-preview',
                                        'type' => 'image',
                                    ])
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Image Alt Text</label>
                                <input type="text" class="form-control" name="alt_text" value="{{ old('alt_text', $d->alt_text ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="1" @selected(old('status', (string) ($d->status ?? '1')) === '1')>Active</option>
                                    <option value="0" @selected(old('status', (string) ($d->status ?? '1')) === '0')>Inactive</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary submit-button mt-4">Save</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
@include('admin.partials.media-remove-script')
@include('admin.partials.ajax-form-script')
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);

        $('#file_input').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            const formData = new FormData();
            formData.append('files[]', file);
            formData.append('_token', csrfToken);
            $.ajax({
                url: uploadUrl, type: 'POST', data: formData, processData: false, contentType: false, dataType: 'json',
                success: function(res) {
                    if (res.status == 1 && res.data && res.data.length) {
                        const fileName = res.data[0].fileName;
                        const filePath = res.data[0].path || (tempBaseUrl + '/' + fileName);
                        $('#file').val(fileName);
                        if (file.type.startsWith('video/')) {
                            renderMediaLinkPreview('#file-preview', '#file', filePath, 'View uploaded video');
                        } else {
                            renderMediaImagePreview('#file-preview', '#file', filePath, 'Banner');
                        }
                    }
                }
            });
        });
    })();
</script>
@endsection
