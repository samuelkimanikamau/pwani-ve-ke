@props([
    'color' => 'teal',
])

@php
    $colors = [
        'teal' => 'bg-pwani-50 text-pwani-700 border-pwani-200',
        'blue' => 'bg-blue-50 text-blue-700 border-blue-200',
        'amber' => 'bg-amber-50 text-amber-700 border-amber-200',
        'green' => 'bg-green-50 text-green-700 border-green-200',
        'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
        'rose' => 'bg-rose-50 text-rose-700 border-rose-200',
        'slate' => 'bg-slate-100 text-slate-700 border-slate-200',
    ];
    $colorClasses = $colors[$color] ?? $colors['teal'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border $colorClasses"]) }}>
    {{ $slot }}
</span>
