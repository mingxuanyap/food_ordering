@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-6">

        <h2 class="text-xl font-bold sm:text-2xl">
            Welcome, {{ auth()->user()->name }}
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Here's your business overview.
        </p>

    </div>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

        @foreach ([['label' => "Today's Sales", 'value' => 'RM0.00'], ['label' => 'Total Orders', 'value' => '0'], ['label' => 'Pending Orders', 'value' => '0'], ['label' => 'Completed Orders', 'value' => '0']] as $stat)
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">

                <p class="text-xs text-slate-500 sm:text-sm">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 text-xl font-bold sm:text-2xl">
                    {{ $stat['value'] }}
                </p>

            </div>
        @endforeach

    </div>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 p-4">

            <h3 class="font-semibold">
                Recent Orders
            </h3>

        </div>

        <div class="px-4 py-12 text-center">

            <p class="text-sm text-slate-500">
                No orders yet.
            </p>

        </div>

    </section>

@endsection
