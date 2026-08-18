<div class="modal fade" id="event-tag-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="event-tag-modal-title">Add Event Tag</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="event-tag-form">
                @csrf
                <input type="hidden" name="id" id="event_tag_id" value="">
                <div class="modal-body">
                    <div class="col-12 ajax-msg"></div>
                    <div id="event-tag-modal-loading" class="text-muted py-3 d-none">Loading...</div>
                    <div id="event-tag-modal-fields">
                        <div class="row g-4">
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="event_tag_name">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="event_tag_status">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12">
                                <hr>
                                <h6 class="mb-3">SEO Settings</h6>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Title</label>
                                <input type="text" class="form-control" name="seo_title" id="event_tag_seo_title">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Description</label>
                                <textarea class="form-control event-tag-seo-counter" name="seo_description" id="event_tag_seo_description" rows="4" maxlength="255" data-counter="event-tag-seo-description-count"></textarea>
                                <small class="text-muted"><span id="event-tag-seo-description-count">0</span>/255 characters</small>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">SEO Keywords</label>
                                <textarea class="form-control event-tag-seo-counter" name="seo_keywords" id="event_tag_seo_keywords" rows="4" maxlength="255" data-counter="event-tag-seo-keywords-count"></textarea>
                                <small class="text-muted">Separate keywords with commas</small><br>
                                <small class="text-muted"><span id="event-tag-seo-keywords-count">0</span>/255 characters</small>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="event-tag-save-btn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
