@php
    $status = (string) ($status ?? '');
@endphp
@if ($status === '1')
    <span class="badge bg-label-success">Success</span>
@elseif ($status === '2')
    <span class="badge bg-label-danger">Failed</span>
@elseif ($status === '0')
    <span class="badge bg-label-warning">Pending</span>
@else
    <span class="text-muted">—</span>
@endif
