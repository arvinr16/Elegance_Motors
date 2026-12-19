@php
    $steps = [
        1 => ['num' => '01', 'label' => 'Budget'],
        2 => ['num' => '02', 'label' => 'Penumpang'],
        3 => ['num' => '03', 'label' => 'Tujuan'],
        4 => ['num' => '04', 'label' => 'Prioritas'],
        5 => ['num' => '05', 'label' => 'Review'],
    ];
@endphp

<div class="glass-panel rounded-2xl p-5 sm:p-6 mb-6" data-reveal>
    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
        <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest">
            Langkah {{ $currentStep }} dari 5 — {{ $stepTitle ?? '' }}
        </span>
        <span class="font-label-sm text-sm font-bold text-primary">{{ $progress }}%</span>
    </div>

    <div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden mb-4"
         role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
        <div class="h-full rounded-full transition-all duration-500"
             style="width: {{ $progress }}%; background: var(--metallic-gradient);"></div>
    </div>

    <div class="grid grid-cols-5 gap-1.5 sm:gap-2.5">
        @foreach($steps as $num => $step)
            @php
                $isDone = $num < $currentStep;
                $isActive = $num === $currentStep;
            @endphp
            <div class="rounded-lg px-2 py-2 text-center border transition-colors
                {{ $isActive
                    ? 'bg-metallic-start/15 border-metallic-start text-metallic-start font-bold'
                    : ($isDone
                        ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-600 dark:text-emerald-400 font-semibold'
                        : 'bg-surface-container/60 border-outline-variant/30 text-outline') }}">
                <div class="font-label-sm text-[10px] uppercase">{{ $isDone ? '✓' : $step['num'] }}</div>
                <div class="text-[11px] sm:text-xs truncate mt-0.5">{{ $step['label'] }}</div>
            </div>
        @endforeach
    </div>
</div>
