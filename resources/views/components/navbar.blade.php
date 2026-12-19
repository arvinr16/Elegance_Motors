<!-- Navigation Bar -->
<nav
    class="fixed top-0 z-[100] h-16 sm:h-20 flex items-center border-b border-outline-variant/30 dark:border-white/5 bg-surface-container-low/80 dark:bg-surface-dim/65 backdrop-blur-md"
    id="main-nav">
    <div
        class="max-w-container-max mx-auto w-full px-4 sm:px-6 md:px-10 lg:px-margin-desktop flex justify-between items-center gap-4"
        id="nav-inner">
        <a href="{{ url('/') }}" class="font-headline text-base sm:text-lg lg:text-xl font-bold tracking-tighter whitespace-nowrap text-primary">
            Elegance <span class="text-metallic-start">MOTORS</span>
        </a>

        <!-- Desktop Navigation Links -->
        <div class="hidden lg:flex gap-5 xl:gap-7 items-center">
            <a
                class="{{ request()->routeIs('home') ? 'font-body-md text-sm xl:text-body-md text-primary border-b-2 border-metallic-start pb-1 font-bold' : 'font-body-md text-sm xl:text-body-md text-on-surface-variant hover:text-primary transition-colors' }}"
                href="{{ route('home') }}">Home</a>
            <a
                class="{{ request()->routeIs('pages.show') ? 'font-body-md text-sm xl:text-body-md text-primary border-b-2 border-metallic-start pb-1 font-bold' : 'font-body-md text-sm xl:text-body-md text-on-surface-variant hover:text-primary transition-colors' }}"
                href="{{ route('pages.show', 'about-us') }}">About</a>
            <a
                class="{{ request()->routeIs('cars.*') ? 'font-body-md text-sm xl:text-body-md text-primary border-b-2 border-metallic-start pb-1 font-bold' : 'font-body-md text-sm xl:text-body-md text-on-surface-variant hover:text-primary transition-colors' }}"
                href="{{ route('cars.index') }}">Cars</a>
            <a
                class="{{ request()->routeIs('es.*') ? 'font-body-md text-sm xl:text-body-md text-primary border-b-2 border-metallic-start pb-1 font-bold inline-flex items-center gap-1.5' : 'font-body-md text-sm xl:text-body-md text-on-surface-variant hover:text-primary transition-colors inline-flex items-center gap-1.5' }}"
                href="{{ route('es.landing') }}">
                <span>Sistem Pakar</span>
                <span class="w-1.5 h-1.5 rounded-full bg-metallic-start"></span>
            </a>
            <a
                class="{{ request()->routeIs('articles.*') ? 'font-body-md text-sm xl:text-body-md text-primary border-b-2 border-metallic-start pb-1 font-bold' : 'font-body-md text-sm xl:text-body-md text-on-surface-variant hover:text-primary transition-colors' }}"
                href="{{ route('articles.index') }}">Articles</a>
            <a
                class="{{ request()->routeIs('contact.*') ? 'font-body-md text-sm xl:text-body-md text-primary border-b-2 border-metallic-start pb-1 font-bold' : 'font-body-md text-sm xl:text-body-md text-on-surface-variant hover:text-primary transition-colors' }}"
                href="{{ route('contact.index') }}">Contact</a>
        </div>

        <!-- Right Controls -->
        <div class="flex items-center gap-2 sm:gap-3">
            <!-- White / Dark Mode Toggle -->
            <button
                type="button"
                data-theme-toggle
                aria-label="Ganti tema tampilan"
                class="w-9 h-9 rounded-full bg-surface-container-high/80 border border-outline-variant/40 hover:border-metallic-start/50 text-primary flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[19px] theme-icon-sun">light_mode</span>
                <span class="material-symbols-outlined text-[19px] theme-icon-moon">dark_mode</span>
            </button>

            @guest
            <a
                href="{{ route('login') }}"
                class="hidden lg:inline-flex items-center bg-primary text-on-primary px-5 xl:px-6 py-2 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-metallic-start hover:text-white transition-colors">
                Login
            </a>
            @else
            @if(auth()->user()->is_admin)
            <div class="hidden lg:flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-full bg-metallic-start/10 border border-metallic-start/30 hover:bg-metallic-start/20 transition-colors">
                    <span class="material-symbols-outlined text-[16px] text-metallic-start">admin_panel_settings</span>
                    <span class="text-xs font-medium text-primary whitespace-nowrap">Admin</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Logout" title="Logout" class="text-outline hover:text-primary transition-colors p-2 rounded-full hover:bg-surface-container-high">
                        <span class="material-symbols-outlined text-[18px] block">logout</span>
                    </button>
                </form>
            </div>
            @else
            <div class="hidden lg:flex items-center gap-2 px-3.5 py-2 rounded-full bg-surface-container-high border border-outline-variant/40">
                <span class="material-symbols-outlined text-[16px] text-metallic-start">person</span>
                <span class="text-xs font-medium text-primary max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="ml-1 flex items-center">
                    @csrf
                    <button type="submit" aria-label="Logout" title="Logout" class="text-outline hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[16px] block">logout</span>
                    </button>
                </form>
            </div>
            @endif
            @endguest

            <button
                type="button"
                aria-label="Open navigation menu"
                aria-expanded="false"
                aria-controls="mobile-menu-overlay"
                class="lg:hidden flex flex-col justify-center items-end gap-1.5 p-2 rounded-lg hover:bg-surface-container-high transition-colors"
                id="hamburger-btn">
                <span class="w-6 h-0.5 bg-on-surface rounded-full"></span>
                <span class="w-6 h-0.5 bg-on-surface rounded-full"></span>
                <span class="w-4 h-0.5 bg-metallic-start rounded-full"></span>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Menu Overlay -->
