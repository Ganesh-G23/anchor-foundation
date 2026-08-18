@php
    $status = (string) ($status ?? '');
@endphp
@if ($status === '1')
    <span class="badge bg-label-success">Active</span>
@elseif ($status === '0')
    <span class="badge bg-label-danger">Inactive</span>
@else
    <span class="text-muted">—</span>
@endif
