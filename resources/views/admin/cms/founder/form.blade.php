@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $founderBaseUrl = asset('storage/uploads/founders');
    $imagePreview = $d->image_path ?? (!empty($d->image) ? $founderBaseUrl . '/' . $d->image : '');
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Founder Message</h4>
        <a href="{{ url('admin/dashboard') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cms/founder/save') }}">
        @csrf
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Details</h5></div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $d->name ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', $d->email ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" value="{{ old('phone', $d->phone ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Description</label>
                                <div id="description-editor" class="border rounded">{!! old('description', $d->description ?? '') !!}</div>
                                <input type="hidden" name="description" id="description" value="{{ old('description', $d->description ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" id="image_file" accept="image/*">
                                <input type="hidden" name="image" id="image" value="{{ old('image', $d->image ?? '') }}">
                                <div id="image-preview" class="mt-2">
                                    @if (!empty($imagePreview))
                                        <img src="{{ $imagePreview }}" alt="Founder" style="max-height:120px;" class="rounded border">
                                    @endif
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Designation</label>
                                <input type="text" class="form-control" name="designation" value="{{ old('designation', $d->designation ?? '') }}">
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
                <button type="submit" class="btn btn-primary submit-button">Save</button>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header"><h5 class="mb-0">Social Media</h5></div>
                    <div class="card-body">
                        @foreach (['facebook_url' => 'Facebook URL', 'linkedin_url' => 'LinkedIn URL', 'twitter_url' => 'Twitter URL', 'instagram_url' => 'Instagram URL'] as $field => $label)
                            <div class="mb-3 ajax-field">
                                <label class="form-label">{{ $label }}</label>
                                <input type="text" class="form-control" name="{{ $field }}" value="{{ old($field, $d->$field ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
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
                        $('#image-preview').html($('<img>').attr('src', tempBaseUrl + '/' + fileName).css({ maxHeight: '120px' }).addClass('rounded border'));
                    }
                }
            });
        });
    })();
</script>
@endsection
