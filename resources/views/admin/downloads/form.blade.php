@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $downloadBaseUrl = asset('storage/uploads/downloads');
    $selectedCategoryId = (int) old('download_category_id', $d->download_category_id ?? 0);
    $imagePreview = $d->image_path ?? (!empty($d->image) ? $downloadBaseUrl . '/' . $d->image : '');
    $filePreview = $d->file_path ?? (!empty($d->file) ? $downloadBaseUrl . '/' . $d->file : '');
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Downloads</h4>
        <a href="{{ url('admin/downloads/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/downloads/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Download Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $d->title ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Category</label>
                                <select class="form-select select2-category" name="download_category_id" data-placeholder="Select category">
                                    <option value="">Select category</option>
                                    @foreach ($categories ?? [] as $category)
                                        @php
                                            $catId = (int) (is_array($category) ? ($category['id'] ?? 0) : ($category->id ?? 0));
                                            $catName = is_array($category) ? ($category['name'] ?? '') : ($category->name ?? '');
                                        @endphp
                                        @if ($catId)
                                            <option value="{{ $catId }}" @selected($selectedCategoryId === $catId)>{{ $catName }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="1" @selected(old('status', (string) ($d->status ?? '1')) === '1')>Active</option>
                                    <option value="0" @selected(old('status', (string) ($d->status ?? '1')) === '0')>Inactive</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" id="image_file" accept="image/*">
                                <input type="hidden" name="image" id="image" value="{{ old('image', $d->image ?? '') }}">
                                <small class="text-muted d-block mt-1">Image must be 1200 x 800 pixels and under 1 MB in size</small>
                                <div id="image-preview" class="mt-2">
                                    @include('admin.partials.media-preview-item', [
                                        'previewUrl' => $imagePreview ?? '',
                                        'hiddenTarget' => '#image',
                                        'previewTarget' => '#image-preview',
                                        'type' => 'image',
                                    ])
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">File <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="download_file" accept=".pdf,.doc,.docx,application/pdf">
                                <input type="hidden" name="file" id="file" value="{{ old('file', $d->file ?? '') }}">
                                <div id="file-preview" class="mt-2">
                                    @include('admin.partials.media-preview-item', [
                                        'previewUrl' => $filePreview ?? '',
                                        'hiddenTarget' => '#file',
                                        'previewTarget' => '#file-preview',
                                        'type' => 'link',
                                        'label' => 'View current file',
                                    ])
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary submit-button">Save</button>
    </form>
</div>
@endsection

@section('scripts')
@include('admin.partials.media-remove-script')
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);
        const form = document.getElementById('ajax-form');

        function uploadFile(file, onSuccess) {
            const formData = new FormData();
            formData.append('files[]', file);
            formData.append('_token', csrfToken);

            $.ajax({
                url: uploadUrl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status == 1 && res.data && res.data.length) {
                        onSuccess(res.data[0]);
                    } else if (res.error) {
                        $('.ajax-msg').html('<div class="alert alert-danger" role="alert"><span>' + res.error + '</span></div>');
                    }
                },
                error: function() {
                    $('.ajax-msg').html('<div class="alert alert-danger" role="alert"><span>Upload failed. Please try again.</span></div>');
                }
            });
        }

        $('#image_file').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            uploadFile(file, function(item) {
                $('#image').val(item.fileName);
                renderMediaImagePreview('#image-preview', '#image', tempBaseUrl + '/' + item.fileName, 'Download image');
            });
        });

        $('#download_file').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            uploadFile(file, function(item) {
                $('#file').val(item.fileName);
                renderMediaLinkPreview('#file-preview', '#file', tempBaseUrl + '/' + item.fileName, 'Preview uploaded file');
            });
        });

        $(function() {
            const $categorySelect = $('.select2-category');
            if ($categorySelect.length && $.fn.select2) {
                if ($categorySelect.hasClass('select2-hidden-accessible')) {
                    $categorySelect.select2('destroy');
                }
                $categorySelect.select2({
                    placeholder: $categorySelect.data('placeholder') || 'Select category',
                    allowClear: true,
                    width: '100%',
                });
            }
        });

        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();

            const submitBtn = form.querySelector('.submit-button');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Please wait...';

            $.post($(this).attr('action'), $(form).serialize(), function(res) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Save';
                processAjaxResponse(res, 1000, $(form));
            }, 'json').fail(function(xhr) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Save';
                if (typeof showAjaxRequestError === 'function') {
                    showAjaxRequestError(xhr, form);
                }
            });
        });
    })();
</script>
@endsection
