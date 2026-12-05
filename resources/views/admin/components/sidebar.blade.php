{{-- Mobile Overlay --}}
<div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-black/50 lg:hidden">
</div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" @keydown.escape.window="sidebarOpen = false"
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 text-white transition-transform duration-200 lg:translate-x-0">

    <div class="flex h-16 items-center justify-between border-b border-slate-800 px-5">

        <div>
            <h2 class="font-bold">Food Ordering</h2>
            <p class="text-xs text-slate-400">Admin Panel</p>
        </div>

        <button type="button" aria-label="Close navigation" @click="sidebarOpen = false"
            class="h-11 w-11 text-xl lg:hidden">
            &times;
        </button>

    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto p-3">

        <p class="px-3 pb-2 pt-3 text-xs font-semibold uppercase text-slate-400">
            General
        </p>

        <a href="{{ route('admin.dashboard') }}"
            class="block rounded-lg px-4 py-3 text-sm
           {{ request()->routeIs('admin.dashboard') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-800' }}">

            Dashboard

        </a>

        <p class="px-3 pb-2 pt-6 text-xs font-semibold uppercase text-slate-400">
            Management
        </p>

        @foreach (['Orders', 'Products', 'Categories', 'Promotions', 'Delivery', 'Payment Methods', 'Sales Reports', 'Settings'] as $menu)
            <span class="block rounded-lg px-4 py-3 text-sm text-slate-500">
                {{ $menu }}
            </span>
        @endforeach

        <p class="px-3 pb-2 pt-6 text-xs font-semibold uppercase text-slate-400">
            Account
        </p>

        <a href="{{ route('admin.account.change-password') }}"
            class="block rounded-lg px-4 py-3 text-sm {{ request()->routeIs('admin.account.*') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-800' }}">

            Change Password
        </a>

    </nav>

    <div class="border-t border-slate-800 p-3">

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf

            <button type="submit"
                class="w-full rounded-lg bg-slate-800 px-4 py-3 text-left text-sm text-red-400 hover:bg-slate-700">

                Logout

            </button>
        </form>

    </div>

</aside>
