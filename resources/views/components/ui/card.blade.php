@props([
    'title' => '',
    'subtitle' => ''
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden']) }}>
    @if($title || $subtitle || isset($header))
        <div class="px-6 py-5 border-b border-slate-100">
            @if(isset($header))
                {{ $header }}
            @else
                <h3 class="text-lg font-bold text-slate-900 leading-6">{{ $title }}</h3>
                @if($subtitle)
                    <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
                @endif
            @endif
        </div>
    @endif
    
    <div class="p-6">
        {{ $slot }}
    </div>
</div>
