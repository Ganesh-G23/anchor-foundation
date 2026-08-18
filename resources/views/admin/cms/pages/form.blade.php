@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $pageBaseUrl = asset('storage/uploads/page');
    $videoBaseUrl = asset('storage/uploads/video');
    $imagePreview = $d->image_path ?? (!empty($d->image) ? $pageBaseUrl . '/' . $d->image : '');
    $videoPreview = $d->video_path ?? (!empty($d->video) ? $videoBaseUrl . '/' . $d->video : '');
    $seoDescriptionLen = strlen(old('seo_description', $d->seo_description ?? ''));
    $seoKeywordsLen = strlen(old('seo_keywords', $d->seo_keywords ?? ''));
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $d->title ?? 'Edit Page' }}</h4>
        <a href="{{ url('admin/cms/pages/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cms/pages/save') }}">
        @csrf
        @if (!empty($d->id))
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $d->title ?? '') }}">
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
                                        <img src="{{ $imagePreview }}" alt="Page image" style="max-height:120px;" class="rounded border">
                                    @endif
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Video</label>
                                <input type="file" class="form-control" id="video_file" accept="video/*">
                                <input type="hidden" name="video" id="video" value="{{ old('video', $d->video ?? '') }}">
                                <div id="video-preview" class="mt-2">
                                    @if (!empty($videoPreview))
                                        <a href="{{ $videoPreview }}" target="_blank" class="btn btn-sm btn-label-primary">View current video</a>
                                    @endif
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">YouTube Video URL</label>
                                <input type="text" class="form-control" name="youtube_video_url" value="{{ old('youtube_video_url', $d->youtube_video_url ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary submit-button mt-4">Save</button>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><h5 class="mb-0">SEO Settings</h5></div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Title</label>
                                <input type="text" class="form-control" name="seo_title" value="{{ old('seo_title', $d->seo_title ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Description</label>
                                <textarea class="form-control seo-counter-field" name="seo_description" rows="4" maxlength="255" data-counter="seo-description-count">{{ old('seo_description', $d->seo_description ?? '') }}</textarea>
                                <small class="text-muted"><span id="seo-description-count">{{ $seoDescriptionLen }}</span>/255 characters</small>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Keywords</label>
                                <textarea class="form-control seo-counter-field" name="seo_keywords" rows="4" maxlength="255" data-counter="seo-keywords-count">{{ old('seo_keywords', $d->seo_keywords ?? '') }}</textarea>
                                <small class="text-muted">Separate keywords with commas</small><br>
                                <small class="text-muted"><span id="seo-keywords-count">{{ $seoKeywordsLen }}</span>/255 characters</small>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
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
        const form = document.getElementById('ajax-form');

        const quill = new Quill('#description-editor', {
            theme: 'snow',
            placeholder: 'Type or paste your content here...'
        });

        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            $('#description').val(quill.root.innerHTML);
            const saveBtn = $(this).find('.submit-button');
            saveBtn.prop('disabled', true).text('Saving...');
            $.post($(this).attr('action'), $(this).serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text('Save');
                processAjaxResponse(res, 1000, $(form));
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text('Save');
            });
        });

        $('.seo-counter-field').on('input', function() {
            $('#' + $(this).data('counter')).text(($(this).val() || '').length);
        });

        function uploadFile(input, hiddenSelector, previewSelector, isVideo) {
            const file = input.files[0];
            if (!file) return;
            const formData = new FormData();
            formData.append('files[]', file);
            formData.append('_token', csrfToken);
            $.ajax({
                url: uploadUrl, type: 'POST', data: formData, processData: false, contentType: false, dataType: 'json',
                success: function(res) {
                    if (res.status == 1 && res.data && res.data.length) {
                        const fileName = res.data[0].fileName;
                        $(hiddenSelector).val(fileName);
                        if (isVideo) {
                            $(previewSelector).html($('<a>').attr('href', tempBaseUrl + '/' + fileName).attr('target', '_blank').addClass('btn btn-sm btn-label-primary').text('View uploaded video'));
                        } else {
                            $(previewSelector).html($('<img>').attr('src', tempBaseUrl + '/' + fileName).css({ maxHeight: '120px' }).addClass('rounded border'));
                        }
                    }
                }
            });
        }

        $('#image_file').on('change', function() {
            uploadFile(this, '#image', '#image-preview', false);
        });
        $('#video_file').on('change', function() {
            uploadFile(this, '#video', '#video-preview', true);
        });
    })();
</script>
@endsection
