<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-slate-50 text-slate-900 antialiased">

    <div x-data="{ sidebarOpen: false }" class="min-h-screen">

        @include('admin.components.sidebar')

        <div class="min-w-0 lg:pl-64">

            @include('admin.components.header')

            <main class="px-4 py-5 pb-24 sm:px-6 lg:pb-6">

                @yield('content')

            </main>

        </div>

        @include('admin.components.mobile-navigation')

    </div>

    @livewireScripts

</body>

</html>
