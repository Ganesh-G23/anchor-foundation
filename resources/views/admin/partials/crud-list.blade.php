@php
    $addUrl = $addUrl ?? null;
    $editUrlPrefix = $editUrlPrefix ?? '';
    $deleteUrlPrefix = $deleteUrlPrefix ?? '';
    $columns = $columns ?? [['label' => 'Name', 'field' => 'name']];
    $rows = $rows ?? [];
    $idField = $idField ?? 'id';
    $showDelete = $showDelete ?? true;
    $showEdit = $showEdit ?? true;
    $emptyMessage = $emptyMessage ?? 'No records found.';
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">{{ $title }}</h5>
            @if ($addUrl)
                <a href="{{ $addUrl }}" class="btn btn-primary btn-sm">
                    <i class="icon-base ti tabler-plus me-1"></i> Add
                </a>
            @endif
        </div>
        <div class="card-body">
            <div class="col-12 ajax-msg"></div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            @foreach ($columns as $column)
                                <th>{{ $column['label'] }}</th>
                            @endforeach
                            @if ($showEdit || $showDelete)
                                <th class="text-center">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            @php $rowData = is_array($row) ? $row : (array) $row; @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                @foreach ($columns as $column)
                                    <td>{{ data_get($rowData, $column['field'], '—') }}</td>
                                @endforeach
                                @if ($showEdit || $showDelete)
                                    <td class="text-center text-nowrap">
                                        @if ($showEdit && $editUrlPrefix)
                                            @php
                                                $rowId = data_get($rowData, $idField);
                                                $editUrl = str_contains($editUrlPrefix, '?')
                                                    ? url($editUrlPrefix . $rowId)
                                                    : url(rtrim($editUrlPrefix, '/') . '/' . $rowId);
                                            @endphp
                                            <a href="{{ $editUrl }}" class="btn btn-sm btn-icon btn-label-primary" title="Edit">
                                                <i class="icon-base ti tabler-edit"></i>
                                            </a>
                                        @endif
                                        @if ($showDelete && $deleteUrlPrefix)
                                            <button type="button" class="btn btn-sm btn-icon btn-label-danger btn-delete"
                                                data-url="{{ url($deleteUrlPrefix . '/' . data_get($rowData, $idField)) }}" title="Delete">
                                                <i class="icon-base ti tabler-trash"></i>
                                            </button>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + ($showEdit || $showDelete ? 2 : 1) }}" class="text-center text-muted py-4">{{ $emptyMessage }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
