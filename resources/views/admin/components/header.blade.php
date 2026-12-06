<header class="admin-header sticky top-0 z-30 border-b border-border bg-surface/95 backdrop-blur">

    <div class="admin-header-inner flex h-full items-center justify-between gap-3 px-4 lg:px-8">

        <div class="flex min-w-0 items-center gap-3">

            <x-ui.button variant="ghost" @click="sidebarOpen = true" class="lg:hidden" aria-label="Open navigation">

                <x-ui.icon name="menu" :size="22" class="ui-icon" />

            </x-ui.button>

            <div class="min-w-0">

                <p class="text-[11px] text-muted">
                    Workspace
                </p>

                <h1 class="truncate text-base font-semibold">

                    @yield('title', 'Overview')

                </h1>

            </div>

        </div>

        <div x-data="{ accountOpen: false }" @click.outside="accountOpen = false" @keydown.escape.window="accountOpen = false"
            class="relative shrink-0">

            {{-- Account Trigger --}}
            <button type="button" @click="accountOpen = !accountOpen" :aria-expanded="accountOpen.toString()"
                aria-label="Account menu"
                class="flex min-h-11 items-center gap-2 rounded-ui-md p-1.5
               transition-colors hover:bg-surface-hover">

                {{-- Avatar --}}
                <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center
                    rounded-full bg-primary text-sm font-semibold
                    text-primary-foreground">

                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

                </div>

                {{-- Username --}}
                <span class="hidden max-w-32 truncate text-sm font-medium sm:block">

                    {{ auth()->user()->name }}

                </span>

                <x-ui.icon name="chevrons-up-down" :size="15" class="ui-icon hidden text-muted sm:inline-flex" />

            </button>

            {{-- Dropdown --}}
            <div x-cloak x-show="accountOpen" x-transition.origin.top.right
                class="absolute right-0 top-full z-50 mt-2
               w-64 max-w-[calc(100vw-2rem)]
               rounded-ui-md border border-border
               bg-surface p-1.5 shadow-ui-lg">

                {{-- Account Information --}}
                <div class="flex items-center gap-3 px-2.5 py-3">

                    <div
                        class="flex h-10 w-10 shrink-0 items-center
                        justify-center rounded-full bg-primary
                        font-semibold text-primary-foreground">

                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <div class="min-w-0 flex-1">

                        <p class="truncate text-sm font-semibold">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="mt-0.5 truncate text-xs text-muted">
                            {{ auth()->user()->email }}
                        </p>

                    </div>

                </div>

                <div class="my-1 border-t border-border"></div>

                {{-- Change Password --}}
                <a href="{{ route('admin.account.change-password') }}" @click="accountOpen = false"
                    class="flex min-h-11 items-center gap-3 rounded-ui-sm
                   px-3 py-2 text-sm text-foreground
                   transition-colors hover:bg-surface-hover">

                    <x-ui.icon name="key-round" :size="18" class="ui-icon text-muted" />

                    <span class="flex-1">
                        Change password
                    </span>

                    <x-ui.icon name="chevron-right" :size="14" class="ui-icon text-muted" />

                </a>

                {{-- Sign Out --}}
                <form method="POST" action="{{ route('admin.logout') }}">

                    @csrf

                    <button type="submit"
                        class="flex min-h-11 w-full items-center gap-3
                       rounded-ui-sm px-3 py-2 text-left text-sm
                       text-danger transition-colors hover:bg-danger-light">

                        <x-ui.icon name="log-out" :size="18" class="ui-icon" />

                        Sign out

                    </button>

                </form>

            </div>

        </div>

    </div>

</header>
