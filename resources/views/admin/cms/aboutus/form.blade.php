@extends('admin.layouts.app')

@section('content')
@php $d = $details ?? (object) []; @endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">About Us</h4>
        <a href="{{ url('admin/dashboard') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cms/aboutus/save') }}">
        @csrf
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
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
                                <label class="form-label">Title 1</label>
                                <input type="text" class="form-control" name="title1" value="{{ old('title1', $d->title1 ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Description 1</label>
                                <div id="description1-editor" class="border rounded">{!! old('description1', $d->description1 ?? '') !!}</div>
                                <input type="hidden" name="description1" id="description1" value="{{ old('description1', $d->description1 ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Title 2</label>
                                <input type="text" class="form-control" name="title2" value="{{ old('title2', $d->title2 ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Description 2</label>
                                <div id="description2-editor" class="border rounded">{!! old('description2', $d->description2 ?? '') !!}</div>
                                <input type="hidden" name="description2" id="description2" value="{{ old('description2', $d->description2 ?? '') }}">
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
                <button type="submit" class="btn btn-primary submit-button mt-4">Save</button>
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
        const quillDescription = new Quill('#description-editor', { theme: 'snow', placeholder: 'Type or paste your content here...' });
        const quillDescription1 = new Quill('#description1-editor', { theme: 'snow', placeholder: 'Type or paste your content here...' });
        const quillDescription2 = new Quill('#description2-editor', { theme: 'snow', placeholder: 'Type or paste your content here...' });

        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            $('#description').val(quillDescription.root.innerHTML);
            $('#description1').val(quillDescription1.root.innerHTML);
            $('#description2').val(quillDescription2.root.innerHTML);
            const saveBtn = $(this).find('.submit-button');
            saveBtn.prop('disabled', true).text('Saving...');
            $.post($(this).attr('action'), $(this).serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text('Save');
                processAjaxResponse(res, 1000, $('#ajax-form'));
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text('Save');
            });
        });
    })();
</script>
@endsection
