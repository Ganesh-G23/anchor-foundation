<ul class="dropdown-menu">
  @forelse($downloadCategories ?? [] as $item)
    <li>
      <a class="dropdown-item" href="{{ route('website.downloads', ['category_id' => $item['id'] ?? null]) }}">
        {{ $item['name'] ?? 'Category' }}
      </a>
    </li>
  @empty
    <li><a class="dropdown-item" href="{{ route('website.downloads') }}">Downloads</a></li>
  @endforelse
</ul>
