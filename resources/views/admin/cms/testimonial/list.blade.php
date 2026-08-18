@extends('admin.layouts.app')

@section('content')
@php $rows = $rows ?? []; @endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Testimonials</h4>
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
                            <th>#</th>
                            <th>Name</th>
                            <th>City</th>
                            <th>Image</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            @php $row = (array) $row; @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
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
                            <tr><td colspan="7" class="text-center text-muted py-4">No data found</td></tr>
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
@endsection