<div
    class="fixed inset-0 z-[150] bg-surface/95 flex flex-col p-6 sm:p-8 overflow-y-auto"
    id="mobile-menu-overlay"
    aria-hidden="true">
    <div class="flex justify-between items-center mb-8 shrink-0">
        <a href="{{ url('/') }}" class="font-headline text-lg sm:text-xl font-bold tracking-tighter text-primary">
            Elegance <span class="text-metallic-start">MOTORS</span>
        </a>
        <div class="flex items-center gap-2">
            <button type="button" data-theme-toggle aria-label="Ganti tema tampilan"
                class="w-10 h-10 rounded-lg bg-surface-container-high border border-outline-variant/40 text-primary flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[20px] theme-icon-sun">light_mode</span>
                <span class="material-symbols-outlined text-[20px] theme-icon-moon">dark_mode</span>
            </button>
            <button type="button" aria-label="Close navigation menu" class="p-2 rounded-lg hover:bg-surface-container-high transition-colors text-primary" id="close-menu-btn">
                <span class="material-symbols-outlined text-3xl block">close</span>
            </button>
        </div>
    </div>

    <div class="flex flex-col gap-4 sm:gap-6 my-auto pb-6" id="mobile-menu-content">
        <a
            class="text-2xl sm:text-3xl font-headline font-bold uppercase tracking-tight flex items-center justify-between py-1 {{ request()->routeIs('home') ? 'text-metallic-start' : 'text-primary hover:text-metallic-start' }} transition-colors"
            href="{{ route('home') }}">
            <span>Home</span>
            @if(request()->routeIs('home'))<span class="w-2.5 h-2.5 rounded-full bg-metallic-start"></span>@endif
        </a>
        <a
            class="text-2xl sm:text-3xl font-headline font-bold uppercase tracking-tight flex items-center justify-between py-1 {{ request()->routeIs('pages.show') ? 'text-metallic-start' : 'text-primary hover:text-metallic-start' }} transition-colors"
            href="{{ route('pages.show', 'about-us') }}">
            <span>About</span>
            @if(request()->routeIs('pages.show'))<span class="w-2.5 h-2.5 rounded-full bg-metallic-start"></span>@endif
        </a>
        <a
            class="text-2xl sm:text-3xl font-headline font-bold uppercase tracking-tight flex items-center justify-between py-1 {{ request()->routeIs('cars.*') ? 'text-metallic-start' : 'text-primary hover:text-metallic-start' }} transition-colors"
            href="{{ route('cars.index') }}">
            <span>Cars</span>
            @if(request()->routeIs('cars.*'))<span class="w-2.5 h-2.5 rounded-full bg-metallic-start"></span>@endif
        </a>
        <a
            class="text-2xl sm:text-3xl font-headline font-bold uppercase tracking-tight flex items-center justify-between py-1 {{ request()->routeIs('es.*') ? 'text-metallic-start' : 'text-primary hover:text-metallic-start' }} transition-colors"
            href="{{ route('es.landing') }}">
            <span class="inline-flex items-center gap-2">
                <span>Sistem Pakar</span>
                <span class="font-label-sm text-[10px] px-2 py-0.5 rounded-full bg-metallic-start/15 text-metallic-start">AI</span>
            </span>
            @if(request()->routeIs('es.*'))<span class="w-2.5 h-2.5 rounded-full bg-metallic-start"></span>@endif
        </a>
        <a
            class="text-2xl sm:text-3xl font-headline font-bold uppercase tracking-tight flex items-center justify-between py-1 {{ request()->routeIs('articles.*') ? 'text-metallic-start' : 'text-primary hover:text-metallic-start' }} transition-colors"
            href="{{ route('articles.index') }}">
            <span>Articles</span>
            @if(request()->routeIs('articles.*'))<span class="w-2.5 h-2.5 rounded-full bg-metallic-start"></span>@endif
        </a>
        <a
            class="text-2xl sm:text-3xl font-headline font-bold uppercase tracking-tight flex items-center justify-between py-1 {{ request()->routeIs('contact.*') ? 'text-metallic-start' : 'text-primary hover:text-metallic-start' }} transition-colors"
            href="{{ route('contact.index') }}">
            <span>Contact</span>
            @if(request()->routeIs('contact.*'))<span class="w-2.5 h-2.5 rounded-full bg-metallic-start"></span>@endif
        </a>

        <div class="pt-6 mt-2 border-t border-outline-variant/30 space-y-3">
            @guest
            <a
                href="{{ route('login') }}"
                class="block w-full bg-primary text-on-primary py-3.5 rounded-xl text-sm font-bold uppercase tracking-widest text-center hover:bg-metallic-start hover:text-white transition-colors">
                Login
            </a>
            @else
            @if(auth()->user()->is_admin)
            <a href="{{ route('admin.dashboard') }}" class="w-full metallic-cta text-white py-3.5 rounded-xl text-sm font-bold uppercase tracking-widest text-center flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                Dashboard Admin
            </a>
            @else
            <div class="flex items-center justify-center gap-3 py-3.5 px-4 rounded-xl bg-surface-container-high border border-outline-variant/30">
                <span class="material-symbols-outlined text-metallic-start">person</span>
                <span class="text-base font-bold text-primary truncate">{{ auth()->user()->name }}</span>
            </div>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-surface-container-high border border-outline-variant/30 text-on-surface hover:text-primary hover:border-metallic-start/40 py-3.5 rounded-xl text-sm font-bold uppercase tracking-widest text-center transition-colors">
                    Logout
                </button>
            </form>
            @endguest
        </div>
    </div>
</div>
