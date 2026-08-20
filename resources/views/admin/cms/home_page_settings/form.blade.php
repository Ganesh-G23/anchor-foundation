@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $selectedInitiatives = collect($d->home_slider_initiatives ?? [])->pluck('id')->map(fn ($id) => (int) $id)->all();
    $initiatives = $initiatives ?? [];
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Home Page Settings</h4>
        <a href="{{ url('admin/dashboard') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cms/home-page-settings/save') }}">
        @csrf
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-8">
            <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Our Impact Visibility</h5></div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">
                            Control whether the <strong>Our Impact</strong> link appears in the footer Explore section.
                        </p>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="navbar_impact_enabled"
                                name="navbar_impact_enabled" value="1"
                                @checked((int) ($d->navbar_impact_enabled ?? 0) === 1)>
                            <label class="form-check-label" for="navbar_impact_enabled">Show Our Impact in footer Explore</label>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Causes Visibility</h5></div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">
                            Control whether the <strong>Causes</strong> link appears in the footer Explore section.
                        </p>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="navbar_cause_enabled"
                                name="navbar_cause_enabled" value="1"
                                @checked((int) ($d->navbar_cause_enabled ?? 0) === 1)>
                            <label class="form-check-label" for="navbar_cause_enabled">Show Causes in footer Explore</label>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Home Slider Initiatives</h5></div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">
                            Choose up to 2 initiatives from <strong>Admin → Initiatives</strong> (active initiatives only).
                            The first selected initiative image is used on the home page gallery card.
                        </p>
                        <div class="ajax-field">
                            <label class="form-label">Select Initiatives (max 2)</label>
                            <select class="form-select home-slider-initiatives-select" name="home_slider_initiatives_ids[]" multiple data-placeholder="Select initiatives">
                                @forelse ($initiatives as $initiative)
                                    @php
                                        $initId = (int) (is_array($initiative) ? ($initiative['id'] ?? 0) : ($initiative->id ?? 0));
                                        $initTitle = is_array($initiative) ? ($initiative['title'] ?? '') : ($initiative->title ?? '');
                                    @endphp
                                    @if ($initId)
                                        <option value="{{ $initId }}" @selected(in_array($initId, $selectedInitiatives, true))>{{ $initTitle }}</option>
                                    @endif
                                @empty
                                    <option value="" disabled>No active initiatives found — add them under Initiatives first</option>
                                @endforelse
                            </select>
                            @if (empty($initiatives))
                                <small class="text-muted d-block mt-2">
                                    <a href="{{ url('admin/initiatives/list') }}">Go to Initiatives</a> to create or activate initiatives.
                                </small>
                            @endif
                            <span class="ajax-error"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary submit-button">Save</button>
    </form>
</div>
@endsection

@section('scripts')
@include('admin.partials.ajax-form-script')
<script>
    $(function() {
        const $initiatives = $('.home-slider-initiatives-select');
        if (!$initiatives.length || !$.fn.select2) {
            return;
        }
        if ($initiatives.hasClass('select2-hidden-accessible')) {
            $initiatives.select2('destroy');
        }
        $initiatives.select2({
            width: '100%',
            placeholder: $initiatives.data('placeholder') || 'Select initiatives',
            maximumSelectionLength: 2,
            allowClear: true,
            closeOnSelect: false
        });
    });
</script>
@endsection
