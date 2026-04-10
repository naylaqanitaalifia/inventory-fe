@php
    use App\Helpers\MenuHelper;
    $menuGroups = MenuHelper::getMenuGroups();
@endphp

<aside id="sidebar"
    class="fixed flex flex-col mt-0 top-0 px-5 left-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out z-[99999] border-r border-gray-200 w-[290px]">

    <!-- Logo -->
    <div class="pt-8 pb-7 flex justify-start">
        <a href="/" class="text-3xl font-bold text-brand-500">WKInventory</a>
    </div>

    <!-- Navigation -->
    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">
                @foreach ($menuGroups as $menuGroup)
                    <div>
                        <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400 justify-start">
                            <span>{{ $menuGroup['title'] }}</span>
                        </h2>

                        <ul class="flex flex-col gap-1">
                            @foreach ($menuGroup['items'] as $item)
                                @php
                                    $hasSubItems = isset($item['subItems']);
                                    $isParentActive = $hasSubItems
                                        ? collect($item['subItems'])->contains(fn($s) => request()->is(ltrim($s['path'], '/') . '*'))
                                        : request()->is(ltrim($item['path'] ?? '', '/') . '*');
                                @endphp

                                <li>
                                    @if ($hasSubItems)
                                        <span class="menu-item group w-full xl:justify-start {{ $isParentActive ? 'menu-item-active' : 'menu-item-inactive' }}">
                                            <span class="{{ $isParentActive ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>
                                            <span class="menu-item-text flex items-center gap-2">
                                                {{ $item['name'] }}
                                            </span>
                                            <svg class="ml-auto w-5 h-5 {{ $isParentActive ? 'rotate-180 text-brand-500' : '' }}"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </span>

                                        {{-- @if ($isParentActive) --}}
                                            <ul class="mt-2 space-y-1 ml-9">
                                                @foreach ($item['subItems'] as $subItem)
                                                    @php
                                                        $isSubActive = request()->is(ltrim($subItem['path'], '/') . '*');
                                                    @endphp
                                                    <li>
                                                        <a href="{{ $subItem['path'] }}"
                                                           class="menu-dropdown-item {{ $isSubActive ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive' }}">
                                                            {{ $subItem['name'] }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        {{-- @endif --}}

                                    @else
                                        <a href="{{ $item['path'] }}"
                                           class="menu-item group justify-start {{ $isParentActive ? 'menu-item-active' : 'menu-item-inactive' }}">
                                            <span class="{{ $isParentActive ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>
                                            <span class="menu-item-text">{{ $item['name'] }}</span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>
    </div>
</aside>
