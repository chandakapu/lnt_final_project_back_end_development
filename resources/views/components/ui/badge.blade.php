@props([
    'variant' => 'primary'
])

@php
    $classes = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold tracking-wide ';
    
    switch ($variant) {
        'success':
            $classes .= 'bg-emerald-50 text-emerald-700 border border-emerald-200';
            break;
        'danger':
            $classes .= 'bg-rose-50 text-rose-700 border border-rose-200';
            break;
        'warning':
            $classes .= 'bg-amber-50 text-amber-700 border border-amber-200';
            break;
        'info':
            $classes .= 'bg-blue-50 text-blue-700 border border-blue-200';
            break;
        'primary':
        default:
            $classes .= 'bg-indigo-50 text-indigo-700 border border-indigo-200';
            break;
    }
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
