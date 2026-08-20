@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $causeBaseUrl = asset('storage/uploads/cause_applications');
    $videoBaseUrl = asset('storage/uploads/cause_applications/videos');
    $selectedCategories = old('category_ids', $d->category_ids ?? []);
    if (!is_array($selectedCategories)) {
        $selectedCategories = [];
    }
    $selectedCategories = collect($selectedCategories)
        ->filter(fn ($id) => $id !== null && $id !== '')
        ->map(fn ($id) => (int) $id)
        ->all();
    $photos = old('photos', $d->photos ?? []);
    if (!is_array($photos)) {
        $photos = [];
    }
    $photosPath = $d->photos_path ?? [];
    if (!is_array($photosPath)) {
        $photosPath = [];
    }
    $primaryPreview = $d->primary_image_path ?? (!empty($d->primary_image) ? $causeBaseUrl . '/' . $d->primary_image : '');
    $videoPreview = $d->video_path ?? (!empty($d->video) ? $videoBaseUrl . '/' . $d->video : '');
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Cause Application</h4>
        <a href="{{ url('admin/cause-application/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cause-application/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Basic Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $d->name ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Target Amount (₹)</label>
                        <input type="number" step="0.01" min="0" class="form-control" name="amount"
                            value="{{ old('amount', $d->amount ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Short Description</label>
                        <textarea class="form-control" name="short_description" rows="5">{{ old('short_description', $d->short_description ?? '') }}</textarea>
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field">
                        <label class="form-label d-block">Show on Home</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="show_on_home" name="show_on_home" value="1"
                                @checked((string) old('show_on_home', $d->show_on_home ?? 0) === '1')>
                            <label class="form-check-label" for="show_on_home" id="show_on_home_label">
                                {{ (string) old('show_on_home', $d->show_on_home ?? 0) === '1' ? 'Yes' : 'No' }}
                            </label>
                        </div>
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-12 ajax-field">
                        <label class="form-label">Description</label>
                        <div id="description-editor" class="border rounded">{!! old('description', $d->description ?? '') !!}</div>
                        <input type="hidden" name="description" id="description" value="{{ old('description', $d->description ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Images</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Primary Image</label>
                        <input type="file" class="form-control" id="primary_image_file" accept="image/*">
                        <input type="hidden" name="primary_image" id="primary_image" value="{{ old('primary_image', $d->primary_image ?? '') }}">
                        <small class="text-muted d-block mt-1">Image must be 1200 x 901 pixels</small>
                        <div id="primary-image-preview" class="mt-2">
                            @include('admin.partials.media-preview-item', [
                                'previewUrl' => $primaryPreview ?? '',
                                'hiddenTarget' => '#primary_image',
                                'previewTarget' => '#primary-image-preview',
                                'type' => 'image',
                            ])
                        </div>
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Images</label>
                        <input type="file" class="form-control" id="gallery_files" accept="image/*" multiple>
                        <small class="text-muted d-block mt-1">Image must be 1200 x 901 pixels</small>
                        <div id="gallery-preview" class="d-flex flex-wrap gap-2 mt-2">
                            @foreach ($photos as $index => $photo)
                                @php
                                    $photoUrl = $photosPath[$index] ?? ($causeBaseUrl . '/' . $photo);
                                @endphp
                                <div class="gallery-item position-relative border rounded p-1" data-filename="{{ $photo }}">
                                    <img src="{{ $photoUrl }}" alt="Gallery" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                                    <input type="hidden" name="photos[]" value="{{ $photo }}">
                                </div>
                            @endforeach
                        </div>
                        <span class="ajax-error" data-field="photos"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Video</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Video</label>
                        <input type="file" class="form-control" id="video_file" accept="video/*">
                        <input type="hidden" name="video" id="video" value="{{ old('video', $d->video ?? '') }}">
                        <div id="video-preview" class="mt-2">
                            @include('admin.partials.media-preview-item', [
                                'previewUrl' => $videoPreview ?? '',
                                'hiddenTarget' => '#video',
                                'previewTarget' => '#video-preview',
                                'type' => 'link',
                                'label' => 'View current video',
                            ])
                        </div>
                        <span class="ajax-error"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Settings</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Categories</label>
                        <select class="form-select select2 select2-categories" name="category_ids[]" multiple data-placeholder="Select categories">
                            @forelse ($causeCategories ?? [] as $category)
                                @php
                                    $catId = (int) (is_array($category) ? ($category['id'] ?? 0) : ($category->id ?? 0));
                                    $catName = is_array($category) ? ($category['name'] ?? '') : ($category->name ?? '');
                                @endphp
                                @if ($catId)
                                    <option value="{{ $catId }}" @selected(in_array($catId, $selectedCategories, true))>{{ $catName }}</option>
                                @endif
                            @empty
                                <option value="" disabled>No cause categories found</option>
                            @endforelse
                        </select>
                        <span class="ajax-error" data-field="category_ids"></span>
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

        @if ($isEdit && (string) ($d->is_completed ?? '0') === '1')
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Impact</h5>
                </div>
                <div class="card-body">
                    <a href="{{ url('admin/impact/add?donation_id=' . $d->id . '&donation_type_id=1') }}"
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
        const causeBaseUrl = @json($causeBaseUrl);
        const videoBaseUrl = @json($videoBaseUrl);
        const form = document.getElementById('ajax-form');

        const quill = new Quill('#description-editor', {
            theme: 'snow',
            placeholder: 'Type or paste your content here...'
        });

        $('#show_on_home').on('change', function() {
            $('#show_on_home_label').text(this.checked ? 'Yes' : 'No');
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

        $('#primary_image_file').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            uploadFile(file, function(item) {
                $('#primary_image').val(item.fileName);
                renderMediaImagePreview('#primary-image-preview', '#primary_image', tempBaseUrl + '/' + item.fileName, 'Primary image');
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
                            <input type="hidden" name="photos[]" value="${item.fileName}">
                        </div>`;
                    $('#gallery-preview').append(html);
                });
            });
            this.value = '';
        });

        $('#video_file').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            uploadFile(file, function(item) {
                $('#video').val(item.fileName);
                renderMediaLinkPreview('#video-preview', '#video', tempBaseUrl + '/' + item.fileName, 'Preview uploaded video');
            });
        });

        $(function() {
            const $categorySelect = $('.select2-categories');
            if ($categorySelect.length && $.fn.select2) {
                if ($categorySelect.hasClass('select2-hidden-accessible')) {
                    $categorySelect.select2('destroy');
                }
                $categorySelect.select2({
                    placeholder: $categorySelect.data('placeholder') || 'Select categories',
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

            $.post($(this).attr('action'), $(this).serializeArray(), function(res) {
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
