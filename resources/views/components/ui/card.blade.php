@props([
    'padding' => true,
])

<div {{ $attributes->class(['admin-card', 'p-4 sm:p-5' => $padding]) }}>
    {{ $slot }}
</div>
