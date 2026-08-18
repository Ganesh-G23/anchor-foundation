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
        <h4 class="mb-0">Blog Tag</h4>
        <button type="button" class="btn btn-primary btn-sm" id="btn-add-tag">
            <i class="icon-base ti tabler-plus me-1"></i> Add
        </button>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ url('admin/blog-tag/list') }}" class="row g-3 align-items-end">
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
                    <a href="{{ url('admin/blog-tag/list') }}" class="btn btn-label-secondary">Reset</a>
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
                                                        data-url="{{ url('admin/blog-tag/delete/' . $row['id']) }}">Delete</button>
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

@include('admin.blog_tag._modal_form')
@endsection

@section('scripts')
@include('admin.partials.delete-script')
<script>
    (function() {
        const tagModalEl = document.getElementById('blog-tag-modal');
        const tagModal = new bootstrap.Modal(tagModalEl);
        const tagForm = $('#blog-tag-form');
        const saveUrl = @json(url('admin/blog-tag/save'));
        const getUrlBase = @json(url('admin/blog-tag/get'));

        function resetTagForm() {
            tagForm[0].reset();
            $('#tag_id').val('');
            clearAjaxErrors(tagForm);
            updateTagSeoCounters();
        }

        function updateTagSeoCounters() {
            $('.tag-seo-counter').each(function() {
                const counterId = $(this).data('counter');
                $('#' + counterId).text(($(this).val() || '').length);
            });
        }

        function fillTagForm(data) {
            $('#tag_id').val(data.id || '');
            $('#tag_name').val(data.name || '');
            $('#tag_description').val(data.description || '');
            $('#tag_seo_title').val(data.seo_title || '');
            $('#tag_seo_description').val(data.seo_description || '');
            $('#tag_seo_keywords').val(data.seo_keywords || '');
            $('#tag_status').val((data.status ?? '1').toString());
            updateTagSeoCounters();
        }

        function openTagModal(tagId) {
            resetTagForm();
            $('#blog-tag-modal-title').text(tagId ? 'Edit Blog Tag' : 'Add Blog Tag');
            $('#tag-modal-loading').addClass('d-none');
            $('#tag-modal-fields').removeClass('d-none');

            if (tagId) {
                $('#tag-modal-loading').removeClass('d-none');
                $('#tag-modal-fields').addClass('d-none');
                $.get(getUrlBase + '/' + tagId, function(res) {
                    $('#tag-modal-loading').addClass('d-none');
                    $('#tag-modal-fields').removeClass('d-none');
                    if (res.success && res.data) {
                        fillTagForm(res.data);
                    } else if (res.error) {
                        tagForm.find('.ajax-msg').html('<div class="alert alert-danger">' + res.error + '</div>');
                    }
                }, 'json');
            }

            tagModal.show();
        }

        $('#btn-add-tag').on('click', function() {
            openTagModal(null);
        });

        $(document).on('click', '.btn-edit-tag', function() {
            openTagModal($(this).data('id'));
        });

        $('.tag-seo-counter').on('input', function() {
            $('#' + $(this).data('counter')).text(($(this).val() || '').length);
        });

        tagForm.on('submit', function(e) {
            e.preventDefault();
            clearAjaxErrors(tagForm);
            const saveBtn = $('#tag-save-btn');
            saveBtn.prop('disabled', true).text('Please wait...');

            $.post(saveUrl, tagForm.serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text('Save');
                if (res.status == 1 || res.success) {
                    tagModal.hide();
                    window.location.reload();
                } else {
                    processAjaxResponse(res, 0, tagForm[0]);
                }
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text('Save');
            });
        });

        tagModalEl.addEventListener('hidden.bs.modal', resetTagForm);
    })();
</script>
@endsection
