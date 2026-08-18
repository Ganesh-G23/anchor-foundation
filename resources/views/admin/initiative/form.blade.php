@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $initiativeBaseUrl = asset('storage/uploads/ourinitiatives');
    $images = old('images', $d->images ?? []);
    if (!is_array($images)) {
        $images = [];
    }
    $imagesPath = $d->images_path ?? [];
    if (!is_array($imagesPath)) {
        $imagesPath = [];
    }
    $featuredPreview = $d->image_path ?? (!empty($d->image) ? $initiativeBaseUrl . '/' . $d->image : '');
    $seoDescriptionLen = strlen(old('seo_description', $d->seo_description ?? ''));
    $seoKeywordsLen = strlen(old('seo_keywords', $d->seo_keywords ?? ''));
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Initiative</h4>
        <a href="{{ url('admin/initiatives/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/initiatives/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Initiatives</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $d->title ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" id="image_file" accept="image/*">
                                <input type="hidden" name="image" id="image" value="{{ old('image', $d->image ?? '') }}">
                                <div id="image-preview" class="mt-2">
                                    @if (!empty($featuredPreview))
                                        <img src="{{ $featuredPreview }}" alt="Initiative image" style="max-height:120px;" class="rounded border">
                                    @endif
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Images</label>
                                <input type="file" class="form-control" id="gallery_files" accept="image/*" multiple>
                                <div id="gallery-preview" class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($images as $index => $image)
                                        @php
                                            $imageUrl = $imagesPath[$index] ?? ($initiativeBaseUrl . '/' . $image);
                                        @endphp
                                        <div class="gallery-item position-relative border rounded p-1" data-filename="{{ $image }}">
                                            <img src="{{ $imageUrl }}" alt="Gallery" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                                            <input type="hidden" name="images[]" value="{{ $image }}">
                                        </div>
                                    @endforeach
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Short Description</label>
                                <textarea class="form-control" name="short_description" rows="3">{{ old('short_description', $d->short_description ?? '') }}</textarea>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Long Description</label>
                                <div id="long-description-editor" class="border rounded">{!! old('long_description', $d->long_description ?? '') !!}</div>
                                <input type="hidden" name="long_description" id="long_description" value="{{ old('long_description', $d->long_description ?? '') }}">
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
                                <label class="form-label">Initiative Status</label>
                                <select class="form-select" id="initiative_status" name="initiative_status">
                                    <option value="1" @selected(old('initiative_status', (string) ($d->initiative_status ?? '1')) === '1')>Current Initiative</option>
                                    <option value="2" @selected(old('initiative_status', (string) ($d->initiative_status ?? '1')) === '2')>Past Initiative</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">SEO Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Title</label>
                                <input type="text" class="form-control" name="seo_title" value="{{ old('seo_title', $d->seo_title ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Description</label>
                                <textarea class="form-control" name="seo_description" id="seo_description" rows="4" maxlength="255">{{ old('seo_description', $d->seo_description ?? '') }}</textarea>
                                <small class="text-muted"><span id="seo_description_count">{{ $seoDescriptionLen }}</span>/255 characters</small>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Keywords</label>
                                <textarea class="form-control" name="seo_keywords" id="seo_keywords" rows="4" maxlength="255">{{ old('seo_keywords', $d->seo_keywords ?? '') }}</textarea>
                                <small class="text-muted d-block"><span id="seo_keywords_count">{{ $seoKeywordsLen }}</span>/255 characters</small>
                                <small class="text-muted">Separate keywords with commas</small>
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
<script src="{{ asset('admin_theme/assets/vendor/libs/quill/quill.js') }}"></script>
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);
        const form = document.getElementById('ajax-form');

        const quill = new Quill('#long-description-editor', {
            theme: 'snow',
            placeholder: 'Type or paste your content here...'
        });

        function updateCharCount(inputId, countId) {
            $('#' + countId).text(($('#' + inputId).val() || '').length);
        }

        $('#seo_description, #seo_keywords').on('input', function() {
            updateCharCount(this.id, this.id + '_count');
        });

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
                $('#image-preview').html(
                    $('<img>').attr('src', tempBaseUrl + '/' + item.fileName).css({ maxHeight: '120px' }).addClass('rounded border')
                );
            });
        });

        $('#gallery_files').on('change', function() {
            const files = Array.from(this.files || []);
            files.forEach(function(file) {
                uploadFile(file, function(item) {
                    const html = `
                        <div class="gallery-item position-relative border rounded p-1" data-filename="${item.fileName}">
                            <img src="${tempBaseUrl}/${item.fileName}" alt="Gallery" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                            <input type="hidden" name="images[]" value="${item.fileName}">
                        </div>`;
                    $('#gallery-preview').append(html);
                });
            });
            this.value = '';
        });

        $(document).on('click', '.remove-gallery-item', function() {
            $(this).closest('.gallery-item').remove();
        });

        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            $('#long_description').val(quill.root.innerHTML);

            const submitBtn = form.querySelector('.submit-button');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Please wait...';

            const formPayload = $(form).serialize();
            $.post($(this).attr('action'), formPayload, function(res) {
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
