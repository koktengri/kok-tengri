@props(['name'])
<svg {{ $attributes->class(['i']) }} viewBox="0 0 24 24" aria-hidden="true" focusable="false">{!! \App\Support\Icons::PATHS[$name] !!}</svg>