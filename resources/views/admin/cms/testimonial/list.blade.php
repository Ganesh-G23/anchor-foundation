@extends('admin.layouts.app')

@section('content')
@php $rows = $rows ?? []; @endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="mb-1">Testimonials</h4>
            @if (count($rows))
                <small class="text-muted">Drag rows to set testimonial display order on the website.</small>
            @endif
        </div>
        <a href="{{ url('admin/cms/testimonial/add') }}" class="btn btn-primary btn-sm">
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
                            <th>Name</th>
                            <th>City</th>
                            <th>Image</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="testimonial-sortable">
                        @forelse ($rows as $index => $row)
                            @php $row = (array) $row; @endphp
                            <tr data-id="{{ $row['id'] ?? '' }}">
                                <td class="text-center testimonial-drag-handle" style="cursor:grab;">
                                    <i class="icon-base ti tabler-grip-vertical text-muted"></i>
                                </td>
                                <td class="testimonial-row-number">{{ $index + 1 }}</td>
                                <td>{{ $row['name'] ?? '—' }}</td>
                                <td>{{ $row['city'] ?? '—' }}</td>
                                <td>
                                    @if (!empty($row['image_path']))
                                        <img src="{{ $row['image_path'] }}" alt="{{ $row['name'] ?? 'Testimonial' }}"
                                            style="width:50px;height:50px;object-fit:cover;" class="rounded border">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $row['rating'] ?? '—' }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $row['status'] ?? ''])</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if (!empty($row['id']))
                                            <a href="{{ url('admin/cms/testimonial/edit/' . $row['id']) }}" class="btn btn-sm btn-icon btn-label-primary" title="Edit">
                                                <i class="icon-base ti tabler-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-icon btn-label-danger btn-delete"
                                                data-url="{{ url('admin/cms/testimonial/delete/' . $row['id']) }}" title="Delete">
                                                <i class="icon-base ti tabler-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No data found</td></tr>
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
        const sequenceUrl = @json(url('admin/cms/testimonial/sequence'));
        const tbody = document.getElementById('testimonial-sortable');

        function updateRowNumbers() {
            $('#testimonial-sortable tr[data-id]').each(function(index) {
                $(this).find('.testimonial-row-number').text(index + 1);
            });
        }

        function saveTestimonialOrder() {
            const order = [];
            $('#testimonial-sortable tr[data-id]').each(function() {
                const id = parseInt($(this).data('id'), 10);
                if (id > 0) {
                    order.push(id);
                }
            });

            $.post(sequenceUrl, { order: order }, function(res) {
                if (res.status == 1) {
                    $('.ajax-msg').html('<div class="alert alert-success py-2 mb-0" role="alert">' + (res.msg || 'Testimonial order updated.') + '</div>');
                    setTimeout(function() {
                        $('.ajax-msg').fadeOut(250, function() {
                            $(this).html('').show();
                        });
                    }, 1500);
                    return;
                }

                processAjaxResponse(res, 1500, null, 'no');
            }, 'json').fail(function() {
                $('.ajax-msg').html('<div class="alert alert-danger py-2 mb-0" role="alert"><span>Failed to update testimonial order.</span></div>');
            });
        }

        Sortable.create(tbody, {
            handle: '.testimonial-drag-handle',
            animation: 150,
            onEnd: function() {
                updateRowNumbers();
                saveTestimonialOrder();
            }
        });
    })();
</script>
@endif
@endsection
