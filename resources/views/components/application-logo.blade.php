@props(['iconOnly' => false])

@php
    $src = $iconOnly ? asset('images/logo-icon.png') : asset('images/logo.png');
    $hasHeight = preg_match('/\bh-\d+/', $attributes->get('class', ''));
    $defaultClasses = ($hasHeight ? '' : 'h-9 sm:h-10 ') . 'w-auto object-contain';
@endphp

<img src="{{ $src }}" alt="{{ config('app.name', 'LYThin Store') }}" {{ $attributes->merge(['class' => $defaultClasses]) }}>
