@props([
    'size' => 'md',
    'subtitle' => 'MOTORS',
])

@php
    $iconClasses = match ($size) {
        'sm' => 'w-7 h-7',
        'lg' => 'w-10 h-10 sm:w-11 sm:h-11',
        default => 'w-8 h-8 sm:w-9 sm:h-9',
    };

    $titleClasses = match ($size) {
        'sm' => 'text-sm tracking-[0.16em]',
        'lg' => 'text-lg sm:text-xl tracking-[0.18em]',
        default => 'text-sm sm:text-base tracking-[0.17em]',
    };

    $subClasses = match ($size) {
        'sm' => 'text-[9px] tracking-[0.28em]',
        'lg' => 'text-[10px] sm:text-[11px] tracking-[0.32em]',
        default => 'text-[9px] sm:text-[10px] tracking-[0.3em]',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 sm:gap-3 select-none group']) }}>
    <svg class="{{ $iconClasses }} shrink-0 transition-transform duration-300 group-hover:scale-[1.03]" viewBox="0 0 40 40" fill="none" aria-hidden="true">
        <polygon
            points="12.5,3 27.5,3 37,12.5 37,27.5 27.5,37 12.5,37 3,27.5 3,12.5"
            class="fill-surface-container-low/90 stroke-outline-variant group-hover:stroke-metallic-start transition-colors duration-300"
            stroke-width="1.35" />
        <polygon
            points="14,6.5 26,6.5 33.5,14 33.5,26 26,33.5 14,33.5 6.5,26 6.5,14"
            class="stroke-metallic-start/45"
            stroke-width="0.9" />
        <path
            d="M14 13.5H26.5M14 20H23.5M14 26.5H26.5M14 13.5V26.5"
            class="stroke-primary"
            stroke-width="2.1"
            stroke-linecap="square" />
        <rect x="25.4" y="18.7" width="2.6" height="2.6" transform="rotate(45 26.7 20)" class="fill-metallic-start" />
    </svg>

    <span class="flex flex-col leading-none text-left">
        <span class="font-headline {{ $titleClasses }} font-bold uppercase text-primary">
            Elegance
        </span>
        <span class="font-mono {{ $subClasses }} font-semibold uppercase text-metallic-start mt-1">
            {{ $subtitle }}
        </span>
    </span>
</span>
