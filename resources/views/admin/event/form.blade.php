@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
    $eventBaseUrl = asset('storage/uploads/events');
    $thumbnailPreview = $d->thumbnail_image_path ?? (!empty($d->thumbnail_image) ? $eventBaseUrl . '/' . $d->thumbnail_image : '');
    $selectedCategories = array_map('intval', old('category_ids', $d->category_ids ?? []));
    $selectedTags = array_map('intval', old('tag_ids', $d->tag_ids ?? []));
    $fromDate = old('from_date', $d->from_date ?? '');
    $toDate = old('to_date', $d->to_date ?? '');
    if ($fromDate && strlen($fromDate) > 10) {
        $fromDate = substr($fromDate, 0, 10);
    }
    if ($toDate && strlen($toDate) > 10) {
        $toDate = substr($toDate, 0, 10);
    }
    $seoDescriptionLen = strlen(old('seo_description', $d->seo_description ?? ''));
    $seoKeywordsLen = strlen(old('seo_keywords', $d->seo_keywords ?? ''));
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Events</h4>
        <a href="{{ url('admin/events/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/events/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Event Information</h5>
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
                                <label class="form-label">From Date</label>
                                <input type="date" class="form-control" name="from_date" value="{{ $fromDate }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-md-6 ajax-field">
                                <label class="form-label">To Date</label>
                                <input type="date" class="form-control" name="to_date" value="{{ $toDate }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" value="{{ old('location', $d->location ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Short Description</label>
                                <textarea class="form-control" name="short_desc" rows="3">{{ old('short_desc', $d->short_desc ?? '') }}</textarea>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3">{{ old('description', $d->description ?? '') }}</textarea>
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Thumbnail Image</label>
                                <input type="file" class="form-control" id="thumbnail_file" accept="image/*">
                                <input type="hidden" name="thumbnail_image" id="thumbnail_image" value="{{ old('thumbnail_image', $d->thumbnail_image ?? '') }}">
                                <small class="text-muted d-block mt-1">Image must be 1200 x 800 pixels and under 1 MB in size</small>
                                <div id="thumbnail-preview" class="mt-2">
                                    @include('admin.partials.media-preview-item', [
                                        'previewUrl' => $thumbnailPreview ?? '',
                                        'hiddenTarget' => '#thumbnail_image',
                                        'previewTarget' => '#thumbnail-preview',
                                        'type' => 'image',
                                    ])
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary submit-button mt-4">Save</button>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Categories & Tags</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Categories</label>
                                    <button type="button" class="btn btn-primary btn-sm" id="btn-add-category-from-event">
                                        <i class="icon-base ti tabler-plus me-1"></i> Add Category
                                    </button>
                                </div>
                                <select class="form-select select2 select2-categories" name="category_ids[]" multiple data-placeholder="Select categories" id="event_categories_select">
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
                                    <button type="button" class="btn btn-primary btn-sm" id="btn-add-tag-from-event">
                                        <i class="icon-base ti tabler-plus me-1"></i> Add Tag
                                    </button>
                                </div>
                                <select class="form-select select2 select2-tags" name="tag_ids[]" multiple data-placeholder="Select tags" id="event_tags_select">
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
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">SEO Information</h5>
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

@include('admin.event_category._modal_form')
@include('admin.event_tag._modal_form')
@endsection

@section('scripts')
@include('admin.partials.media-remove-script')
@include('admin.partials.ajax-form-script')
<script>
    (function() {
        const uploadUrl = @json($uploadUrl);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const tempBaseUrl = @json($tempBaseUrl);
        const categoryListUrl = @json(url('admin/common/event-category-list'));
        const tagListUrl = @json(url('admin/common/event-tag-list'));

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

        $('#thumbnail_file').on('change', function() {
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
                        $('#thumbnail_image').val(fileName);
                        renderMediaImagePreview('#thumbnail-preview', '#thumbnail_image', tempBaseUrl + '/' + fileName, 'Thumbnail');
                    }
                }
            });
        });

        function refreshSelectOptions(listUrl, $select) {
            $.get(listUrl, function(res) {
                const list = (res && res.data && res.data.list) ? res.data.list : [];
                const selected = $select.val() || [];
                $select.empty();
                list.forEach(function(item) {
                    $select.append(new Option(item.name, item.id, false, selected.includes(String(item.id))));
                });
                initSelect2($select);
                $select.val(selected).trigger('change');
            }, 'json');
        }

        function setupModal(modalId, formId, saveUrl, openBtnId, titleAdd, titleEdit, refreshSelect) {
            const modalEl = document.getElementById(modalId);
            if (!modalEl) {
                return;
            }
            const modal = new bootstrap.Modal(modalEl);
            const form = $(formId);

            $(openBtnId).on('click', function() {
                form[0].reset();
                form.find('[name="id"]').val('');
                clearAjaxErrors(form);
                $('#' + modalId + '-title').text(titleAdd);
                modal.show();
            });

            form.on('submit', function(e) {
                e.preventDefault();
                clearAjaxErrors(form);
                const saveBtn = form.find('button[type="submit"]');
                saveBtn.prop('disabled', true).text('Please wait...');

                $.post(saveUrl, form.serializeArray(), function(res) {
                    saveBtn.prop('disabled', false).text('Save');
                    if (res.status == 1 || res.success) {
                        modal.hide();
                        refreshSelect();
                    } else {
                        processAjaxResponse(res, 0, form[0]);
                    }
                }, 'json').fail(function() {
                    saveBtn.prop('disabled', false).text('Save');
                });
            });
        }

        setupModal(
            'event-category-modal',
            '#event-category-form',
            @json(url('admin/event-category/save')),
            '#btn-add-category-from-event',
            'Add Event Category',
            'Edit Event Category',
            function() { refreshSelectOptions(categoryListUrl, $('#event_categories_select')); }
        );

        setupModal(
            'event-tag-modal',
            '#event-tag-form',
            @json(url('admin/event-tag/save')),
            '#btn-add-tag-from-event',
            'Add Event Tag',
            'Edit Event Tag',
            function() { refreshSelectOptions(tagListUrl, $('#event_tags_select')); }
        );
    })();
</script>
@endsection
