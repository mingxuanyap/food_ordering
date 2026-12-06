<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-page text-foreground antialiased">

    <main class="flex min-h-screen items-center justify-center px-4 py-12">

        <div class="w-full max-w-md">

            <div class="rounded-2xl border border-border bg-surface p-8 shadow-sm">

                {{-- Branding --}}
                <div class="mb-8 text-center">

                    <div
                        class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-primary text-xl font-bold text-primary-foreground">
                        FO
                    </div>

                    <h1 class="text-2xl font-bold">
                        Food Ordering
                    </h1>

                    <p class="mt-1 text-sm text-muted">
                        Administration Portal
                    </p>

                </div>

                <div class="mb-6 border-t border-border pt-6">
                    <h2 class="text-xl font-semibold">
                        Welcome back
                    </h2>

                    <p class="mt-1 text-sm text-muted">
                        Sign in to manage your business.
                    </p>
                </div>

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div role="alert"
                        class="mb-5 rounded-lg border border-danger/20 bg-danger-light p-3 text-sm text-danger">

                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach

                    </div>
                @endif

                {{-- Login Form --}}
                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">

                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">
                            Email address
                        </label>

                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            placeholder="admin@example.com" autocomplete="username" required autofocus
                            class="w-full rounded-lg border border-input-border px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium">
                            Password
                        </label>

                        <input id="password" type="password" name="password" placeholder="Enter your password"
                            autocomplete="current-password" required
                            class="w-full rounded-lg border border-input-border px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>

                    <button type="submit"
                        class="w-full cursor-pointer rounded-lg bg-primary px-4 py-3 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
                        Sign In
                    </button>

                </form>

                <p class="mt-6 text-center text-xs text-muted">
                    Authorized personnel only.
                </p>

            </div>

            <p class="mt-6 text-center text-xs text-muted">
                &copy; {{ date('Y') }} Food Ordering System
            </p>

        </div>

    </main>

</body>

</html>
