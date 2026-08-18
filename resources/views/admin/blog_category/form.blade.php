@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $categoryBaseUrl = asset('storage/uploads/blog/categories');
    $imagePreview = $d->image_path ?? (!empty($d->image) ? $categoryBaseUrl . '/' . $d->image : '');
    $seoDescriptionLen = strlen(old('seo_description', $d->seo_description ?? ''));
    $seoKeywordsLen = strlen(old('seo_keywords', $d->seo_keywords ?? ''));
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Blog Category</h4>
        <a href="{{ url('admin/blog-category/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/blog-category/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Blog Category</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $d->name ?? '') }}">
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

                            <div class="col-12 ajax-field">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" id="image_file" accept="image/*">
                                <input type="hidden" name="image" id="image" value="{{ old('image', $d->image ?? '') }}">
                                <div id="image-preview" class="mt-2">
                                    @if (!empty($imagePreview))
                                        <img src="{{ $imagePreview }}" alt="Category image" style="max-height:120px;" class="rounded border">
                                    @endif
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3">{{ old('description', $d->description ?? '') }}</textarea>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary submit-button mt-4">Save</button>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">SEO Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Title</label>
                                <input type="text" class="form-control" name="seo_title" value="{{ old('seo_title', $d->seo_title ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Description</label>
                                <textarea class="form-control seo-counter-field" name="seo_description" rows="4" maxlength="255"
                                    data-counter="seo-description-count">{{ old('seo_description', $d->seo_description ?? '') }}</textarea>
                                <small class="text-muted"><span id="seo-description-count">{{ $seoDescriptionLen }}</span>/255 characters</small>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Keywords</label>
                                <textarea class="form-control seo-counter-field" name="seo_keywords" rows="4" maxlength="255"
                                    data-counter="seo-keywords-count">{{ old('seo_keywords', $d->seo_keywords ?? '') }}</textarea>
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
@include('admin.partials.ajax-form-script')
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);

        function updateCounter($field, counterId) {
            $('#' + counterId).text(($field.val() || '').length);
        }

        $('.seo-counter-field').on('input', function() {
            updateCounter($(this), $(this).data('counter'));
        });

        $('#image_file').on('change', function() {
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
                        $('#image').val(fileName);
                        $('#image-preview').html(
                            $('<img>').attr('src', tempBaseUrl + '/' + fileName).css({ maxHeight: '120px' }).addClass('rounded border')
                        );
                    }
                }
            });
        });
    })();
</script>
@endsection
