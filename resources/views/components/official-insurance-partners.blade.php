@if(!empty($officialPartners))
<section class="relative z-10 py-16 md:py-24 px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 md:mb-14" data-reveal>
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-metallic-start/10 border border-metallic-start/25 mb-3">
                <span class="material-symbols-outlined text-[15px] text-metallic-start">verified_user</span>
                <span class="font-label-sm text-[11px] uppercase tracking-widest text-metallic-start">Perlindungan Purna Jual</span>
            </div>
            <h2 class="font-headline-xl text-2xl sm:text-4xl font-bold text-primary">
                Mitra Resmi Asuransi Kendaraan
            </h2>
            <p class="text-sm sm:text-body-md text-on-surface-variant max-w-2xl mt-2">
                Perusahaan asuransi umum terdaftar &amp; diawasi OJK yang telah dikurasi secara objektif oleh manajemen Elegance Motors untuk menjamin kecepatan klaim dan perlindungan terbaik kendaraan Anda.
            </p>
        </div>
        <a href="{{ route('contact.index') }}" class="font-label-sm text-xs text-metallic-start uppercase inline-flex items-center gap-2 hover:gap-3 transition-all shrink-0">
            <span>Konsultasi Polis &amp; Proteksi</span>
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($officialPartners as $partner)
            <div data-reveal data-reveal-delay="{{ ($loop->index % 3) * 80 }}" class="h-full">
                <div class="tilt-card glass-card rounded-2xl p-6 border border-outline-variant/30 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <span class="inline-flex items-center gap-1 font-label-sm text-[10px] uppercase px-2.5 py-1 rounded-full bg-metallic-start text-white font-bold">
                                <span class="material-symbols-outlined text-[13px]">star</span>
                                Mitra Resmi
                            </span>
                            @if($partner['ojk_verified'])
                                <span class="inline-flex items-center gap-1 font-label-sm text-[10px] uppercase px-2.5 py-1 rounded-full bg-sky-500/15 text-sky-600 dark:text-sky-400 border border-sky-500/25 font-bold">
                                    <span class="material-symbols-outlined text-[13px]">verified</span>
                                    Terdaftar OJK
                                </span>
                            @endif
                        </div>

                        <h3 class="font-headline-md text-xl font-bold text-primary mb-2">
                            {{ $partner['name'] }}
                        </h3>

                        @if(!empty($partner['description']))
                            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-5">
                                {{ $partner['description'] }}
                            </p>
                        @endif
                    </div>

                    @if(!empty($partner['service_highlights']))
                        <div class="pt-4 border-t border-outline-variant/30 space-y-2.5">
                            @foreach($partner['service_highlights'] as $hl)
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="text-outline truncate">{{ $hl['criterion'] }}</span>
                                    <span class="font-label-sm text-[11px] font-semibold text-primary shrink-0">
                                        {{ $hl['label'] ?? ($hl['rating'] . '/5') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
