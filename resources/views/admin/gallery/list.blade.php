@extends('admin.layouts.app')
@section('content')
@php
    $rows = $rows ?? [];
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Gallery</h4>
        <a href="{{ url('admin/gallery/add') }}" class="btn btn-primary btn-sm">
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
                            <th>Title</th>
                            <th>Image</th>
                            <th>Show On Website</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            @php
                                $row = (array) $row;
                                $images = $row['images'] ?? [];
                                if (!is_array($images)) {
                                    $images = [];
                                }
                                $thumbImage = collect($images)->first(function ($img) {
                                    $img = (array) $img;
                                    return (string) ($img['is_primary'] ?? '0') === '1';
                                }) ?? ($images[0] ?? null);
                                $thumbImage = is_array($thumbImage) ? $thumbImage : (array) $thumbImage;
                                $thumbUrl = $thumbImage['thumbnail_path'] ?? $thumbImage['image_path'] ?? '';
                                if (empty($thumbUrl) && !empty($thumbImage['image'])) {
                                    $thumbUrl = asset('storage/uploads/galleries/thumbnail/' . $thumbImage['image']);
                                }
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row['title'] ?? '—' }}</td>
                                <td>
                                    @if (!empty($thumbUrl))
                                        <img src="{{ $thumbUrl }}" alt="{{ $row['title'] ?? 'Gallery' }}"
                                            width="50" height="50" class="rounded object-fit-contain border">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>@include('admin.partials.status-badge', ['status' => $row['status'] ?? ''])</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if (!empty($row['id']))
                                            <a href="{{ url('admin/gallery/edit/' . $row['id']) }}"
                                                class="btn btn-sm btn-icon btn-label-warning" title="Edit">
                                                <i class="icon-base ti tabler-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-icon btn-label-danger btn-delete"
                                                data-url="{{ url('admin/gallery/delete/' . $row['id']) }}" title="Delete">
                                                <i class="icon-base ti tabler-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No data found</td></tr>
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
