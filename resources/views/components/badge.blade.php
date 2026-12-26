@props([
    'variant' => 'primary',
])

@php
    $classes = match ($variant) {
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'accent' => 'bg-accent-container text-on-accent-container',
        'neutral' => 'bg-light-surface-container-high text-light-on-surface-variant',
        default => 'bg-light-primary-container text-light-on-primary-container',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm {$classes}"]) }}>
    {{ $slot }}
</span>
