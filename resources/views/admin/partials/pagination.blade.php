@php
    $page = (int) ($pagination['page'] ?? 1);
    $totalPages = (int) ($pagination['total_pages'] ?? 1);
    $query = request()->except('page');
    $buildUrl = fn (int $p) => url()->current() . '?' . http_build_query(array_merge($query, ['page' => $p]));
@endphp
@if ($totalPages > 1)
    <nav>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item {{ $page <= 1 ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $page <= 1 ? '#' : $buildUrl($page - 1) }}">Previous</a>
            </li>
            @for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++)
                <li class="page-item {{ $i === $page ? 'active' : '' }}">
                    <a class="page-link" href="{{ $buildUrl($i) }}">{{ $i }}</a>
                </li>
            @endfor
            <li class="page-item {{ $page >= $totalPages ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $page >= $totalPages ? '#' : $buildUrl($page + 1) }}">Next</a>
            </li>
        </ul>
    </nav>
@endif
