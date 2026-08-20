@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $imageBaseUrl = asset('storage/uploads/cause_applications');
    $videoBaseUrl = asset('storage/uploads/cause_applications/videos');
    $beforeImages = old('before_images', $d->before_images ?? []);
    if (!is_array($beforeImages)) {
        $beforeImages = [];
    }
    $beforeImagesPath = $d->before_images_path ?? [];
    if (!is_array($beforeImagesPath)) {
        $beforeImagesPath = [];
    }
    $afterImages = old('after_images', $d->after_images ?? []);
    if (!is_array($afterImages)) {
        $afterImages = [];
    }
    $afterImagesPath = $d->after_images_path ?? [];
    if (!is_array($afterImagesPath)) {
        $afterImagesPath = [];
    }
    $primaryPreview = $d->primary_image_path ?? (!empty($d->primary_image) ? $imageBaseUrl . '/' . $d->primary_image : '');
    $thankyouPreview = $d->thankyou_video_path ?? (!empty($d->thankyou_video) ? $videoBaseUrl . '/' . $d->thankyou_video : '');
    $feedbackPreview = $d->feedback_video_path ?? (!empty($d->feedback_video) ? $videoBaseUrl . '/' . $d->feedback_video : '');
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Impact</h4>
        <a href="{{ url('admin/impact/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/impact/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        @if ($d->donation_type_id !== '' && $d->donation_type_id !== null)
            <input type="hidden" name="donation_type_id" value="{{ $d->donation_type_id }}">
        @endif
        @if ($d->donation_id !== '' && $d->donation_id !== null)
            <input type="hidden" name="donation_id" value="{{ $d->donation_id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $d->title ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Short Description</label>
                                <textarea class="form-control" name="short_description" rows="3">{{ old('short_description', $d->short_description ?? '') }}</textarea>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Description</label>
                                <div id="description-editor" class="border rounded">{!! old('description', $d->description ?? '') !!}</div>
                                <input type="hidden" name="description" id="description" value="{{ old('description', $d->description ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Publish Date</label>
                                <input type="date" class="form-control" name="publish_date" value="{{ old('publish_date', $d->publish_date ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Amount</label>
                                <input type="number" step="0.01" min="0" class="form-control" name="amount" value="{{ old('amount', $d->amount ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" value="{{ old('location', $d->location ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-4 ajax-field">
                                <label class="form-label">Primary Image</label>
                                <input type="file" class="form-control" id="primary_image_file" accept="image/*">
                                <input type="hidden" name="primary_image" id="primary_image" value="{{ old('primary_image', $d->primary_image ?? '') }}">
                                <small class="text-muted d-block mt-1">Image must be 1200 x 902 pixels and under 1 MB</small>
                                <div id="primary-image-preview" class="mt-2">
                                    @include('admin.partials.media-preview-item', [
                                        'previewUrl' => $primaryPreview ?? '',
                                        'hiddenTarget' => '#primary_image',
                                        'previewTarget' => '#primary-image-preview',
                                        'type' => 'image',
                                        'imgStyle' => 'max-height:100px;',
                                    ])
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-4 ajax-field">
                                <label class="form-label">Before Images</label>
                                <input type="file" class="form-control" id="before_images_files" accept="image/*" multiple>
                                <small class="text-muted d-block mt-1">Image must be 1200 x 902 pixels and under 1 MB</small>
                                <div id="before-images-preview" class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($beforeImages as $index => $image)
                                        @php
                                            $imageUrl = $beforeImagesPath[$index] ?? ($imageBaseUrl . '/' . $image);
                                        @endphp
                                        <div class="gallery-item position-relative border rounded p-1" data-filename="{{ $image }}">
                                            <img src="{{ $imageUrl }}" alt="Before" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                                            <input type="hidden" name="before_images[]" value="{{ $image }}">
                                        </div>
                                    @endforeach
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-4 ajax-field">
                                <label class="form-label">After Images</label>
                                <input type="file" class="form-control" id="after_images_files" accept="image/*" multiple>
                                <small class="text-muted d-block mt-1">Image must be 1200 x 902 pixels and under 1 MB</small>
                                <div id="after-images-preview" class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($afterImages as $index => $image)
                                        @php
                                            $imageUrl = $afterImagesPath[$index] ?? ($imageBaseUrl . '/' . $image);
                                        @endphp
                                        <div class="gallery-item position-relative border rounded p-1" data-filename="{{ $image }}">
                                            <img src="{{ $imageUrl }}" alt="After" style="height:80px;width:80px;object-fit:cover;" class="rounded">
                                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-gallery-item" style="line-height:1;padding:2px 6px;">×</button>
                                            <input type="hidden" name="after_images[]" value="{{ $image }}">
                                        </div>
                                    @endforeach
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Media</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4 ajax-field">
                            <label class="form-label">Thank You Video</label>
                            <input type="file" class="form-control" id="thankyou_video_file" accept="video/*">
                            <input type="hidden" name="thankyou_video" id="thankyou_video" value="{{ old('thankyou_video', $d->thankyou_video ?? '') }}">
                            <div id="thankyou-video-preview" class="mt-2">
                                @include('admin.partials.media-preview-item', [
                                    'previewUrl' => $thankyouPreview ?? '',
                                    'hiddenTarget' => '#thankyou_video',
                                    'previewTarget' => '#thankyou-video-preview',
                                    'type' => 'link',
                                    'label' => 'Preview video',
                                ])
                            </div>
                            <span class="ajax-error"></span>
                        </div>

                        <div class="ajax-field">
                            <label class="form-label">Feedback Video</label>
                            <input type="file" class="form-control" id="feedback_video_file" accept="video/*">
                            <input type="hidden" name="feedback_video" id="feedback_video" value="{{ old('feedback_video', $d->feedback_video ?? '') }}">
                            <div id="feedback-video-preview" class="mt-2">
                                @include('admin.partials.media-preview-item', [
                                    'previewUrl' => $feedbackPreview ?? '',
                                    'hiddenTarget' => '#feedback_video',
                                    'previewTarget' => '#feedback-video-preview',
                                    'type' => 'link',
                                    'label' => 'Preview video',
                                ])
                            </div>
                            <span class="ajax-error"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary submit-button">Save</button>
            <a href="{{ url('admin/impact/list') }}" class="btn btn-label-secondary">Cancel</a>
        </div>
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

        $('#primary_image_file').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            uploadFile(file, function(item) {
                $('#primary_image').val(item.fileName);
                renderMediaImagePreview('#primary-image-preview', '#primary_image', tempBaseUrl + '/' + item.fileName, 'Primary image', 'max-height:100px;');
            });
        });

        $('#before_images_files').on('change', function() {
            Array.from(this.files || []).forEach(function(file) {
                uploadFile(file, function(item) {
                    appendGalleryItem('#before-images-preview', 'before_images', item);
                });
            });
            this.value = '';
        });

        $('#after_images_files').on('change', function() {
            Array.from(this.files || []).forEach(function(file) {
                uploadFile(file, function(item) {
                    appendGalleryItem('#after-images-preview', 'after_images', item);
                });
            });
            this.value = '';
        });

        $('#thankyou_video_file').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            uploadFile(file, function(item) {
                $('#thankyou_video').val(item.fileName);
                renderMediaLinkPreview('#thankyou-video-preview', '#thankyou_video', tempBaseUrl + '/' + item.fileName, 'Preview uploaded video');
            });
        });

        $('#feedback_video_file').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            uploadFile(file, function(item) {
                $('#feedback_video').val(item.fileName);
                renderMediaLinkPreview('#feedback-video-preview', '#feedback_video', tempBaseUrl + '/' + item.fileName, 'Preview uploaded video');
            });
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
