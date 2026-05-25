@props([
    'type' => 'success',
    'message' => ''
])

@php
    $classes = 'p-4 rounded-xl border flex items-start space-x-3 mb-6 transition-all duration-300 ';
    
    switch ($type) {
        'error':
        'danger':
            $classes .= 'bg-rose-50 text-rose-800 border-rose-200';
            $icon = '<svg class="w-5 h-5 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            break;
        'warning':
            $classes .= 'bg-amber-50 text-amber-800 border-amber-200';
            $icon = '<svg class="w-5 h-5 text-amber-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>';
            break;
        'success':
        default:
            $classes .= 'bg-emerald-50 text-emerald-800 border-emerald-200';
            $icon = '<svg class="w-5 h-5 text-emerald-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            break;
    }
@endphp

@if($message || $slot->isNotEmpty())
    <div {{ $attributes->merge(['class' => $classes]) }} role="alert">
        <div class="flex-shrink-0">
            {!! $icon !!}
        </div>
        <div class="flex-1 text-sm font-medium">
            {{ $message ?: $slot }}
        </div>
    </div>
@endif
