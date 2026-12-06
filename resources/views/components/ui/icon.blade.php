@props(['name', 'size' => 20])

@php
    $iconPath = base_path('node_modules/lucide-static/icons/' . basename($name) . '.svg');
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center']) }}
    style="width: {{ (int) $size }}px; height: {{ (int) $size }}px;" aria-hidden="true">

    @if (is_file($iconPath))
        {!! file_get_contents($iconPath) !!}
    @endif

</span>
