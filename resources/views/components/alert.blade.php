
@props([
    'type' => 'success'
])

@php
    $styles = [
        'success' => 'border-green-200 bg-green-50 text-green-800',
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-yellow-200 bg-yellow-50 text-yellow-800',
        'info' => 'border-blue-200 bg-blue-50 text-blue-800',
    ];

    $style = $styles[$type] ?? $styles['info'];
@endphp

@if($slot->isNotEmpty())
    <div class="mb-6 rounded-lg border px-4 py-3 text-sm {{ $style }}" role="alert">
        {{ $slot }}
    </div>
@endif
