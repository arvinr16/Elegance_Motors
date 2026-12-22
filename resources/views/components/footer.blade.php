<footer
    class="relative z-10 w-full py-16 md:py-24 lg:py-section-gap bg-surface-container-lowest dark:bg-black border-t border-outline-variant/40 dark:border-white/5 rounded-tl-[48px] md:rounded-tl-[100px] shadow-[0_-10px_30px_rgba(15,23,42,0.04)] dark:shadow-none transition-colors">
    <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-gutter px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
        <div class="col-span-1">
            <div class="mb-4 sm:mb-6">
                <a href="{{ url('/') }}" aria-label="Beranda Elegance Motors">
                    <x-brand-logo size="lg" />
                </a>
            </div>
            <p class="font-body-md text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                Destinasi utama untuk koleksi kendaraan pilihan dan layanan otomotif terbaik di Indonesia. Kualitas terkurasi, transparansi penuh, dan kepemilikan terpercaya.
            </p>
        </div>
        <div class="flex flex-col gap-3 sm:gap-4">
            <h4 class="font-label-sm text-label-sm font-bold text-primary uppercase tracking-widest mb-1">
                Showroom
            </h4>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="{{ route('contact.index') }}">Showroom Pusat: Jl. Magelang KM 5,5, Yogyakarta</a>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="{{ route('contact.index') }}">Cabang: Jl. Ring Road Utara No. 88, Yogyakarta</a>
        </div>
        <div class="flex flex-col gap-3 sm:gap-4">
            <h4 class="font-label-sm text-label-sm font-bold text-primary uppercase tracking-widest mb-1">
                Layanan Konsierge
            </h4>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="tel:+622745550123">Telepon: +62 274 555 0123</a>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors break-all"
                href="mailto:concierge@elegance-motors.id">Email: concierge@elegance-motors.id</a>
        </div>
        <div class="flex flex-col gap-3 sm:gap-4">
            <h4 class="font-label-sm text-label-sm font-bold text-primary uppercase tracking-widest mb-1">
                Perusahaan
            </h4>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="{{ route('pages.show', 'about-us') }}">Tentang Kami</a>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="{{ route('pages.show', 'privacy-policy') }}">Kebijakan Privasi</a>
            <div class="mt-2 sm:mt-4 font-body-md text-xs sm:text-sm text-on-surface-variant opacity-60">
                &copy; {{ date('Y') }} Elegance Motors Indonesia. Hak cipta dilindungi.
            </div>
        </div>
    </div>
</footer>
