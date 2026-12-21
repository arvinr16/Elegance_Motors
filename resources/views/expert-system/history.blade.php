@extends('layouts.front')
@section('title', 'Consultation History | Elegance Motors')

@section('content')
<main class="relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-4">
        <a href="{{ route('es.landing') }}" class="inline-flex items-center gap-2 font-label-sm text-xs text-outline hover:text-primary transition-colors uppercase tracking-wider">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Back to Car Advisor</span>
        </a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8" data-reveal>
        <div>
            <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">Consultation Archive</span>
            <h1 class="font-headline-md text-2xl sm:text-4xl font-bold text-primary">Vehicle Consultation History</h1>
            <p class="text-sm text-on-surface-variant mt-1">Revisit any of your previous showroom vehicle recommendations.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('es.landing') }}" class="px-5 py-3 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary font-label-sm text-xs uppercase tracking-wider font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Back</span>
            </a>
            <a href="{{ route('es.reset') }}" class="metallic-cta px-6 py-3 rounded-lg font-label-sm text-xs uppercase tracking-wider font-bold text-white text-center inline-flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">add</span>
                <span>New Consultation</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-green-400 text-sm flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="glass-panel rounded-2xl p-5 sm:p-6 mb-6" data-reveal>
        <form method="GET" action="{{ route('es.history') }}" class="flex flex-col md:flex-row gap-4 md:items-end">
            <div class="flex-1">
                <label for="q" class="font-label-sm text-[11px] text-outline uppercase block mb-1.5">
                    Search Session Code / Client Name
                </label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    placeholder="e.g. EM-2026... or Alexander"
                    value="{{ $search }}"
                    class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-2.5 px-3.5 text-sm">
            </div>
            <div class="w-full md:w-64">
                <label for="type" class="font-label-sm text-[11px] text-outline uppercase block mb-1.5">
                    Filter Recommended Segment
                </label>
                <select name="type" id="type"
                    class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-2.5 px-3.5 text-sm">
                    <option value="">All Vehicle Segments</option>
                    @foreach($carTypes as $type)
                        <option value="{{ $type->slug }}" {{ $carTypeSlug === $type->slug ? 'selected' : '' }}>
                            {{ $type->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2.5">
                <button type="submit" class="metallic-cta px-6 py-2.5 rounded-lg font-label-sm text-xs uppercase font-bold text-white">
                    Filter
                </button>
                @if($search !== '' || $carTypeSlug !== '')
                    <a href="{{ route('es.history') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant hover:bg-surface-container-high font-label-sm text-xs uppercase font-bold text-primary transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="glass-panel rounded-2xl overflow-hidden" data-reveal>
        @if($consultations->isEmpty())
            <div class="p-12 sm:p-16 text-center">
                <span class="material-symbols-outlined text-5xl text-outline mb-3 block">manage_search</span>
                <h3 class="font-headline-md text-xl font-bold text-primary mb-2">No Consultation Records Yet</h3>
                <p class="text-sm text-on-surface-variant mb-6 max-w-md mx-auto">
                    Start your first consultation to receive tailored showroom vehicle recommendations.
                </p>
                <a href="{{ route('es.reset') }}" class="metallic-cta px-7 py-3.5 rounded-lg font-label-sm text-xs uppercase tracking-widest font-bold text-white inline-block">
                    Start Consultation
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[780px]">
                    <thead>
                        <tr class="bg-surface-container-high/60 border-b border-outline-variant/30 font-label-sm text-[11px] uppercase text-outline">
                            <th class="py-3.5 px-4">Session Code</th>
                            <th class="py-3.5 px-4">Client</th>
                            <th class="py-3.5 px-4">Selected Preferences</th>
                            <th class="py-3.5 px-4">Primary Match</th>
                            <th class="py-3.5 px-4">Match Score</th>
                            <th class="py-3.5 px-4">Date</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/20 text-sm">
                        @foreach($consultations as $item)
                            @php
                                $clientLabel = in_array(mb_strtolower(trim((string) $item->customer_name)), ['pelanggan showroom', ''])
                                    ? 'Showroom Guest'
                                    : $item->customer_name;
                            @endphp
                            <tr class="hover:bg-surface-container/40 transition-colors">
                                <td class="py-4 px-4 font-label-sm text-xs font-bold text-primary whitespace-nowrap">
                                    {{ $item->session_code }}
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-semibold text-primary">{{ $clientLabel }}</div>
                                    @if($item->customer_phone)
                                        <div class="font-label-sm text-[11px] text-outline">{{ $item->customer_phone }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 max-w-[260px]">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($item->answers as $ans)
                                            <span class="font-label-sm text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-on-surface-variant">
                                                {{ $ans->fact->display_label }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-4 px-4 font-semibold text-primary whitespace-nowrap">
                                    {{ $item->topCarType?->display_name ?? '—' }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="font-label-sm text-xs font-bold px-2.5 py-1 rounded-full {{ $item->top_cf_percentage > 0 ? 'bg-metallic-start/15 text-metallic-start border border-metallic-start/25' : 'bg-surface-container-high text-outline' }}">
                                        {{ number_format($item->top_cf_percentage, 1) }}%
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-label-sm text-xs text-outline whitespace-nowrap">
                                    {{ $item->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('es.result', $item->session_code) }}"
                                           class="px-3 py-1.5 rounded-lg bg-surface-container-high hover:bg-metallic-start hover:text-white text-primary font-label-sm text-xs font-bold transition-colors">
                                            View
                                        </a>
                                        <form action="{{ route('es.history.destroy', $item->session_code) }}" method="POST"
                                              onsubmit="return confirm('Delete consultation record {{ $item->session_code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-600 dark:text-red-400 font-label-sm text-xs font-bold transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($consultations->hasPages())
                <div class="p-4 border-t border-outline-variant/20 flex justify-center overflow-x-auto [&_a]:text-on-surface-variant [&_span]:text-on-surface-variant">
                    {{ $consultations->links() }}
                </div>
            @endif
        @endif
    </div>
</main>
@endsection
