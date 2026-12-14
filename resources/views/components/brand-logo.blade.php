@props([
    'variant' => 'dark',
    'showSubtitle' => false,
])

@php
    $isLight = $variant === 'light';
    $textColor = $isLight ? 'text-white' : 'text-[#003A3E]';
    $subColor = $isLight ? 'text-[#DBE4E5]' : 'text-[#404849]';
    $boxFill = $isLight ? '#FFFFFF' : '#003A3E';
    $lineStroke = $isLight ? '#003A3E' : '#FFFFFF';
    $dotFill = $isLight ? '#0F5257' : '#96D0D6';
@endphp

<span class="inline-flex items-center gap-2.5">
    <svg width="30" height="30" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="shrink-0">
        <rect x="1" y="1" width="30" height="30" rx="8" fill="{{ $boxFill }}" />
        <path d="M9 11H23M9 16H17.5M9 21H14" stroke="{{ $lineStroke }}" stroke-width="2.2" stroke-linecap="round" />
        <circle cx="21.25" cy="20.75" r="2.75" fill="{{ $dotFill }}" />
    </svg>
    <span class="flex flex-col leading-none">
        <span class="font-headline text-lg font-bold tracking-tight {{ $textColor }}">Pajak.In</span>
        @if ($showSubtitle)
            <span class="mt-0.5 text-[11px] font-medium {{ $subColor }}">Portal Pajak Kendaraan</span>
        @endif
    </span>
</span>
