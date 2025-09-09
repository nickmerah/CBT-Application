@php
$userType = auth('admin')->user()->user_type ?? null;
@endphp

<ul class="sidebar navbar-nav">
    @foreach (config('adminmenu') as $item)
    @php

    $isAllowed = !isset($item['allowed']) || in_array($userType, $item['allowed']);


    $children = collect($item['children'] ?? [])->filter(function ($child) use ($userType) {
    return !isset($child['allowed']) || in_array($userType, $child['allowed']);
    })->values()->all();


    if (! $isAllowed) {
    continue;
    }
    if (!empty($item['children']) && empty($children)) {
    continue;
    }


    $itemUrl = isset($item['route']) && $item['route'] !== '#'
    ? route($item['route'])
    : ($item['url'] ?? '#');

    // Check active state
    $isActive = request()->routeIs($item['route'] ?? '')
    || collect($children)->pluck('route')
    ->filter()
    ->map(fn($r) => request()->routeIs($r))
    ->contains(true);
    @endphp

    @if (!empty($children))
    <li class="nav-item dropdown {{ $isActive ? 'active' : '' }}">
        <a class="nav-link dropdown-toggle" href="{{ $itemUrl }}" data-toggle="dropdown">
            <i class="{{ $item['icon'] }}"></i>
            <span>{{ $item['title'] }}</span>
        </a>
        <div class="dropdown-menu">
            @foreach ($children as $child)
            @php
            $childUrl = isset($child['route'])
            ? route($child['route'])
            : ($child['url'] ?? '#');
            @endphp
            <a class="dropdown-item {{ request()->routeIs($child['route'] ?? '') ? 'active' : '' }}"
                href="{{ $childUrl }}">
                {{ $child['title'] }}
            </a>
            @endforeach
        </div>
    </li>
    @else
    <li class="nav-item {{ $isActive ? 'active' : '' }}">
        <a class="nav-link" href="{{ $itemUrl }}">
            <i class="{{ $item['icon'] }}"></i>
            <span>{{ $item['title'] }}</span>
        </a>
    </li>
    @endif
    @endforeach
</ul>