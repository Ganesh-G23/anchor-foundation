@extends('admin.layouts.app')

@section('content')
@php $rows = $rows ?? []; @endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="mb-1">Partners</h4>
            @if (count($rows))
                <small class="text-muted">Drag rows to set partner display order on the website.</small>
            @endif
        </div>
        <a href="{{ url('admin/cms/partner/add') }}" class="btn btn-primary btn-sm">
            <i class="icon-base ti tabler-plus me-1"></i> Add
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="col-12 ajax-msg"></div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="width:40px;"></th>
                            <th style="width:60px;">#</th>
                            <th>Logo</th>
                            <th>Website URL</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="partner-sortable">
                        @forelse ($rows as $index => $row)
                            @php $row = (array) $row; @endphp
                            <tr data-id="{{ $row['id'] ?? '' }}">
                                <td class="text-center partner-drag-handle" style="cursor:grab;">
                                    <i class="icon-base ti tabler-grip-vertical text-muted"></i>
                                </td>
                                <td class="partner-row-number">{{ $index + 1 }}</td>
                                <td>
                                    @if (!empty($row['logo_path']))
                                        <img src="{{ $row['logo_path'] }}" alt="{{ $row['alt_text'] ?? 'Partner' }}"
                                            style="width:50px;height:50px;object-fit:contain;" class="rounded border">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $row['website_url'] ?? '—' }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $row['status'] ?? ''])</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if (!empty($row['id']))
                                            <a href="{{ url('admin/cms/partner/edit/' . $row['id']) }}" class="btn btn-sm btn-icon btn-label-primary" title="Edit">
                                                <i class="icon-base ti tabler-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-icon btn-label-danger btn-delete"
                                                data-url="{{ url('admin/cms/partner/delete/' . $row['id']) }}" title="Delete">
                                                <i class="icon-base ti tabler-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No data found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@include('admin.partials.delete-script')
@if (count($rows))
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
    (function() {
        const sequenceUrl = @json(url('admin/cms/partner/sequence'));
        const tbody = document.getElementById('partner-sortable');

        function updateRowNumbers() {
            $('#partner-sortable tr[data-id]').each(function(index) {
                $(this).find('.partner-row-number').text(index + 1);
            });
        }

        function savePartnerOrder() {
            const order = [];
            $('#partner-sortable tr[data-id]').each(function() {
                const id = parseInt($(this).data('id'), 10);
                if (id > 0) {
                    order.push(id);
                }
            });

            $.post(sequenceUrl, { order: order }, function(res) {
                if (res.status == 1) {
                    $('.ajax-msg').html('<div class="alert alert-success py-2 mb-0" role="alert">' + (res.msg || 'Partner order updated.') + '</div>');
                    setTimeout(function() {
                        $('.ajax-msg').fadeOut(250, function() {
                            $(this).html('').show();
                        });
                    }, 1500);
                    return;
                }

                processAjaxResponse(res, 1500, null, 'no');
            }, 'json').fail(function() {
                $('.ajax-msg').html('<div class="alert alert-danger py-2 mb-0" role="alert"><span>Failed to update partner order.</span></div>');
            });
        }

        Sortable.create(tbody, {
            handle: '.partner-drag-handle',
            animation: 150,
            onEnd: function() {
                updateRowNumbers();
                savePartnerOrder();
            }
        });
    })();
</script>
@endif
@endsection
