@props(['title', 'value', 'description', 'icon', 'color' => 'blue'])

@php
    $colors = [
        'blue' => 'bg-blue-100 text-blue-700',
        'green' => 'bg-green-100 text-green-700',
        'orange' => 'bg-orange-100 text-orange-700',
        'red' => 'bg-red-100 text-red-700',
    ];

    $style = $colors[$color] ?? $colors['blue'];
@endphp

<div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

    <div class="flex items-center justify-between">

        <div>
            <p class="text-sm font-medium text-slate-500">
                {{ $title }}
            </p>

            <h3 class="mt-3 text-3xl font-bold text-slate-800">
                {{ $value }}
            </h3>
        </div>

        <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $style }}">
            <span class="text-2xl">{{ $icon }}</span>
        </div>

    </div>

    <p class="mt-4 text-xs text-slate-500">
        {{ $description }}
    </p>

</div>
