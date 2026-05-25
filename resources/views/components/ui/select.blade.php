@props([
    'disabled' => false,
    'label' => '',
    'name' => '',
    'error' => ''
])

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ $label }}</label>
    @endif
    
    <select 
        name="{{ $name }}" 
        id="{{ $name }}" 
        {{ $disabled ? 'disabled' : '' }} 
        {{ $attributes->merge(['class' => 'w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 disabled:bg-slate-50 disabled:text-slate-500']) }}
    >
        {{ $slot }}
    </select>

    @if($error)
        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $error }}</p>
    @endif
</div>
