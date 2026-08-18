@extends('admin.layouts.app')
@section('content')
@php
    $d = $details;
    $selectedType = old('donation_type_id', $d->donation_type_id ?? '');
    $selectedDonationId = old('donation_id', $d->donation_id ?? '');
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Donation</h4>
        <a href="{{ url('admin/donation/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Add Donation</h5>
        </div>
        <div class="card-body">
            <form id="ajax-form" method="POST" action="{{ url('admin/donation/save') }}" data-submit-label="Submit">
                @csrf
                <div class="col-12 ajax-msg"></div>
                <div class="row g-4">
                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Donation Type</label>
                        <select class="form-select" name="donation_type_id" id="donation_type_id">
                            <option value="">Select Type</option>
                        </select>
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field donation-target-field d-none" data-type="1">
                        <label class="form-label">Select Cause</label>
                        <select class="form-select select2 donation-target-select" id="donation_id_cause" data-placeholder="Select Cause" disabled>
                            <option value="">Select Cause</option>
                        </select>
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field donation-target-field d-none" data-type="2">
                        <label class="form-label">Select Initiative</label>
                        <select class="form-select select2 donation-target-select" id="donation_id_initiative" data-placeholder="Select Initiative" disabled>
                            <option value="">Select Initiative</option>
                        </select>
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field donation-target-field d-none" data-type="5">
                        <label class="form-label">Select Donation Campaign</label>
                        <select class="form-select select2 donation-target-select" id="donation_id_campaign" data-placeholder="Select Donation Campaign" disabled>
                            <option value="">Select Donation Campaign</option>
                        </select>
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6">
                        <div class="anonymous-toggle-box border rounded p-3 bg-label-secondary mt-md-4">
                            <input type="hidden" name="is_anonymous" id="is_anonymous" value="{{ old('is_anonymous', $d->is_anonymous ?? 0) ? 1 : 0 }}">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_anonymous_switch"
                                    @checked(old('is_anonymous', $d->is_anonymous ?? 0))>
                                <label class="form-check-label" for="is_anonymous_switch">Anonymous Donation</label>
                            </div>
                        </div>
                        <span class="ajax-error d-block" data-field="is_anonymous"></span>
                    </div>

                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Donor Name</label>
                        <input type="text" class="form-control" name="donor_name"
                            value="{{ old('donor_name', $d->donor_name ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Donor Email</label>
                        <input type="email" class="form-control" name="donor_email"
                            value="{{ old('donor_email', $d->donor_email ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Donor Contact</label>
                        <input type="tel" class="form-control" name="donor_contact"
                            value="{{ old('donor_contact', $d->donor_contact ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-md-6 ajax-field">
                        <label class="form-label">Donation Amount</label>
                        <input type="number" step="0.01" min="0" class="form-control" name="donation_amount"
                            value="{{ old('donation_amount', $d->donation_amount ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-12 ajax-field">
                        <label class="form-label">Donor Comment</label>
                        <textarea class="form-control" name="donor_comment" rows="4">{{ old('donor_comment', $d->donor_comment ?? '') }}</textarea>
                        <span class="ajax-error"></span>
                    </div>

                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <a href="{{ url('admin/donation/list') }}" class="btn btn-label-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary submit-button">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function() {
        const formOptionsUrls = @json($formOptionsUrls);
        const initialType = @json((string) $selectedType);
        const initialDonationId = @json((string) $selectedDonationId);

        const typeSelect = document.getElementById('donation_type_id');
        const anonymousSwitch = document.getElementById('is_anonymous_switch');
        const anonymousInput = document.getElementById('is_anonymous');
        const targetFields = document.querySelectorAll('.donation-target-field');
        const targetSelects = document.querySelectorAll('.donation-target-select');

        const listCache = { causes: null, initiatives: null, campaigns: null };

        function optionLabel(item) {
            return item.name || item.title || '—';
        }

        function populateSelect(select, items, placeholder, selectedId) {
            const $select = $(select);
            destroySelect2($select);

            select.innerHTML = '';
            const empty = document.createElement('option');
            empty.value = '';
            empty.textContent = placeholder;
            select.appendChild(empty);

            items.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = optionLabel(item);
                if (String(selectedId) === String(item.id)) {
                    opt.selected = true;
                }
                select.appendChild(opt);
            });

            if (!select.disabled && select.closest('.donation-target-field') && !select.closest('.donation-target-field').classList.contains('d-none')) {
                initSelect2($select);
            }
        }

        function initSelect2($el) {
            if (!$el.length || $el.hasClass('select2-hidden-accessible')) {
                return;
            }
            $el.select2({
                placeholder: $el.data('placeholder') || 'Select',
                allowClear: true,
                width: '100%',
            });
        }

        function destroySelect2($el) {
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
        }

        async function fetchList(url) {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json();
            if (!data.success) {
                throw new Error(data.error || 'Failed to load options');
            }
            return data.data?.list || [];
        }

        async function loadDonationTypes() {
            const list = await fetchList(formOptionsUrls.donationTypes);
            typeSelect.innerHTML = '<option value="">Select Type</option>';
            list.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.name || '—';
                if (String(initialType) === String(item.id)) {
                    opt.selected = true;
                }
                typeSelect.appendChild(opt);
            });
        }

        async function loadTargetList(type, selectedId) {
            if (type === '1') {
                if (!listCache.causes) {
                    listCache.causes = await fetchList(formOptionsUrls.causes);
                }
                populateSelect(document.getElementById('donation_id_cause'), listCache.causes, 'Select Cause', selectedId);
            } else if (type === '2') {
                if (!listCache.initiatives) {
                    listCache.initiatives = await fetchList(formOptionsUrls.initiatives);
                }
                populateSelect(document.getElementById('donation_id_initiative'), listCache.initiatives, 'Select Initiative', selectedId);
            } else if (type === '5') {
                if (!listCache.campaigns) {
                    listCache.campaigns = await fetchList(formOptionsUrls.campaigns);
                }
                populateSelect(document.getElementById('donation_id_campaign'), listCache.campaigns, 'Select Donation Campaign', selectedId);
            }
        }

        function toggleDonationTarget(selectedId) {
            const type = typeSelect.value;

            targetFields.forEach(field => {
                const isMatch = field.dataset.type === type;
                field.classList.toggle('d-none', !isMatch);

                const select = field.querySelector('.donation-target-select');
                if (!select) {
                    return;
                }

                const $select = $(select);
                if (isMatch) {
                    select.disabled = false;
                    select.setAttribute('name', 'donation_id');
                    initSelect2($select);
                } else {
                    select.disabled = true;
                    select.removeAttribute('name');
                    select.value = '';
                    destroySelect2($select);
                }
            });

            if (['1', '2', '5'].includes(type)) {
                loadTargetList(type, selectedId || initialDonationId).catch(err => {
                    console.error(err);
                });
            }
        }

        anonymousSwitch.addEventListener('change', function() {
            anonymousInput.value = this.checked ? '1' : '0';
        });

        typeSelect.addEventListener('change', function() {
            targetSelects.forEach(select => {
                select.value = '';
            });
            toggleDonationTarget('');
        });

        loadDonationTypes()
            .then(() => toggleDonationTarget(initialDonationId))
            .catch(err => console.error(err));

        const form = document.getElementById('ajax-form');
        const submitLabel = form.dataset.submitLabel || 'Save';

        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            const _this = $(this);
            const saveBtn = _this.find('.submit-button');
            saveBtn.prop('disabled', true).text('Submitting...');

            $.post(_this.attr('action'), _this.serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text(submitLabel);
                processAjaxResponse(res, 1000, _this);
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text(submitLabel);
            });
        });
    })();
</script>
@endsection
