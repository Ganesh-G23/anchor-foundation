@extends('admin.layouts.app')
@section('content')
@php
    $rows = $rows ?? [];
    $filters = $filters ?? [];
    $page = (int) ($pagination['page'] ?? 1);
    $perPage = (int) ($pagination['per_page'] ?? 25);
    $total = (int) ($pagination['total'] ?? count($rows));
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Event Tag</h4>
        <button type="button" class="btn btn-primary btn-sm" id="btn-add-tag">
            <i class="icon-base ti tabler-plus me-1"></i> Add
        </button>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ url('admin/event-tag/list') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search Name"
                        value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="1" @selected(($filters['status'] ?? '') === '1')>Active</option>
                        <option value="0" @selected(($filters['status'] ?? '') === '0')>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="{{ url('admin/event-tag/list') }}" class="btn btn-label-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="col-12 ajax-msg"></div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            @php $row = (array) $row; @endphp
                            <tr>
                                <td>{{ ($page - 1) * $perPage + $index + 1 }}</td>
                                <td>{{ $row['name'] ?? '—' }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $row['status'] ?? ''])</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon btn-label-secondary" data-bs-toggle="dropdown">
                                            <i class="icon-base ti tabler-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            @if (!empty($row['id']))
                                                <li>
                                                    <button type="button" class="dropdown-item btn-edit-tag" data-id="{{ $row['id'] }}">Edit</button>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item text-danger btn-delete"
                                                        data-url="{{ url('admin/event-tag/delete/' . $row['id']) }}">Delete</button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No data found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($total > 0)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                    <small class="text-muted">
                        Showing {{ ($page - 1) * $perPage + 1 }}–{{ min($page * $perPage, $total) }} of {{ $total }}
                    </small>
                    @include('admin.partials.pagination', ['pagination' => $pagination ?? []])
                </div>
            @endif
        </div>
    </div>
</div>

@include('admin.event_tag._modal_form')
@endsection

@section('scripts')
@include('admin.partials.delete-script')
<script>
    (function() {
        const modalEl = document.getElementById('event-tag-modal');
        const modal = new bootstrap.Modal(modalEl);
        const form = $('#event-tag-form');
        const saveUrl = @json(url('admin/event-tag/save'));
        const getUrlBase = @json(url('admin/event-tag/get'));

        function updateSeoCounters() {
            $('.event-tag-seo-counter').each(function() {
                $('#' + $(this).data('counter')).text(($(this).val() || '').length);
            });
        }

        function resetForm() {
            form[0].reset();
            $('#event_tag_id').val('');
            clearAjaxErrors(form);
            updateSeoCounters();
        }

        function fillForm(data) {
            $('#event_tag_id').val(data.id || '');
            $('#event_tag_name').val(data.name || '');
            $('#event_tag_seo_title').val(data.seo_title || '');
            $('#event_tag_seo_description').val(data.seo_description || '');
            $('#event_tag_seo_keywords').val(data.seo_keywords || '');
            $('#event_tag_status').val((data.status ?? '1').toString());
            updateSeoCounters();
        }

        function openModal(tagId) {
            resetForm();
            $('#event-tag-modal-title').text(tagId ? 'Edit Event Tag' : 'Add Event Tag');
            $('#event-tag-modal-loading').addClass('d-none');
            $('#event-tag-modal-fields').removeClass('d-none');

            if (tagId) {
                $('#event-tag-modal-loading').removeClass('d-none');
                $('#event-tag-modal-fields').addClass('d-none');
                $.get(getUrlBase + '/' + tagId, function(res) {
                    $('#event-tag-modal-loading').addClass('d-none');
                    $('#event-tag-modal-fields').removeClass('d-none');
                    if (res.success && res.data) {
                        fillForm(res.data);
                    } else if (res.error) {
                        form.find('.ajax-msg').html('<div class="alert alert-danger">' + res.error + '</div>');
                    }
                }, 'json');
            }

            modal.show();
        }

        $('#btn-add-tag').on('click', function() { openModal(null); });
        $(document).on('click', '.btn-edit-tag', function() { openModal($(this).data('id')); });

        $('.event-tag-seo-counter').on('input', function() {
            $('#' + $(this).data('counter')).text(($(this).val() || '').length);
        });

        form.on('submit', function(e) {
            e.preventDefault();
            clearAjaxErrors(form);
            const saveBtn = $('#event-tag-save-btn');
            saveBtn.prop('disabled', true).text('Please wait...');

            $.post(saveUrl, form.serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text('Save');
                if (res.status == 1 || res.success) {
                    modal.hide();
                    window.location.reload();
                } else {
                    processAjaxResponse(res, 0, form[0]);
                }
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text('Save');
            });
        });

        modalEl.addEventListener('hidden.bs.modal', resetForm);
    })();
</script>
@endsection
