<!-- Footer -->
<footer
    class="relative z-10 w-full py-16 md:py-24 lg:py-section-gap bg-surface-container-lowest dark:bg-black border-t border-outline-variant/40 dark:border-white/5 rounded-tl-[48px] md:rounded-tl-[100px] shadow-[0_-10px_30px_rgba(15,23,42,0.04)] dark:shadow-none transition-colors">
    <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-gutter px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
        <div class="col-span-1">
            <div class="font-headline-md text-2xl sm:text-headline-md font-bold text-primary mb-4 sm:mb-6">
                Elegance <span class="text-metallic-start">MOTORS</span>
            </div>
            <p class="font-body-md text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                The leading destination for premium automotive excellence in
                Indonesia. Craftsmanship, technology, and trust.
            </p>
        </div>
        <div class="flex flex-col gap-3 sm:gap-4">
            <h4 class="font-label-sm text-label-sm font-bold text-primary uppercase tracking-widest mb-1">
                Showrooms
            </h4>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="{{ route('contact.index') }}">Jakarta Showroom: Jl. Sudirman No. 12</a>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="{{ route('contact.index') }}">Surabaya Showroom: Jl. Basuki Rahmat No. 45</a>
        </div>
        <div class="flex flex-col gap-3 sm:gap-4">
            <h4 class="font-label-sm text-label-sm font-bold text-primary uppercase tracking-widest mb-1">
                Concierge
            </h4>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="tel:+62215550123">Contact: +62 21 555 0123</a>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors break-all"
                href="mailto:concierge@Elegance-motors.id">Email: concierge@Elegance-motors.id</a>
        </div>
        <div class="flex flex-col gap-3 sm:gap-4">
            <h4 class="font-label-sm text-label-sm font-bold text-primary uppercase tracking-widest mb-1">
                Legal
            </h4>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="{{ route('pages.show', 'about-us') }}">About Us</a>
            <a
                class="font-body-md text-sm sm:text-body-md text-on-surface-variant hover:text-primary transition-colors"
                href="{{ route('contact.index') }}">Privacy &amp; Inquiry</a>
            <div class="mt-2 sm:mt-4 font-body-md text-xs sm:text-sm text-on-surface-variant opacity-60">
                &copy; {{ date('Y') }} Elegance Motors Indonesia. ALL RIGHTS RESERVED.
            </div>
        </div>
    </div>
</footer>
