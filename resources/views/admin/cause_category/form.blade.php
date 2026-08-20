@extends('admin.layouts.app')
@section('content')
@php
    $d = $details ?? (object) [];
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $iconPreview = $d->icon_path ?? (!empty($d->icon) ? asset('storage/uploads/cause_categories/' . $d->icon) : '');
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Cause Category</h4>
        <a href="{{ url('admin/master/cause-category/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/master/cause-category/save') }}">
        @csrf
        @if (!empty($d->id))
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Basic Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name"
                                    value="{{ old('name', $d->name ?? '') }}">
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
                                <label class="form-label">Show on Home</label>
                                <select class="form-select" name="show_on_home">
                                    <option value="1" @selected(old('show_on_home', (string) ($d->show_on_home ?? '0')) === '1')>Yes</option>
                                    <option value="0" @selected(old('show_on_home', (string) ($d->show_on_home ?? '0')) === '0')>No</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Icon</label>
                                <input type="file" class="form-control" id="icon_file" accept="image/*">
                                <input type="hidden" name="icon" id="icon" value="{{ old('icon', $d->icon ?? '') }}">
                                <div id="icon-preview" class="mt-2">
                                    @if (!empty($iconPreview))
                                        <img src="{{ $iconPreview }}" alt="Icon" style="max-height:80px;" class="rounded border">
                                    @endif
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Description (Max 100 characters)</label>
                                <div id="description-editor" class="border rounded">{!! old('description', $d->description ?? '') !!}</div>
                                <input type="hidden" name="description" id="description" value="{{ old('description', $d->description ?? '') }}">
                                <small class="text-muted"><span id="description-count">{{ strlen(strip_tags(old('description', $d->description ?? ''))) }}</span>/100 characters</small>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">SEO Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Title</label>
                                <input type="text" class="form-control" name="seo_title"
                                    value="{{ old('seo_title', $d->seo_title ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Description</label>
                                <textarea class="form-control seo-counter-field" name="seo_description" rows="4" maxlength="255"
                                    data-counter="seo-description-count">{{ old('seo_description', $d->seo_description ?? '') }}</textarea>
                                <small class="text-muted"><span id="seo-description-count">{{ strlen(old('seo_description', $d->seo_description ?? '')) }}</span>/255 characters</small>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Keywords</label>
                                <textarea class="form-control seo-counter-field" name="seo_keywords" rows="4" maxlength="255"
                                    data-counter="seo-keywords-count">{{ old('seo_keywords', $d->seo_keywords ?? '') }}</textarea>
                                <small class="text-muted">Separate keywords with commas</small><br>
                                <small class="text-muted"><span id="seo-keywords-count">{{ strlen(old('seo_keywords', $d->seo_keywords ?? '')) }}</span>/255 characters</small>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary submit-button">Save</button>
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
        const quill = new Quill('#description-editor', {
            theme: 'snow',
            placeholder: 'Type or paste your content here...'
        });

        function updateCounter($field, counterId) {
            $('#' + counterId).text(($field.val() || '').length);
        }

        function updateDescriptionCounter() {
            const plainText = (quill.getText() || '').replace(/\n$/, '');
            $('#description-count').text(plainText.length);
        }

        quill.on('text-change', updateDescriptionCounter);
        updateDescriptionCounter();

        $('.seo-counter-field').on('input', function() {
            updateCounter($(this), $(this).data('counter'));
        });

        $('#icon_file').on('change', function() {
            const file = this.files[0];
            if (!file) {
                return;
            }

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
                        const fileName = res.data[0].fileName;
                        $('#icon').val(fileName);
                        $('#icon-preview').html(
                            $('<img>').attr('src', tempBaseUrl + '/' + fileName).css({ maxHeight: '80px' }).addClass('rounded border')
                        );
                    }
                }
            });
        });

        const form = document.getElementById('ajax-form');
        const submitBtn = form.querySelector('.submit-button');
        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            $('#description').val(quill.root.innerHTML);
            submitBtn.disabled = true;
            submitBtn.textContent = 'Please wait...';

            $.post($(this).attr('action'), $(this).serializeArray(), function(res) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Save';
                processAjaxResponse(res, 1000, $(form));
            }, 'json').fail(function() {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Save';
            });
        });
    })();
</script>
@endsection
