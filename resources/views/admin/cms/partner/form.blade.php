@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $logoPreview = $d->logo_path ?? '';
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Partner</h4>
        <a href="{{ url('admin/cms/partner/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cms/partner/save') }}">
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
                                <label class="form-label">Logo</label>
                                <input type="file" class="form-control" id="logo_file" accept="image/*">
                                <input type="hidden" name="logo" id="logo" value="{{ old('logo', $d->logo ?? '') }}">
                                <div id="logo-preview" class="mt-2">
                                    @include('admin.partials.media-preview-item', [
                                        'previewUrl' => $logoPreview ?? '',
                                        'hiddenTarget' => '#logo',
                                        'previewTarget' => '#logo-preview',
                                        'type' => 'image',
                                        'imgStyle' => 'max-height:80px;',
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
                                <label class="form-label">Website URL</label>
                                <input type="text" class="form-control" name="website_url" value="{{ old('website_url', $d->website_url ?? '') }}">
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

        $('#logo_file').on('change', function() {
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
                        $('#logo').val(fileName);
                        renderMediaImagePreview('#logo-preview', '#logo', tempBaseUrl + '/' + fileName, 'Partner logo', 'max-height:80px;');
                    }
                }
            });
        });
    })();
</script>
@endsection
