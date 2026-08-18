@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $programBaseUrl = asset('storage/uploads/program');
    $imagePreview = $d->image_path ?? (!empty($d->image) ? $programBaseUrl . '/' . $d->image : '');
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Program</h4>
        <a href="{{ url('admin/program/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Program</h5>
                </div>
                <div class="card-body">
                    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/program/save') }}">
                        @csrf
                        @if ($isEdit)
                            <input type="hidden" name="id" value="{{ $d->id }}">
                        @endif
                        <div class="col-12 ajax-msg"></div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name', $d->name ?? '') }}">
                            <span class="ajax-error"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Playlist ID</label>
                            <input type="text" class="form-control" name="playlist_id" value="{{ old('playlist_id', $d->playlist_id ?? '') }}">
                            <span class="ajax-error"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Description</label>
                            <div id="description-editor" class="border rounded">{!! old('description', $d->description ?? '') !!}</div>
                            <input type="hidden" name="description" id="description" value="{{ old('description', $d->description ?? '') }}">
                            <span class="ajax-error"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" id="image_file" accept="image/*">
                            <input type="hidden" name="image" id="image" value="{{ old('image', $d->image ?? '') }}">
                            <small class="text-muted d-block mt-1">Image must be 600 x 400 pixels</small>
                            <div id="image-preview" class="mt-2">
                                @if (!empty($imagePreview))
                                    <img src="{{ $imagePreview }}" alt="Program image" style="max-height:120px;" class="rounded border">
                                @endif
                            </div>
                            <span class="ajax-error"></span>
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
