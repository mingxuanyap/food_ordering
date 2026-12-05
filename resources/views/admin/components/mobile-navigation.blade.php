<nav class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white pb-[env(safe-area-inset-bottom)] lg:hidden">

    <div class="grid grid-cols-4">

        <a href="{{ route('admin.dashboard') }}"
            class="flex min-h-16 flex-col items-center justify-center gap-1 text-xs font-medium text-slate-900">

            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-width="1.8" d="M3 10l9-7 9 7v10H3z" />
            </svg>

            Home

        </a>

        <button type="button" disabled
            class="flex min-h-16 flex-col items-center justify-center gap-1 text-xs text-slate-400">

            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-width="1.8" d="M6 3h12v18l-6-3-6 3V3z" />
            </svg>

            Orders

        </button>

        <button type="button" disabled
            class="flex min-h-16 flex-col items-center justify-center gap-1 text-xs text-slate-400">

            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-width="1.8" d="M3 7l9-4 9 4v10l-9 4-9-4zM3 7l9 5 9-5M12 12v9" />
            </svg>

            Products

        </button>

        <button type="button" @click="sidebarOpen = true"
            class="flex min-h-16 flex-col items-center justify-center gap-1 text-xs text-slate-600">

            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-width="1.8" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>

            More

        </button>

    </div>

</nav>
