@php
    $fields = $fields ?? [];
    $backUrl = $backUrl ?? url('admin/dashboard');
    $formAction = $formAction ?? '#';
    $details = $details ?? (object) [];
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">{{ $title }}</h5>
            <a href="{{ $backUrl }}" class="btn btn-label-secondary btn-sm">Back to list</a>
        </div>
        <div class="card-body">
            <form id="ajax-form" method="POST" action="{{ $formAction }}">
                @csrf
                @if (!empty($details->id))
                    <input type="hidden" name="id" value="{{ $details->id }}">
                @endif
                <div class="col-12 ajax-msg"></div>
                <div class="row">
                    @foreach ($fields as $field)
                        <div class="mb-3 col-md-{{ $field['col'] ?? 6 }} ajax-field">
                            <label class="form-label" for="{{ $field['name'] }}">{{ $field['label'] }} @if($field['required'] ?? false)<span class="text-danger">*</span>@endif</label>
                            @if (($field['type'] ?? 'text') === 'textarea')
                                <textarea class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="{{ $field['rows'] ?? 4 }}">{{ old($field['name'], data_get($details, $field['name'])) }}</textarea>
                            @elseif (($field['type'] ?? 'text') === 'select')
                                <select class="form-select" id="{{ $field['name'] }}" name="{{ $field['name'] }}">
                                    @foreach ($field['options'] ?? [] as $optValue => $optLabel)
                                        <option value="{{ $optValue }}" @selected(old($field['name'], data_get($details, $field['name'])) == $optValue)>{{ $optLabel }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="{{ $field['type'] ?? 'text' }}" class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name'], data_get($details, $field['name'])) }}">
                            @endif
                            <span class="ajax-error"></span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2">
                    <button type="submit" class="btn btn-primary me-2 submit-button">Save</button>
                    <a href="{{ $backUrl }}" class="btn btn-label-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
