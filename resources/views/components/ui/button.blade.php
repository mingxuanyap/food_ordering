@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $variants = [
        'primary' => 'bg-primary text-primary-foreground hover:bg-primary-hover',
        'secondary' => 'bg-surface-hover text-foreground',
        'outline' => 'border border-border bg-surface text-foreground hover:bg-surface-hover',
        'danger' => 'bg-danger text-white',
        'ghost' => 'text-foreground hover:bg-surface-hover',
    ];

    $sizes = [
        'sm' => 'min-h-11 px-3 text-xs',
        'md' => 'min-h-11 px-4 text-sm',
        'lg' => 'min-h-12 px-5 text-base',
    ];
@endphp

<button type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center gap-2',
        'rounded-ui-md font-medium transition-colors',
        'disabled:cursor-not-allowed disabled:opacity-50',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
    ]) }}>
    {{ $slot }}
</button>
