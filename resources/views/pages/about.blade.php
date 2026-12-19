@extends('layouts.front')
@section('content')
<main class="relative z-10 pt-16 sm:pt-20">
    <!-- Hero Section -->
    <section
        class="relative min-h-[75vh] sm:min-h-[85vh] py-20 flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div
                class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/55 to-surface-dim z-10"></div>
            <img
                class="w-full h-full object-cover opacity-75 dark:opacity-50"
                alt="Elegance Motors Showroom"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAF9oH-Sc0ABhNrfAgPuCvpCCfrvydvAkdeVEznuVNEeeEi2fCWam-iXY7sK6oQRk_yu5dwpZvdUZmstRuI_pAf63I2SFwXddV7a2kSPYc_YjEmICw1ss5mKZFtR7IZh8ZdsRNOtruFeEGlCNnO1x2BRiZDDKTOYJrs4zfuRtcGeeOfkveAOqK55VauVZt4SCePz6LCdn1bPrz_N8k53lvdLZ15BWFTijp48NSKceAu0qzE3GVFHgN-TmdM8gtbeS4PH1E836ZU7ge5" />
        </div>
        <div
            class="relative z-20 px-5 sm:px-8 lg:px-margin-desktop max-w-container-max w-full text-center" data-reveal>
            <div
                class="inline-block px-4 py-1 bg-surface-container-high border border-outline-variant/30 text-label-sm font-label-sm uppercase tracking-[0.3em] mb-5 sm:mb-6 text-primary rounded-full">
                Est. 1999
            </div>
            <h1
                class="font-display-lg text-4xl sm:text-5xl lg:text-display-lg font-extrabold text-white mb-5 sm:mb-6 text-glow leading-tight">
                THE APEX OF<br /><span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-metallic-start to-primary">AUTOMOTIVE LEGACY</span>
            </h1>
            <p
                class="font-body-lg text-base sm:text-body-lg text-zinc-200 max-w-2xl mx-auto mb-8 sm:mb-10">
                Redefining luxury through precision engineering and an unwavering
                commitment to the Indonesian automotive landscape for over two
                decades.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 sm:gap-6">
                <a href="#heritage"
                    class="metallic-cta px-8 sm:px-10 py-4 text-white font-bold uppercase tracking-widest text-label-sm rounded-lg text-center">
                    Our Heritage
                </a>
                <a href="{{ route('cars.index') }}"
                    class="border border-white/60 px-8 sm:px-10 py-4 text-white font-bold uppercase tracking-widest text-label-sm rounded-lg hover:bg-white/10 transition-colors text-center">
                    The Collection
                </a>
            </div>
        </div>
    </section>

    <!-- History Bento Grid -->
    <section id="heritage"
        class="py-16 md:py-24 lg:py-section-gap px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
        <div class="grid grid-cols-12 gap-6 lg:gap-gutter">
            <div class="col-span-12 lg:col-span-8" data-reveal>
                <div
                    class="tilt-card glass-panel p-6 sm:p-10 rounded-xl sheen-effect relative overflow-hidden group h-full">
                    <span
                        class="font-label-sm text-label-sm text-metallic-start tracking-widest uppercase mb-4 block">Our Origin</span>
                    <h2 class="font-headline-xl text-2xl sm:text-4xl lg:text-headline-xl font-bold text-primary mb-5 sm:mb-6 leading-tight">
                        Since 1999, Elegance Motors has been the cornerstone of luxury
                        mobility in Jakarta.
                    </h2>
                    <p
                        class="font-body-lg text-base sm:text-body-lg text-on-surface-variant mb-8 leading-relaxed">
                        Starting as a specialized boutique for discerning collectors, we
                        have grown into Indonesia's premier destination for
                        high-performance Japanese automotive excellence. Our journey is
                        defined by a singular obsession: the perfect synergy between
                        machine and driver.
                    </p>
                    <div
                        class="grid grid-cols-2 gap-6 sm:gap-8 pt-6 sm:pt-8 border-t border-outline-variant/20">
                        <div>
                            <div
                                class="text-4xl sm:text-5xl lg:text-display-lg text-metallic-start font-bold leading-none mb-2">
                                25+
                            </div>
                            <div
                                class="font-label-sm text-[11px] sm:text-label-sm uppercase tracking-wider text-on-surface-variant">
                                Years Excellence
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-4xl sm:text-5xl lg:text-display-lg text-primary font-bold leading-none mb-2">
                                15k+
                            </div>
                            <div
                                class="font-label-sm text-[11px] sm:text-label-sm uppercase tracking-wider text-on-surface-variant">
                                Vehicles Delivered
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-span-12 lg:col-span-4" data-reveal data-reveal-delay="80">
                <div
                    class="tilt-card h-full glass-panel overflow-hidden rounded-xl border border-outline-variant/30 flex flex-col">
                    <img
                        class="h-56 sm:h-64 w-full object-cover"
                        loading="lazy"
                        alt="Vintage Japanese luxury sports car"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAd1rRbjNsG3xbkzf6fpXwQPGJMpXykaa0DhgOGXTgL1Pcbn_uwfthg20CEK6IOb6jJ0JPT4jt2dnlXh2liQNLzTQcMaixhKHzsbIiJL8Zqh4m27ikYAqtGmcPaxs7XqMTOBMPL0sXdpJp-PSjxGPCvIbf-NMbVc3AqoC5CGHcZecyyQdQ_lGM5Lad-lkwUEfQu6wn3gXfCnAet-7nlhiNxLwwfspbuh8R7WuapVmyuEjGxq-duDE1-sT_7IDrvN1ixyWeOhHJsCrAU" />
                    <div class="p-6 sm:p-8 flex-grow flex flex-col justify-center">
                        <h3 class="font-headline-md text-2xl sm:text-headline-md font-semibold text-primary mb-3 sm:mb-4">
                            The Mission
                        </h3>
                        <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                            To curate the finest selections from Honda, Toyota, Daihatsu,
                            and Mitsubishi, ensuring every vehicle meets the highest
                            standard of mechanical perfection.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Strategic Vision Section -->
            <div class="col-span-12 md:col-span-5 lg:col-span-4" data-reveal>
                <div
                    class="tilt-card glass-panel p-6 sm:p-8 rounded-xl h-full flex flex-col justify-between hover:border-metallic-start/30 group">
                    <div>
                        <span
                            class="material-symbols-outlined text-metallic-start text-4xl mb-5 block">workspace_premium</span>
                        <h4 class="font-headline-md text-2xl sm:text-headline-md font-semibold text-primary mb-3 sm:mb-4">
                            Premium Standards
                        </h4>
                        <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                            We don't just sell cars; we provide an entry into a lifestyle
                            of stealth wealth and unrivaled reliability.
                        </p>
                    </div>
                    <a href="{{ route('cars.index') }}"
                        class="pt-6 inline-flex items-center text-primary font-bold text-label-sm uppercase tracking-widest gap-2 group-hover:gap-3.5 transition-all">
                        View Standards
                        <span class="material-symbols-outlined">trending_flat</span>
                    </a>
                </div>
            </div>
            <div class="col-span-12 md:col-span-7 lg:col-span-8" data-reveal data-reveal-delay="80">
                <div
                    class="tilt-card relative rounded-xl overflow-hidden min-h-[260px] sm:min-h-[340px] h-full group border border-outline-variant/30">
                    <img
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        loading="lazy"
                        alt="Jakarta Flagship Showroom"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDi_G_hU6z9gXP3DfGihe9Ixu9rL7iZAzrdmWNEtWS7eetPbGKpy4vtyBTdKHAbrQCXsBcToWRQIOY1nvCSCB0tQ3K2z9Upa9RT-rnglcIkV4Va0Yxx8zIflY3Sz-qLPWXF15SxuS95tu85jOpFfJeYQgwtWCuPHeOkRBZnU4CPfLx_OY2g_YpiTNRGBRbAnMos33cnXBlaGp3fmFmU_aCuSGhS-vPfmqc41Pprsa-0t8UHjc_VcMAWZZ2jzlzKdOD1rZ6S6E9fNQwU" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent p-6 sm:p-10 flex flex-col justify-end">
                        <h4 class="font-headline-xl text-2xl sm:text-4xl lg:text-headline-xl font-bold text-white">
                            THE JAKARTA FLAGSHIP
                        </h4>
                        <p class="text-sm sm:text-base text-zinc-200 max-w-md mt-2">
                            Our showroom in the heart of Sudirman is a temple to
                            automotive engineering.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technicians Section -->
    <section
        class="bg-surface-container-low/80 py-16 md:py-24 lg:py-section-gap relative overflow-hidden border-y border-outline-variant/30 dark:border-white/5">
        <div
            class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto relative z-10">
            <div
                class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 md:mb-16 gap-6" data-reveal>
                <div class="max-w-2xl">
                    <span
                        class="font-label-sm text-label-sm text-metallic-start tracking-widest uppercase mb-3 sm:mb-4 block">The Hands of Excellence</span>
                    <h2 class="font-headline-xl text-2xl sm:text-4xl lg:text-headline-xl font-bold text-primary leading-tight">
                        MASTER TECHNICIANS &amp; PRECISION SERVICE
                    </h2>
                    <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant mt-4 leading-relaxed">
                        Every vehicle undergoes a rigorous 300-point inspection by our specialized technicians, trained directly by manufacturers to maintain peak performance.
                    </p>
                </div>
                <a href="{{ route('contact.index') }}"
                    class="border border-outline px-8 py-3.5 text-primary font-bold uppercase tracking-widest text-label-sm rounded-lg hover:bg-surface-container-high transition-colors shrink-0">
                    Book Service
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-gutter">
                <div data-reveal
                    class="tilt-card group bg-surface-container-high/80 rounded-xl p-6 sm:p-8 border border-outline-variant/30">
                    <div
                        class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-surface-container-highest flex items-center justify-center mb-5 sm:mb-6 group-hover:bg-metallic-start transition-colors">
                        <span class="material-symbols-outlined text-primary group-hover:text-white text-2xl transition-colors">precision_manufacturing</span>
                    </div>
                    <h5 class="font-headline-md text-xl sm:text-2xl font-semibold text-primary mb-2">
                        OEM Certified
                    </h5>
                    <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        Specialized training from Honda and Toyota Japan ensure your
                        vehicle operates at peak efficiency.
                    </p>
                </div>
                <div data-reveal data-reveal-delay="80"
                    class="tilt-card group bg-surface-container-high/80 rounded-xl p-6 sm:p-8 border border-outline-variant/30">
                    <div
                        class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-surface-container-highest flex items-center justify-center mb-5 sm:mb-6 group-hover:bg-metallic-start transition-colors">
                        <span class="material-symbols-outlined text-primary group-hover:text-white text-2xl transition-colors">settings_input_component</span>
                    </div>
                    <h5 class="font-headline-md text-xl sm:text-2xl font-semibold text-primary mb-2">
                        Genuine Parts
                    </h5>
                    <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        We exclusively use authentic Mitsubishi and Daihatsu components
                        to preserve vehicle integrity.
                    </p>
                </div>
                <div data-reveal data-reveal-delay="160"
                    class="tilt-card group bg-surface-container-high/80 rounded-xl p-6 sm:p-8 border border-outline-variant/30 sm:col-span-2 lg:col-span-1">
                    <div
                        class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-surface-container-highest flex items-center justify-center mb-5 sm:mb-6 group-hover:bg-metallic-start transition-colors">
                        <span class="material-symbols-outlined text-primary group-hover:text-white text-2xl transition-colors">query_stats</span>
                    </div>
                    <h5 class="font-headline-md text-xl sm:text-2xl font-semibold text-primary mb-2">
                        Advanced Diagnostics
                    </h5>
                    <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        Utilizing proprietary cloud-based diagnostic tools to predict
                        maintenance needs before they arise.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-16 md:py-24 lg:py-section-gap">
        <div
            class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto text-center mb-10 md:mb-16" data-reveal>
            <h2 class="font-headline-xl text-3xl sm:text-4xl lg:text-headline-xl font-bold text-primary">
                THE GALLERY
            </h2>
            <p class="text-sm sm:text-base text-on-surface-variant mt-3 sm:mt-4">
                A visual journey through our Jakarta and Surabaya showrooms.
            </p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
            <div class="aspect-square overflow-hidden group">
                <img
                    class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500 hover:scale-105"
                    loading="lazy"
                    alt="Engine bay close-up"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAoLh3emVc9luToW3UNrbNm-ZBH4dgYAP_xsDSuKpeEwmGpD-l3JykYHrGkcIXEcS15xiJCalbnP4kV42KG22bk_78sj1DhJ6szA6UdT3x0wvQZ-klm3tIgq7jmTjkCJroDdK-lyQRM5GZfuTqTF4To3jsLe8hiuNUdVdnUZw2CW6t9vB6iLRQPWzvMF5wzXzTzV5R_D8emu6QWgcVTSXizT3-6_UBkJAZVW0xdNLu0dcS9PPjtrD_gUMv-1f-IXmDnb1TUWmtXyxww" />
            </div>
            <div class="aspect-square overflow-hidden group">
                <img
                    class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500 hover:scale-105"
                    loading="lazy"
                    alt="Luxury SUV profile"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7mFS5s_cxx3Zk9rk-jNAbK03EdNmIr4tKUo8nezeYSbCATE1WcbFlwXf-8KWw3SbaHL85dFtA8otgaBKlHg8CX2Asc0m3TVcUBSOpcjuaFfs2_vZXof1ihscYc4r1rG2on6nZGnHoi8vIrHuJ7bw332pcU6y3p6tCR4RLSY7r6l-2tBmASW6T5ORTKkaW6jse3WsN4q2g6qnQMl3tpqpO3UkJdyaajuKmdajsLe37qdg8GQIQc5pfBlfgSlzzfm2TDCokXpzuTLj2" />
            </div>
            <div class="aspect-square overflow-hidden group">
                <img
                    class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500 hover:scale-105"
                    loading="lazy"
                    alt="Showroom lounge"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDpRpzS7CuNbG9u1SPAbaITluXJwik7K6m3U12jodNtwl3lM2kMCqeboAEAeS87nH4Mg241q3K2bGUb0aYSotkNNjuNhPxhyDJKkJsljjzsyy_UnY0FeqCei_Ath6Zwl3hg43sA38wTS6wuTyS6LRz0tQDG88rdNJElurLaB4-Pe92917j7u4kkTMQWn66LeFXkpcVexXAQPjhjKUP7xIJcEABfA1tN_RK2VNLqC_DDZ7ztPWvNUWYrEJhXLIfAmSLl6Umls-bO_fCL" />
            </div>
            <div class="aspect-square overflow-hidden group">
                <img
                    class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 transition-all duration-500 hover:scale-105"
                    loading="lazy"
                    alt="Digital dashboard"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLp2Xo3a_homp_pOtOCn2Nh36F8R8Mn90FoSJ9eP9UEKXsGa-ckRrZczQl658guvaD_TbdkjProZvtgJiRKY35dHnVzeq4LDIkxJkBm-uTNaw1REoPMql6V5jtTkHF6EkD4xx4ez7MMbQ5oJLBDzlLApk3QJEqm-UQv-JaazFwPVgWfDgp0v-RlM-W8rzgSdFmjo5lVYBSIJr4xYqGYw8SBPo8yVG6YPizLT2__lLXotwsd0Lw9lC5JMoF_0a4FbDVlleODWzP4GCV" />
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section
        class="pb-16 md:pb-24 lg:pb-section-gap px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto" data-reveal>
        <div
            class="bg-surface-container-low dark:bg-surface-container p-8 sm:p-12 lg:p-16 rounded-2xl sm:rounded-3xl border border-outline-variant/40 dark:border-outline-variant/20 shadow-sm dark:shadow-none relative overflow-hidden text-center">
            <div
                class="absolute -top-24 -right-24 w-64 h-64 bg-metallic-start/15 rounded-full blur-[90px] pointer-events-none"></div>
            <h2 class="font-headline-xl text-2xl sm:text-4xl lg:text-headline-xl font-bold text-primary mb-4 sm:mb-6 relative z-10">
                READY TO EXPERIENCE ELEGANCE?
            </h2>
            <p
                class="font-body-lg text-base sm:text-body-lg text-on-surface-variant max-w-xl mx-auto mb-8 sm:mb-10 relative z-10">
                Join our exclusive circle of owners and experience the pinnacle of
                Indonesian automotive luxury.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 sm:gap-6 relative z-10">
                <a href="{{ route('contact.index') }}"
                    class="metallic-cta px-8 sm:px-12 py-4 sm:py-5 text-white font-bold uppercase tracking-widest text-label-sm rounded-lg text-center">
                    Book A Private Consultation
                </a>
                <a href="{{ route('contact.index') }}"
                    class="border border-outline px-8 sm:px-12 py-4 sm:py-5 text-primary font-bold uppercase tracking-widest text-label-sm rounded-lg hover:bg-surface-container-high transition-colors text-center">
                    Contact Showroom
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
