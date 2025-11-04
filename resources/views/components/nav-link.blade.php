@props(['active', 'navigate'])

@php
$classes = $active ?? false
    ? 'inline-flex items-center text-sm text-yellow-500 font-semibold'
    : 'inline-flex items-center text-sm text-gray-800 hover:text-yellow-500';
@endphp

<a {{ ($navigate ?? true) ? 'wire:navigate' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
