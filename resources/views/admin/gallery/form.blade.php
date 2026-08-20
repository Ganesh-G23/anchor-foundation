@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $galleryBaseUrl = asset('storage/uploads/galleries');
    $galleryImages = old('images', $d->images ?? []);
    if (!is_array($galleryImages)) {
        $galleryImages = [];
    }
    $primaryIndex = 0;
    foreach ($galleryImages as $idx => $image) {
        $image = (array) $image;
        if ((string) ($image['is_primary'] ?? '0') === '1') {
            $primaryIndex = $idx;
            break;
        }
    }
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Gallery</h4>
        <a href="{{ url('admin/gallery/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Gallery</h5>
                </div>
                <div class="card-body">
                    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/gallery/save') }}">
                        @csrf
                        @if ($isEdit)
                            <input type="hidden" name="id" value="{{ $d->id }}">
                        @endif
                        <div class="col-12 ajax-msg"></div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="{{ old('title', $d->title ?? '') }}">
                            <span class="ajax-error"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Short Description</label>
                            <textarea class="form-control" name="short_description" rows="3">{{ old('short_description', $d->short_description ?? '') }}</textarea>
                            <span class="ajax-error"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Upload Images</label>
                            <input type="file" class="form-control" id="gallery_files" accept="image/*" multiple>
                            <small class="text-muted d-block mt-1">Minimum 1000 x 1000 pixels</small>
                            <div id="gallery-images-preview" class="d-flex flex-column gap-3 mt-3">
                                @foreach ($galleryImages as $index => $image)
                                    @php
                                        $image = (array) $image;
                                        $imageUrl = $image['thumbnail_path'] ?? $image['image_path'] ?? '';
                                        if (empty($imageUrl) && !empty($image['image'])) {
                                            $imageUrl = $galleryBaseUrl . '/thumbnail/' . $image['image'];
                                        }
                                    @endphp
                                    <div class="gallery-item border rounded p-3" data-index="{{ $index }}">
                                        <div class="d-flex flex-wrap gap-3 align-items-start">
                                            <img src="{{ $imageUrl }}" alt="Gallery image" style="width:80px;height:80px;object-fit:cover;" class="rounded border">
                                            <div class="flex-grow-1">
                                                @if (!empty($image['id']))
                                                    <input type="hidden" name="images[{{ $index }}][id]" value="{{ $image['id'] }}">
                                                @endif
                                                <input type="hidden" class="image-filename" name="images[{{ $index }}][image]" value="{{ $image['image'] ?? '' }}">
                                                <input type="hidden" class="image-primary" name="images[{{ $index }}][is_primary]" value="{{ (string) ($image['is_primary'] ?? '0') }}">
                                                <label class="form-label mb-1">Alt Text</label>
                                                <input type="text" class="form-control form-control-sm mb-2" name="images[{{ $index }}][short_description]"
                                                    value="{{ $image['short_description'] ?? '' }}" placeholder="Alt text">
                                                <div class="form-check">
                                                    <input class="form-check-input primary-radio" type="radio" name="primary_image"
                                                        value="{{ $index }}" id="primary_{{ $index }}"
                                                        @checked($primaryIndex === $index)>
                                                    <label class="form-check-label" for="primary_{{ $index }}">Primary image</label>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-danger remove-gallery-item">Remove</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <span class="ajax-error" data-field="images"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="1" @selected(old('status', (string) ($d->status ?? '1')) === '1')>Active</option>
                                <option value="0" @selected(old('status', (string) ($d->status ?? '1')) === '0')>Inactive</option>
                            </select>
                            <span class="ajax-error"></span>
                        </div>

                        <button type="submit" class="btn btn-primary submit-button">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);
        const form = document.getElementById('ajax-form');
        let imageIndex = {{ count($galleryImages) }};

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

        function syncPrimaryFields() {
            $('.gallery-item').each(function() {
                const index = $(this).data('index');
                const isPrimary = $('input.primary-radio:checked').val() == index ? '1' : '0';
                $(this).find('.image-primary').val(isPrimary);
            });
        }

        function appendGalleryItem(item, isFirst) {
            const index = imageIndex++;
            const html = `
                <div class="gallery-item border rounded p-3" data-index="${index}">
                    <div class="d-flex flex-wrap gap-3 align-items-start">
                        <img src="${tempBaseUrl}/${item.fileName}" alt="Gallery image" style="width:80px;height:80px;object-fit:cover;" class="rounded border">
                        <div class="flex-grow-1">
                            <input type="hidden" class="image-filename" name="images[${index}][image]" value="${item.fileName}">
                            <input type="hidden" class="image-primary" name="images[${index}][is_primary]" value="${isFirst ? '1' : '0'}">
                            <label class="form-label mb-1">Alt Text</label>
                            <input type="text" class="form-control form-control-sm mb-2" name="images[${index}][short_description]" placeholder="Alt text">
                            <div class="form-check">
                                <input class="form-check-input primary-radio" type="radio" name="primary_image" value="${index}" id="primary_${index}" ${isFirst ? 'checked' : ''}>
                                <label class="form-check-label" for="primary_${index}">Primary image</label>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger remove-gallery-item">Remove</button>
                    </div>
                </div>`;
            $('#gallery-images-preview').append(html);
            $('[data-field="images"].ajax-error').html('');
            syncPrimaryFields();
        }

        $('#gallery_files').on('change', function() {
            const files = Array.from(this.files || []);
            const hasExisting = $('.gallery-item').length > 0;
            files.forEach(function(file, idx) {
                uploadFile(file, function(item) {
                    appendGalleryItem(item, !hasExisting && idx === 0 && $('.gallery-item').length === 0);
                });
            });
            this.value = '';
        });

        $(document).on('click', '.remove-gallery-item', function() {
            $(this).closest('.gallery-item').remove();
            if ($('.primary-radio:checked').length === 0) {
                $('.primary-radio').first().prop('checked', true);
            }
            syncPrimaryFields();
        });

        $(document).on('change', '.primary-radio', syncPrimaryFields);

        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            syncPrimaryFields();

            if ($('.gallery-item').length === 0) {
                $('[data-field="images"].ajax-error').html('Please upload at least one image.');
                return;
            }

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

        syncPrimaryFields();
    })();
</script>
@endsection
