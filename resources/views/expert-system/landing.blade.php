@extends('layouts.front')
@section('title', 'Car Advisor | Elegance Motors')

@section('content')
<main class="relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 lg:pb-section-gap">
    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto mb-16 md:mb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7" data-reveal>
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-surface-container-high border border-outline-variant/60 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-metallic-start animate-pulse"></span>
                    <span class="font-label-sm text-[11px] sm:text-label-sm text-on-surface-variant uppercase">
                        Personal Car Advisor &bull; Showroom Matchmaker
                    </span>
                </div>

                <h1 class="font-display-lg text-3xl sm:text-5xl lg:text-[58px] font-extrabold tracking-tight text-primary leading-[1.1] mb-5">
                    Find the <span class="text-metallic-start">Right Vehicle</span> Tailored to Your Profile.
                </h1>

                <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant max-w-2xl mb-8 leading-relaxed">
                    Answer five brief questions covering your budget, passenger capacity, driving purpose, and fuel priorities. Our consultation service evaluates segment compatibility and recommends available vehicles from our showroom floor.
                </p>

                <div class="flex flex-col sm:flex-row gap-3.5 sm:gap-4 mb-10">
                    <a href="{{ route('es.reset') }}" class="metallic-cta px-8 sm:px-10 py-4 rounded-lg font-label-sm text-label-sm uppercase tracking-widest text-white font-bold text-center inline-flex items-center justify-center gap-2">
                        <span>Start Consultation</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                    <a href="{{ route('es.history') }}" class="px-7 sm:px-8 py-4 rounded-lg border border-outline-variant hover:bg-surface-container-high transition-colors font-label-sm text-label-sm uppercase tracking-widest text-primary font-bold text-center inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">history</span>
                        <span>Consultation History</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                    <div class="glass-panel rounded-xl p-4">
                        <div class="font-headline-md text-2xl font-bold text-primary">{{ $carTypes->count() }}</div>
                        <div class="font-label-sm text-[10px] uppercase text-outline mt-1">Vehicle Segments</div>
                    </div>
                    <div class="glass-panel rounded-xl p-4">
                        <div class="font-headline-md text-2xl font-bold text-metallic-start">{{ $totalCars }}</div>
                        <div class="font-label-sm text-[10px] uppercase text-outline mt-1">Available Units</div>
                    </div>
                    <div class="glass-panel rounded-xl p-4">
                        <div class="font-headline-md text-2xl font-bold text-primary">100%</div>
                        <div class="font-label-sm text-[10px] uppercase text-outline mt-1">Curated Stock</div>
                    </div>
                    <div class="glass-panel rounded-xl p-4">
                        <div class="font-headline-md text-2xl font-bold text-primary">5 Steps</div>
                        <div class="font-label-sm text-[10px] uppercase text-outline mt-1">Quick &amp; Objective</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5" data-reveal data-reveal-delay="100">
                <div class="tilt-card glass-card rounded-2xl overflow-hidden border border-outline-variant/30 p-5 sm:p-6">
                    <div class="relative rounded-xl overflow-hidden aspect-[16/10] mb-5">
                        <img
                            src="{{ $featuredCar ? $featuredCar->primary_image_url : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1000&q=80' }}"
                            alt="Elegance Motors Showroom"
                            class="tilt-media w-full h-full object-cover">
                        <div class="absolute top-3 left-3 bg-black/65 backdrop-blur-md text-white font-label-sm text-[11px] uppercase px-3 py-1 rounded-lg">
                            Elegance Personal Advisor
                        </div>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-headline-md text-lg sm:text-xl font-bold text-primary">Primary &amp; Alternative Matches</h3>
                            <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
                                Directly connected to active inventory in the Elegance Motors catalog for immediate test-drive booking.
                            </p>
                        </div>
                        <span class="shrink-0 bg-metallic-start/15 text-metallic-start border border-metallic-start/30 font-label-sm text-xs font-bold px-3 py-1.5 rounded-lg">
                            Tailored
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto mb-16 md:mb-24">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14" data-reveal>
            <span class="font-label-sm text-label-sm text-metallic-start uppercase tracking-[0.2em]">Why Use Car Advisor?</span>
            <h2 class="font-headline-xl text-2xl sm:text-4xl font-bold text-primary mt-3 mb-3">Clear, Well-Matched Vehicle Selection</h2>
            <p class="text-sm sm:text-body-md text-on-surface-variant">
                Compare vehicle segments objectively before scheduling your private showroom visit.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-gutter">
            <div class="tilt-card glass-panel rounded-xl p-6 sm:p-8" data-reveal>
                <span class="inline-block font-label-sm text-[11px] uppercase tracking-wider px-3 py-1 rounded-full bg-metallic-start/10 text-metallic-start border border-metallic-start/20 mb-4">
                    01 &bull; Personalized Profile
                </span>
                <h3 class="font-headline-md text-xl font-bold text-primary mb-2.5">Adapts to Your Priorities</h3>
                <p class="text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                    Select multiple driving purposes and set how strongly each requirement applies to your daily routine.
                </p>
            </div>

            <div class="tilt-card glass-panel rounded-xl p-6 sm:p-8" data-reveal data-reveal-delay="80">
                <span class="inline-block font-label-sm text-[11px] uppercase tracking-wider px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20 mb-4">
                    02 &bull; Transparent Comparison
                </span>
                <h3 class="font-headline-md text-xl font-bold text-primary mb-2.5">Primary &amp; Alternative Options</h3>
                <p class="text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                    Alongside your top vehicle match, you also receive ranked alternative segments with clear compatibility scores.
                </p>
            </div>

            <div class="tilt-card glass-panel rounded-xl p-6 sm:p-8" data-reveal data-reveal-delay="160">
                <span class="inline-block font-label-sm text-[11px] uppercase tracking-wider px-3 py-1 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 mb-4">
                    03 &bull; Live Showroom Stock
                </span>
                <h3 class="font-headline-md text-xl font-bold text-primary mb-2.5">Linked to Active Inventory</h3>
                <p class="text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                    Results immediately highlight available vehicles at Elegance Motors complete with specifications and detail pages.
                </p>
            </div>
        </div>
    </section>

    <section class="py-16 md:py-20 bg-surface-container-low/85 border-y border-outline-variant/30 dark:border-white/5 mb-16 md:mb-24">
        <div class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 md:mb-12" data-reveal>
                <div>
                    <span class="font-label-sm text-label-sm text-metallic-start uppercase tracking-[0.2em]">Showroom Segments</span>
                    <h2 class="font-headline-xl text-2xl sm:text-4xl font-bold text-primary mt-2">Vehicle Categories at Elegance Motors</h2>
                </div>
                <a href="{{ route('cars.index') }}" class="font-label-sm text-xs text-metallic-start inline-flex items-center gap-2 hover:gap-3 transition-all uppercase">
                    Browse Full Inventory
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5">
                @foreach($carTypes as $type)
                    <div class="tilt-card glass-panel rounded-xl p-5 flex flex-col justify-between hover:border-metallic-start/40" data-reveal data-reveal-delay="{{ $loop->index * 60 }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="w-8 h-8 rounded-lg bg-surface-container-high text-metallic-start inline-flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[18px]">directions_car</span>
                                </span>
                                <span class="font-label-sm text-[11px] px-2.5 py-1 rounded-full bg-metallic-start/10 text-metallic-start font-bold">
                                    {{ $type->available_cars_count }} {{ $type->available_cars_count === 1 ? 'Unit' : 'Units' }}
                                </span>
                            </div>
                            <h3 class="font-headline-md text-lg font-bold text-primary mb-2">{{ $type->display_name }}</h3>
                            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-4">{{ $type->display_characteristics }}</p>
                        </div>
                        <div class="pt-3 border-t border-outline-variant/25 font-label-sm text-[10px] uppercase tracking-wider text-outline">
                            Available in Showroom
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12" data-reveal>
            <span class="font-label-sm text-label-sm text-metallic-start uppercase tracking-[0.2em]">Consultation Flow</span>
            <h2 class="font-headline-xl text-2xl sm:text-4xl font-bold text-primary mt-2">Five Simple Steps to Your Ideal Car</h2>
        </div>

        @php
            $flowSteps = [
                ['num' => '01', 'icon' => 'payments', 'title' => 'Budget', 'desc' => 'Choose your comfortable purchase budget range.'],
                ['num' => '02', 'icon' => 'groups', 'title' => 'Passengers', 'desc' => 'Select the cabin seating capacity you need.'],
                ['num' => '03', 'icon' => 'route', 'title' => 'Purpose', 'desc' => 'Pick one or more primary driving scenarios.'],
                ['num' => '04', 'icon' => 'local_gas_station', 'title' => 'Efficiency', 'desc' => 'Indicate whether fuel economy is a key priority.'],
                ['num' => '05', 'icon' => 'verified', 'title' => 'Match', 'desc' => 'Review your choices and explore matching showroom units.'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5 mb-10">
            @foreach($flowSteps as $item)
                <div data-reveal data-reveal-delay="{{ $loop->index * 60 }}" class="h-full">
                    <div class="tilt-card glass-card rounded-2xl p-5 border border-outline-variant/30 text-center h-full">
                        <div class="w-11 h-11 mx-auto rounded-full bg-metallic-start/10 border border-metallic-start/25 flex items-center justify-center text-metallic-start mb-3">
                            <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                        </div>
                        <div class="font-label-sm text-[10px] text-outline uppercase tracking-widest mb-1">Step {{ $item['num'] }}</div>
                        <h3 class="font-headline-md text-base font-bold text-primary mb-1.5">{{ $item['title'] }}</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center" data-reveal>
            <a href="{{ route('es.reset') }}" class="metallic-cta w-full sm:w-auto px-10 py-4 rounded-lg font-label-sm text-label-sm uppercase tracking-widest text-white font-bold inline-flex items-center justify-center gap-2">
                <span>Start Vehicle Consultation</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    </section>
</main>
@endsection
