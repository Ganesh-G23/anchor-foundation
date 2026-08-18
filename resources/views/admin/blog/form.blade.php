@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $blogBaseUrl = asset('storage/uploads/blog');
    $imagePreview = $d->image_path ?? (!empty($d->image) ? $blogBaseUrl . '/' . $d->image : '');
    $thumbnailPreview = $d->thumbnail_image_path ?? (!empty($d->thumbnail_image) ? $blogBaseUrl . '/' . $d->thumbnail_image : '');
    $selectedCategories = array_map('intval', old('category_ids', $d->category_ids ?? []));
    $selectedTags = array_map('intval', old('tag_ids', $d->tag_ids ?? []));
    $publishDate = old('publish_date', $d->publish_date ?? '');
    if ($publishDate && strlen($publishDate) > 10) {
        $publishDate = substr($publishDate, 0, 10);
    }
    $seoDescriptionLen = strlen(old('seo_description', $d->seo_description ?? ''));
    $seoKeywordsLen = strlen(old('seo_keywords', $d->seo_keywords ?? ''));
@endphp

<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/editor.css') }}">
<link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/quill/typography.css') }}">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Blogs</h4>
        <a href="{{ url('admin/blog/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/blog/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Blog</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $d->title ?? '') }}">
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
                                <label class="form-label">Publish Date</label>
                                <input type="date" class="form-control" name="publish_date" value="{{ $publishDate }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Thumbnail Image</label>
                                <input type="file" class="form-control" id="thumbnail_file" accept="image/*">
                                <input type="hidden" name="thumbnail_image" id="thumbnail_image" value="{{ old('thumbnail_image', $d->thumbnail_image ?? '') }}">
                                <small class="text-muted d-block mt-1">Image must be 1120 x 842 pixels and under 1 MB in size</small>
                                <div id="thumbnail-preview" class="mt-2">
                                    @if (!empty($thumbnailPreview))
                                        <img src="{{ $thumbnailPreview }}" alt="Thumbnail" style="max-height:120px;" class="rounded border">
                                    @endif
                                </div>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" id="image_file" accept="image/*">
                                <input type="hidden" name="image" id="image" value="{{ old('image', $d->image ?? '') }}">
                                <small class="text-muted d-block mt-1">Image must be 1120 x 842 pixels and under 1 MB in size</small>
                                <div id="image-preview" class="mt-2">
                                    @if (!empty($imagePreview))
                                        <img src="{{ $imagePreview }}" alt="Blog image" style="max-height:120px;" class="rounded border">
                                    @endif
                                </div>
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
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Categories & Tags</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Categories</label>
                                <select class="form-select select2 select2-categories" name="category_ids[]" multiple data-placeholder="Select categories">
                                    @foreach ($categories ?? [] as $category)
                                        @php
                                            $catId = (int) (is_array($category) ? ($category['id'] ?? 0) : ($category->id ?? 0));
                                            $catName = is_array($category) ? ($category['name'] ?? '') : ($category->name ?? '');
                                        @endphp
                                        @if ($catId)
                                            <option value="{{ $catId }}" @selected(in_array($catId, $selectedCategories, true))>{{ $catName }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Tags</label>
                                    <button type="button" class="btn btn-primary btn-sm" id="btn-add-tag-from-blog">
                                        <i class="icon-base ti tabler-plus me-1"></i> Add Tag
                                    </button>
                                </div>
                                <select class="form-select select2 select2-tags" name="tag_ids[]" multiple data-placeholder="Select tags" id="blog_tags_select">
                                    @foreach ($tags ?? [] as $tag)
                                        @php
                                            $tagId = (int) (is_array($tag) ? ($tag['id'] ?? 0) : ($tag->id ?? 0));
                                            $tagName = is_array($tag) ? ($tag['name'] ?? '') : ($tag->name ?? '');
                                        @endphp
                                        @if ($tagId)
                                            <option value="{{ $tagId }}" @selected(in_array($tagId, $selectedTags, true))>{{ $tagName }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12">
                                <hr>
                                <h6 class="mb-3">SEO Settings</h6>
                            </div>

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

            <div class="col-12">
                <button type="submit" class="btn btn-primary submit-button">Save</button>
            </div>
        </div>
    </form>
</div>

@include('admin.blog_tag._modal_form')
@endsection

@section('scripts')
<script src="{{ asset('admin_theme/assets/vendor/libs/quill/quill.js') }}"></script>
@include('admin.partials.ajax-form-script')
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);
        const tagListUrl = @json(url('admin/common/blog-taglist'));
        const form = document.getElementById('ajax-form');

        const quill = new Quill('#description-editor', {
            theme: 'snow',
            placeholder: 'Type or paste your content here...'
        });

        quill.on('text-change', function() {
            $('#description').val(quill.root.innerHTML);
        });

        function updateCounter($field, counterId) {
            $('#' + counterId).text(($field.val() || '').length);
        }

        $('.seo-counter-field').on('input', function() {
            updateCounter($(this), $(this).data('counter'));
        });

        function initSelect2($el) {
            if (!$el.length || !$.fn.select2) {
                return;
            }
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
            $el.select2({
                width: '100%',
                placeholder: $el.data('placeholder') || 'Select',
                allowClear: true
            });
        }

        initSelect2($('.select2-categories'));
        initSelect2($('.select2-tags'));

        function uploadImage(inputEl, hiddenEl, previewEl) {
            const file = inputEl.files[0];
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
                        $(hiddenEl).val(fileName);
                        $(previewEl).html(
                            $('<img>').attr('src', tempBaseUrl + '/' + fileName).css({ maxHeight: '120px' }).addClass('rounded border')
                        );
                    }
                }
            });
        }

        $('#image_file').on('change', function() {
            uploadImage(this, '#image', '#image-preview');
        });

        $('#thumbnail_file').on('change', function() {
            uploadImage(this, '#thumbnail_image', '#thumbnail-preview');
        });

        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            $('#description').val(quill.root.innerHTML);
            clearAjaxErrors(form);
            const saveBtn = $(form).find('.submit-button');
            saveBtn.prop('disabled', true).text('Please wait...');

            $.post($(form).attr('action'), $(form).serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text('Save');
                processAjaxResponse(res, 1000, form);
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text('Save');
            });
        });

        const tagModalEl = document.getElementById('blog-tag-modal');
        const tagModal = tagModalEl ? new bootstrap.Modal(tagModalEl) : null;
        const tagForm = $('#blog-tag-form');
        const tagSaveUrl = @json(url('admin/blog-tag/save'));

        function refreshTagOptions() {
            $.get(tagListUrl, function(res) {
                const list = (res && res.data && res.data.list) ? res.data.list : [];
                const $select = $('#blog_tags_select');
                const selected = $select.val() || [];
                $select.empty();
                list.forEach(function(item) {
                    $select.append(new Option(item.name, item.id, false, selected.includes(String(item.id))));
                });
                initSelect2($select);
                $select.val(selected).trigger('change');
            }, 'json');
        }

        $('#btn-add-tag-from-blog').on('click', function() {
            if (!tagModal) {
                return;
            }
            tagForm[0].reset();
            $('#tag_id').val('');
            clearAjaxErrors(tagForm);
            $('#blog-tag-modal-title').text('Add Blog Tag');
            tagModal.show();
        });

        tagForm.on('submit', function(e) {
            e.preventDefault();
            clearAjaxErrors(tagForm);
            const saveBtn = $('#tag-save-btn');
            saveBtn.prop('disabled', true).text('Please wait...');

            $.post(tagSaveUrl, tagForm.serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text('Save');
                if (res.status == 1 || res.success) {
                    tagModal.hide();
                    refreshTagOptions();
                } else {
                    processAjaxResponse(res, 0, tagForm[0]);
                }
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text('Save');
            });
        });
    })();
</script>
@endsection
