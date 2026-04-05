@props([
    'type' => 'button',
    'color' => 'amber',
    'size' => 'md',
    'icon' => null,
    'href' => null,
])

@php
$colors = [
    'amber'  => 'bg-amber-600 hover:bg-amber-700 text-white shadow-amber-200',
    'red'    => 'bg-red-600 hover:bg-red-700 text-white shadow-red-200',
    'green'  => 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-emerald-200',
    'blue'   => 'bg-blue-600 hover:bg-blue-700 text-white shadow-blue-200',
    'gray'   => 'bg-gray-100 hover:bg-gray-200 text-gray-700 shadow-gray-100',
    'white'  => 'bg-white hover:bg-gray-50 text-gray-700 border border-gray-200',
];
$sizes = [
    'xs' => 'px-2.5 py-1 text-[11px] rounded-lg',
    'sm' => 'px-3 py-1.5 text-xs rounded-lg',
    'md' => 'px-4 py-2 text-sm rounded-xl',
    'lg' => 'px-5 py-2.5 text-sm rounded-xl',
];
$classes = ($colors[$color] ?? $colors['amber']) . ' ' . ($sizes[$size] ?? $sizes['md']) . ' font-semibold shadow-sm transition-all duration-200 inline-flex items-center gap-2 cursor-pointer';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<i class="{{ $icon }} text-xs"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<i class="{{ $icon }} text-xs"></i>@endif
        {{ $slot }}
    </button>
@endif
