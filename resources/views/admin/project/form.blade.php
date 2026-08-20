@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $projectBaseUrl = asset('storage/uploads/projects');
    $selectedCategoryId = (int) old('project_category_id', $d->project_category_id ?? 0);
    $beforeImages = old('before_project_images', $d->before_project_images ?? []);
    if (!is_array($beforeImages)) {
        $beforeImages = [];
    }
    $beforeImagesPath = $d->before_project_images_path ?? [];
    if (!is_array($beforeImagesPath)) {
        $beforeImagesPath = [];
    }
    $afterImages = old('after_project_images', $d->after_project_images ?? []);
    if (!is_array($afterImages)) {
        $afterImages = [];
    }
    $afterImagesPath = $d->after_project_images_path ?? [];
    if (!is_array($afterImagesPath)) {
        $afterImagesPath = [];
    }
    $thumbnailImages = old('thumbnail_images', $d->thumbnail_images ?? []);
    if (!is_array($thumbnailImages)) {
        $thumbnailImages = [];
    }
    $thumbnailImagesPath = $d->thumbnail_images_path ?? [];
    if (!is_array($thumbnailImagesPath)) {
        $thumbnailImagesPath = [];
    }
    $primaryPreview = $d->thambnail_image_path ?? (!empty($d->thambnail_image) ? $projectBaseUrl . '/' . $d->thambnail_image : '');
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Project</h4>
        <a href="{{ url('admin/projects/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/projects/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        @if (!empty($d->initiative_id))
            <input type="hidden" name="initiative_id" value="{{ $d->initiative_id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $d->title ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Sub Title</label>
                                <textarea class="form-control" name="sub_title" rows="3">{{ old('sub_title', $d->sub_title ?? '') }}</textarea>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Description</label>
                                <div id="description-editor" class="border rounded">{!! old('description', $d->description ?? '') !!}</div>
                                <input type="hidden" name="description" id="description" value="{{ old('description', $d->description ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Project Category</label>
                                <select class="form-select select2 select2-category" name="project_category_id" data-placeholder="Select category">
                                    <option value="">Select category</option>
                                    @foreach ($projectCategories ?? [] as $category)
                                        @php
                                            $catId = (int) (is_array($category) ? ($category['id'] ?? 0) : ($category->id ?? 0));
                                            $catName = is_array($category) ? ($category['name'] ?? '') : ($category->name ?? '');
                                        @endphp
                                        @if ($catId)
                                            <option value="{{ $catId }}" @selected($catId === $selectedCategoryId)>{{ $catName }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Budget</label>
                                <input type="number" step="0.01" min="0" class="form-control" name="budget"
                                    value="{{ old('budget', $d->budget ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" value="{{ old('location', $d->location ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date" value="{{ old('start_date', $d->start_date ?? '') }}">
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
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Project Images</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4 ajax-field">
                            <label class="form-label">Thumbnail Images</label>
                            <input type="file" class="form-control" id="thumbnail_images_files" accept="image/*" multiple>
                            <div id="thumbnail-images-preview" class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($thumbnailImages as $index => $image)
                                    @php
                                        $imageUrl = $thumbnailImagesPath[$index] ?? ($projectBaseUrl . '/' . $image);
                                    @endphp
                                    <div class="gallery-item position-relative border rounded p-1" data-filename="{{ $image }}">
                                        <img src="{{ $imageUrl }}" alt="Thumbnail" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                                        <input type="hidden" name="thumbnail_images[]" value="{{ $image }}">
                                    </div>
                                @endforeach
                            </div>
                            <span class="ajax-error"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Primary Image</label>
                            <input type="file" class="form-control" id="primary_image_file" accept="image/*">
                            <input type="hidden" name="thambnail_image" id="thambnail_image" value="{{ old('thambnail_image', $d->thambnail_image ?? '') }}">
                            <div id="primary-image-preview" class="mt-2">
                                @include('admin.partials.media-preview-item', [
                                    'previewUrl' => $primaryPreview ?? '',
                                    'hiddenTarget' => '#thambnail_image',
                                    'previewTarget' => '#primary-image-preview',
                                    'type' => 'image',
                                ])
                            </div>
                            <span class="ajax-error"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Before Images</label>
                            <input type="file" class="form-control" id="before_images_files" accept="image/*" multiple>
                            <div id="before-images-preview" class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($beforeImages as $index => $image)
                                    @php
                                        $imageUrl = $beforeImagesPath[$index] ?? ($projectBaseUrl . '/' . $image);
                                    @endphp
                                    <div class="gallery-item position-relative border rounded p-1" data-filename="{{ $image }}">
                                        <img src="{{ $imageUrl }}" alt="Before" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                                        <input type="hidden" name="before_project_images[]" value="{{ $image }}">
                                    </div>
                                @endforeach
                            </div>
                            <span class="ajax-error"></span>
                        </div>

                        <div class="ajax-field">
                            <label class="form-label">After Images</label>
                            <input type="file" class="form-control" id="after_images_files" accept="image/*" multiple>
                            <div id="after-images-preview" class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($afterImages as $index => $image)
                                    @php
                                        $imageUrl = $afterImagesPath[$index] ?? ($projectBaseUrl . '/' . $image);
                                    @endphp
                                    <div class="gallery-item position-relative border rounded p-1" data-filename="{{ $image }}">
                                        <img src="{{ $imageUrl }}" alt="After" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                                        <input type="hidden" name="after_project_images[]" value="{{ $image }}">
                                    </div>
                                @endforeach
                            </div>
                            <span class="ajax-error"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($isEdit && !empty($d->impact))
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Impact</h5>
                </div>
                <div class="card-body">
                    <a href="{{ url('admin/impact/add?donation_id=' . $d->id . '&donation_type_id=3') }}"
                        class="btn btn-outline-primary">
                        <i class="icon-base ti tabler-edit me-1"></i> Update Impact Details
                    </a>
                </div>
            </div>
        @endif

        <button type="submit" class="btn btn-primary submit-button">Save</button>
    </form>
</div>
@endsection

@section('scripts')
@include('admin.partials.media-remove-script')
<script src="{{ asset('admin_theme/assets/vendor/libs/quill/quill.js') }}"></script>
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);
        const form = document.getElementById('ajax-form');

        const quill = new Quill('#description-editor', {
            theme: 'snow',
            placeholder: 'Type or paste your content here...'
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

        function appendGalleryItem(containerSelector, inputName, item) {
            const html = `
                <div class="gallery-item position-relative border rounded p-1" data-filename="${item.fileName}">
                    <img src="${tempBaseUrl}/${item.fileName}" alt="Gallery" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                    <input type="hidden" name="${inputName}[]" value="${item.fileName}">
                </div>`;
            $(containerSelector).append(html);
        }

        $('#thumbnail_images_files').on('change', function() {
            const files = Array.from(this.files || []);
            files.forEach(function(file) {
                uploadFile(file, function(item) {
                    appendGalleryItem('#thumbnail-images-preview', 'thumbnail_images', item);
                });
            });
            this.value = '';
        });

        $('#primary_image_file').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            uploadFile(file, function(item) {
                $('#thambnail_image').val(item.fileName);
                renderMediaImagePreview('#primary-image-preview', '#thambnail_image', tempBaseUrl + '/' + item.fileName, 'Primary image');
            });
            this.value = '';
        });

        $('#before_images_files').on('change', function() {
            const files = Array.from(this.files || []);
            files.forEach(function(file) {
                uploadFile(file, function(item) {
                    appendGalleryItem('#before-images-preview', 'before_project_images', item);
                });
            });
            this.value = '';
        });

        $('#after_images_files').on('change', function() {
            const files = Array.from(this.files || []);
            files.forEach(function(file) {
                uploadFile(file, function(item) {
                    appendGalleryItem('#after-images-preview', 'after_project_images', item);
                });
            });
            this.value = '';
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
            $('#description').val(quill.root.innerHTML);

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
