{{-- Mobile Overlay --}}
<div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm lg:hidden">
</div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="admin-sidebar fixed inset-y-0 left-0 z-50
           flex flex-col border-r border-sidebar-border           bg-sidebar text-sidebar-foreground
           transition-transform duration-200 lg:translate-x-0">

    <div
        class="flex h-[var(--admin-header-height)] shrink-0
            items-center gap-3 border-b
            border-sidebar-border px-5">

        <div
            class="flex h-11 w-11 shrink-0 items-center
                justify-center rounded-ui-md
                bg-sidebar-active text-sidebar-heading">

            <x-ui.icon name="utensils" :size="22" class="ui-icon" />

        </div>

        <div class="min-w-0 flex-1">

            <h2 class="truncate text-sm font-bold text-sidebar-heading">
                {{ config('app.name') }}
            </h2>

            <p class="mt-1 text-[11px] text-sidebar-muted">
                Business Management
            </p>

        </div>

        <button type="button" @click="sidebarOpen = false" aria-label="Close navigation"
            class="flex h-11 w-11 items-center justify-center
               rounded-ui-sm text-sidebar-muted
               hover:bg-sidebar-hover lg:hidden">

            <x-ui.icon name="x" :size="20" class="ui-icon" />

        </button>

    </div>

    <nav class="min-h-0 flex-1 overflow-y-auto px-3 py-5">

        @foreach (config('admin_navigation') as $group => $items)
            @php
                $groupKey = 'admin-sidebar-' . \Illuminate\Support\Str::slug($group);

                $groupActive = collect($items)->contains(fn($item) => request()->routeIs($item['route']));
            @endphp

            <div x-data="{ expanded: true }" x-init="expanded = {{ $groupActive ? 'true' : 'false' }} ||
                localStorage.getItem('{{ $groupKey }}') !== 'false';
            
            $watch('expanded', value => {
                localStorage.setItem('{{ $groupKey }}', String(value));
            });" class="mb-1 last:mb-0">

                {{-- Group Header --}}
                <button type="button" @click="expanded = !expanded" :aria-expanded="expanded.toString()"
                    aria-controls="{{ $groupKey }}-items"
                    class="flex min-h-9 w-full items-center
                            justify-between gap-2 rounded-ui-sm
                            px-3 py-2 text-left
                            text-sidebar-group-foreground transition-colors
                            hover:bg-sidebar-hover">

                    <span class="text-xs font-semibold uppercase tracking-wider">

                        {{ $group }}

                    </span>

                    <span :class="expanded ? 'rotate-0' : '-rotate-90'" class="transition-transform duration-200">

                        <x-ui.icon name="chevron-down" :size="15" class="ui-icon" />

                    </span>

                </button>

                {{-- Group Items --}}
                <div id="{{ $groupKey }}-items" x-cloak x-show="expanded" x-transition.opacity.duration.150ms
                    class="space-y-1">

                    @foreach ($items as $item)
                        @php
                            $exists = \Illuminate\Support\Facades\Route::has($item['route']);

                            $active = $exists && request()->routeIs($item['route']);
                        @endphp

                        @if ($exists)
                            <a href="{{ route($item['route']) }}" @click="sidebarOpen = false"
                                @class([
                                    'relative flex min-h-11 lg:min-h-9 items-center gap-2.5',
                                    'rounded-ui-sm px-3 py-1.5 text-sm',
                                    'transition-colors',
                                
                                    'bg-sidebar-active font-semibold text-sidebar-active-foreground' => $active,
                                
                                    'text-sidebar-foreground hover:bg-sidebar-hover hover:text-sidebar-heading' => !$active,
                                ])
                                @if ($active) aria-current="page" @endif>

                                <x-ui.icon :name="$item['icon']" :size="19"
                                    class="ui-icon {{ $active ? 'text-sidebar-active-foreground' : 'text-sidebar-muted' }}" />

                                <span class="flex-1">
                                    {{ $item['label'] }}
                                </span>

                                @if ($active)
                                    <span
                                        class="h-5 w-1 rounded-full
                                             bg-sidebar-indicator">
                                    </span>
                                @endif

                            </a>
                        @else
                            {{-- Module Under Development --}}
                            <div aria-disabled="true" title="Coming soon"
                                class="flex min-h-11 lg:min-h-9 cursor-not-allowed
                                   items-center gap-2.5 rounded-ui-sm
                                   px-3 py-1.5 text-sm
                                   text-sidebar-disabled">

                                <x-ui.icon :name="$item['icon']" :size="19" class="ui-icon" />

                                <span class="flex-1">
                                    {{ $item['label'] }}
                                </span>

                            </div>
                        @endif
                    @endforeach

                </div>

            </div>
        @endforeach

    </nav>

    <div class="border-t border-sidebar-border p-3">

        <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
            class="flex min-h-12 items-center gap-3
               rounded-ui-sm px-3 py-2 text-sm
               text-sidebar-foreground transition-colors
               hover:bg-sidebar-hover hover:text-sidebar-heading">

            <x-ui.icon name="external-link" :size="18" class="ui-icon text-sidebar-muted" />

            <span class="flex-1">
                View Website
            </span>

            <x-ui.icon name="chevron-right" :size="14" class="ui-icon text-sidebar-muted" />

        </a>

    </div>

</aside>
