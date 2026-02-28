@props([
    'type' => 'info',
    'title' => null,
])

@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200',
        'error' => 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200',
        'info' => 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-500/30 dark:bg-sky-500/10 dark:text-sky-200',
    ];
    $classes = $styles[$type] ?? $styles['info'];
@endphp

<div {{ $attributes->merge(['class' => "mb-6 rounded-lg border px-4 py-3 text-sm {$classes}"]) }}>
    @if ($title)
        <div class="mb-1 font-semibold">{{ $title }}</div>
    @endif
    <div>{{ $slot }}</div>
</div>
