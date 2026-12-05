<header class="sticky top-0 z-30 border-b border-slate-200 bg-white">

    <div class="flex h-16 items-center justify-between px-4 sm:px-6">

        <div class="flex items-center gap-3">

            <button type="button" aria-label="Open navigation" @click="sidebarOpen = true"
                class="flex h-11 w-11 items-center justify-center rounded-lg hover:bg-slate-100 lg:hidden">

                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>

            </button>

            <h1 class="text-lg font-semibold">
                @yield('title', 'Dashboard')
            </h1>

        </div>

        <div class="flex items-center gap-3">

            <div class="hidden text-right sm:block">
                <p class="text-sm font-medium">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-slate-500">
                    Administrator
                </p>
            </div>

            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 font-semibold text-white">

                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

            </div>

        </div>

    </div>

</header>
