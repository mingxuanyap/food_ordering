<nav class="admin-mobile-nav fixed inset-x-0 bottom-0 z-30 border-t border-border bg-surface/95 backdrop-blur lg:hidden">

    @php
        $mobileItems = collect(config('admin_navigation'))
            ->collapse()
            ->filter(
                fn($item) => in_array($item['route'], [
                    'admin.dashboard',
                    'admin.orders.index',
                    'admin.products.index',
                ]),
            )
            ->values();
    @endphp

    <div class="grid grid-cols-4 gap-1 px-2 py-2">

        @foreach ($mobileItems as $item)
            @php
                $exists = \Illuminate\Support\Facades\Route::has($item['route']);
                $active = request()->routeIs($item['route']);
            @endphp

            @if ($exists)
                <a href="{{ route($item['route']) }}" class="flex min-h-14 flex-col items-center justify-center gap-1">

                    <span @class([
                        'flex h-8 w-14 items-center justify-center rounded-full',
                        'bg-primary-light text-primary' => $active,
                        'text-muted' => !$active,
                    ])>

                        <x-ui.icon :name="$item['icon']" :size="21" class="ui-icon" />

                    </span>

                    <span @class([
                        'text-[11px]',
                        'font-semibold text-primary' => $active,
                        'text-muted' => !$active,
                    ])>
                        {{ $item['label'] }}
                    </span>

                </a>
            @else
                <button type="button" disabled
                    class="flex min-h-14 flex-col items-center justify-center gap-1 text-muted opacity-40">

                    <x-ui.icon :name="$item['icon']" :size="21" class="ui-icon" />

                    <span class="text-[11px]">
                        {{ $item['label'] }}
                    </span>

                </button>
            @endif
        @endforeach

        <button type="button" @click="sidebarOpen = true"
            class="flex min-h-14 flex-col items-center justify-center gap-1 text-muted">

            <span class="flex h-8 w-14 items-center justify-center">

                <x-ui.icon name="menu" :size="21" class="ui-icon" />

            </span>

            <span class="text-[11px]">More</span>

        </button>

    </div>

</nav>
