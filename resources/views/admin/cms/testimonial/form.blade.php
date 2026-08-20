@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $imagePreview = $d->image_path ?? '';
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Testimonial</h4>
        <a href="{{ url('admin/cms/testimonial/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cms/testimonial/save') }}">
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
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $d->name ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="city" value="{{ old('city', $d->city ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" id="image_file" accept="image/*">
                                <input type="hidden" name="image" id="image" value="{{ old('image', $d->image ?? '') }}">
                                <div id="image-preview" class="mt-2">
                                    @include('admin.partials.media-preview-item', [
                                        'previewUrl' => $imagePreview ?? '',
                                        'hiddenTarget' => '#image',
                                        'previewTarget' => '#image-preview',
                                        'type' => 'image',
                                        'imgStyle' => 'max-height:80px;',
                                    ])
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Description</label>
                                <div id="description-editor" class="border rounded">{!! old('description', $d->description ?? '') !!}</div>
                                <input type="hidden" name="description" id="description" value="{{ old('description', $d->description ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Rating</label>
                                <select class="form-select" name="rating">
                                    <option value="">Select rating</option>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" @selected(old('rating', (string) ($d->rating ?? '')) === (string) $i)>{{ $i }}</option>
                                    @endfor
                                </select>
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
<script src="{{ asset('admin_theme/assets/vendor/libs/quill/quill.js') }}"></script>
@include('admin.partials.ajax-form-script')
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);
        const quill = new Quill('#description-editor', { theme: 'snow', placeholder: 'Type or paste your content here...' });

        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            $('#description').val(quill.root.innerHTML);
            const saveBtn = $(this).find('.submit-button');
            saveBtn.prop('disabled', true).text('Saving...');
            $.post($(this).attr('action'), $(this).serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text('Save');
                processAjaxResponse(res, 1000, $('#ajax-form'));
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text('Save');
            });
        });

        $('#image_file').on('change', function() {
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
                        $('#image').val(fileName);
                        renderMediaImagePreview('#image-preview', '#image', tempBaseUrl + '/' + fileName, 'Testimonial', 'max-height:80px;');
                    }
                }
            });
        });
    })();
</script>
@endsection
