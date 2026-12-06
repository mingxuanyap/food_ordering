<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-page text-foreground antialiased">

    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="admin-shell">

        @include('admin.components.sidebar')

        <div class="admin-main min-w-0">

            @include('admin.components.header')

            <main class="admin-content">

                @yield('content')

            </main>

        </div>

        @include('admin.components.mobile-navigation')

    </div>

    @livewireScripts

</body>

</html>
