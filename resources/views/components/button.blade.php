@props(['type' => 'button', 'variant' => 'primary'])

@php
    $baseClasses = 'inline-flex items-center justify-center px-4 py-2 border text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors';
    
    $variantClasses = [
        'primary' => 'border-transparent text-white bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600 focus:ring-tickle-me-pink-500',
        'secondary' => 'border-tickle-me-pink-500 text-tickle-me-pink-500 bg-white hover:bg-gray-50 focus:ring-tickle-me-pink-400',
        'danger' => 'border-transparent text-white bg-red-600 hover:bg-red-700 focus:ring-red-500',
    ][$variant];
    
    $classes = $baseClasses . ' ' . $variantClasses;
@endphp

<button 
    type="{{ $type }}" 
    {{ $attributes->merge(['class' => $classes]) }}
>
    {{ $slot }}
</button>