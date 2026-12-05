@extends('admin.layouts.app')

@section('title', 'Change Password')

@section('content')

    <div class="mx-auto max-w-lg">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-6">
                <h2 class="text-xl font-bold">
                    Account Security
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Update your account password.
                </p>
            </div>

            @if (session('success'))
                <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.account.change-password.update') }}" class="space-y-5">

                @csrf

                @foreach ([
            'current_password' => 'Current Password',
            'password' => 'New Password',
            'password_confirmation' => 'Confirm New Password',
        ] as $field => $label)
                    <div x-data="{ show: false }">

                        <label for="{{ $field }}" class="mb-2 block text-sm font-medium">
                            {{ $label }}
                        </label>

                        <div class="relative">

                            <input id="{{ $field }}" :type="show ? 'text' : 'password'" type="password"
                                name="{{ $field }}"
                                autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}"
                                required
                                class="w-full rounded-lg border border-slate-300 px-4 py-3 pr-16 text-base outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900">

                            <button type="button" @click="show = !show" :aria-pressed="show"
                                class="absolute inset-y-0 right-0 min-w-14 px-3 text-xs font-medium text-slate-500">

                                <span x-text="show ? 'Hide' : 'Show'">
                                    Show
                                </span>

                            </button>

                        </div>

                        @error($field)
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        @if ($field === 'password')
                            <p class="mt-1 text-xs text-slate-500">
                                Minimum 8 characters.
                            </p>
                        @endif

                    </div>
                @endforeach

                <button type="submit"
                    class="min-h-12 w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">

                    Update Password

                </button>

            </form>

        </div>

    </div>

@endsection
