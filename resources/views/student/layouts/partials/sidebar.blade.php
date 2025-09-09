<ul class="sidebar navbar-nav">
    @foreach (config('menu') as $item)
    @php
    // Resolve parent URL
    $itemUrl = isset($item['route']) && $item['route'] !== '#'
    ? route($item['route'], $item['params'] ?? [])
    : ($item['url'] ?? '#');

    // Check if any child is active
    $childActive = collect($item['children'] ?? [])->contains(function ($child) {
    return request()->routeIs($child['route'] ?? '');
    });

    // Parent is active if itself or any child is active
    $isActive = request()->routeIs($item['route'] ?? '') || $childActive;
    @endphp

    @if (!empty($item['children']))
    <li class="nav-item dropdown {{ $isActive ? 'active show' : '' }}">
        <a class="nav-link dropdown-toggle {{ $isActive ? 'active' : '' }}"
            href="{{ $itemUrl }}"
            data-toggle="dropdown"
            aria-expanded="{{ $isActive ? 'true' : 'false' }}">
            <i class="{{ $item['icon'] }}"></i>
            <span>{{ $item['title'] }}</span>
        </a>
        <div class="dropdown-menu {{ $isActive ? 'show' : '' }}">
            @foreach ($item['children'] as $child)
            @php
            $childUrl = isset($child['route'])
            ? route($child['route'], $child['params'] ?? [])
            : ($child['url'] ?? '#');

            $childIsActive = request()->routeIs($child['route'] ?? '');
            @endphp

            <a class="dropdown-item {{ $childIsActive ? 'active' : '' }}"
                href="{{ $childUrl }}">
                {{ $child['title'] }}
            </a>
            @endforeach
        </div>
    </li>
    @else
    <li class="nav-item {{ $isActive ? 'active' : '' }}">
        <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ $itemUrl }}">
            <i class="{{ $item['icon'] }}"></i>
            <span>{{ $item['title'] }}</span>
        </a>
    </li>
    @endif
    @endforeach
</ul>