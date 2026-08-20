@extends('admin.layouts.app')

@section('content')
@php
    $rows = $rows ?? [];
    $videoExtensions = ['mp4', 'mov', 'avi', 'wmv', 'flv', 'mkv', 'webm', 'ogg'];
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="mb-1">Banners</h4>
            @if (count($rows))
                <small class="text-muted">Drag rows to set homepage banner order. The first banner appears first on the site.</small>
            @endif
        </div>
        <a href="{{ url('admin/cms/banner/add') }}" class="btn btn-primary btn-sm">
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
                            <th>Banner Type</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="banner-sortable">
                        @forelse ($rows as $index => $row)
                            @php
                                $row = (array) $row;
                                $file = $row['file'] ?? '';
                                $extension = $file ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : '';
                                $isVideo = in_array($extension, $videoExtensions, true);
                                $bannerType = $row['banner_type'] ?? [];
                                if (is_object($bannerType)) {
                                    $bannerType = (array) $bannerType;
                                }
                            @endphp
                            <tr data-id="{{ $row['id'] ?? '' }}">
                                <td class="text-center banner-drag-handle" style="cursor:grab;">
                                    <i class="icon-base ti tabler-grip-vertical text-muted"></i>
                                </td>
                                <td class="banner-row-number">{{ $index + 1 }}</td>
                                <td>{{ $bannerType['name'] ?? '—' }}</td>
                                <td>
                                    @if (!empty($row['file_path']))
                                        @if ($isVideo)
                                            <a href="{{ $row['file_path'] }}" target="_blank" class="btn btn-sm btn-dark">
                                                <i class="icon-base ti tabler-player-play"></i>
                                            </a>
                                        @else
                                            <img src="{{ $row['file_path'] }}" alt="{{ $row['alt_text'] ?? 'Banner' }}"
                                                style="width:50px;height:50px;object-fit:cover;" class="rounded border">
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>@include('admin.partials.status-badge', ['status' => $row['status'] ?? ''])</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if (!empty($row['id']))
                                            <a href="{{ url('admin/cms/banner/edit?id=' . $row['id']) }}" class="btn btn-sm btn-icon btn-label-primary" title="Edit">
                                                <i class="icon-base ti tabler-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-icon btn-label-danger btn-delete"
                                                data-url="{{ url('admin/cms/banner/delete/' . $row['id']) }}" title="Delete">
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
        const sequenceUrl = @json(url('admin/cms/banner/sequence'));
        const tbody = document.getElementById('banner-sortable');

        function updateRowNumbers() {
            $('#banner-sortable tr[data-id]').each(function(index) {
                $(this).find('.banner-row-number').text(index + 1);
            });
        }

        function saveBannerOrder() {
            const order = [];
            $('#banner-sortable tr[data-id]').each(function() {
                const id = parseInt($(this).data('id'), 10);
                if (id > 0) {
                    order.push(id);
                }
            });

            $.post(sequenceUrl, { order: order }, function(res) {
                if (res.status == 1) {
                    $('.ajax-msg').html('<div class="alert alert-success py-2 mb-0" role="alert">' + (res.msg || 'Banner order updated.') + '</div>');
                    setTimeout(function() {
                        $('.ajax-msg').fadeOut(250, function() {
                            $(this).html('').show();
                        });
                    }, 1500);
                    return;
                }

                processAjaxResponse(res, 1500, null, 'no');
            }, 'json').fail(function() {
                $('.ajax-msg').html('<div class="alert alert-danger py-2 mb-0" role="alert"><span>Failed to update banner order.</span></div>');
            });
        }

        Sortable.create(tbody, {
            handle: '.banner-drag-handle',
            animation: 150,
            onEnd: function() {
                updateRowNumbers();
                saveBannerOrder();
            }
        });
    })();
</script>
@endif
@endsection
