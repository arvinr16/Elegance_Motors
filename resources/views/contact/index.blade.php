@extends('layouts.front')
@section('title', 'Kontak — Elegance MOTORS')
@section('content')
<main class="relative z-10 pt-28 md:pt-32 pb-16 md:pb-24 lg:pb-section-gap">
  <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto mb-12 md:mb-16 text-center" data-reveal>
    <span class="font-label-sm text-label-sm text-metallic-start tracking-[0.2em] uppercase">Hubungi Kami</span>
    <h1 class="font-display-lg text-4xl sm:text-5xl lg:text-display-lg font-extrabold text-primary mt-3 sm:mt-4 mb-4 sm:mb-6">
      Layanan <span class="text-metallic-start">Konsierge</span>
    </h1>
    <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant max-w-2xl mx-auto leading-relaxed">
      Spesialis kami siap menyusun paket pembelian yang dipersonalisasi untuk Anda — mulai dari pembiayaan eksklusif hingga jadwal test drive pribadi.
    </p>
  </section>

  <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col lg:flex-row gap-10 lg:gap-16 xl:gap-section-gap items-start">
      <div class="w-full lg:w-5/12" data-reveal>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
          <div class="tilt-card glass-card rounded-2xl border border-outline-variant/30 p-5">
            <span class="material-symbols-outlined text-metallic-start mb-2 block">location_on</span>
            <h4 class="text-primary font-bold mb-1.5">Showroom Pusat (Jl. Magelang)</h4>
            <p class="text-sm text-on-surface-variant leading-relaxed">Jl. Magelang KM 5,5<br />Sleman, DI Yogyakarta</p>
          </div>
          <div class="tilt-card glass-card rounded-2xl border border-outline-variant/30 p-5">
            <span class="material-symbols-outlined text-metallic-start mb-2 block">storefront</span>
            <h4 class="text-primary font-bold mb-1.5">Cabang Ring Road Utara</h4>
            <p class="text-sm text-on-surface-variant leading-relaxed">Jl. Ring Road Utara No. 88<br />Sleman, DI Yogyakarta</p>
          </div>
          <div class="tilt-card glass-card rounded-2xl border border-outline-variant/30 p-5">
            <span class="material-symbols-outlined text-metallic-start mb-2 block">call</span>
            <h4 class="text-primary font-bold mb-1.5">Kontak Langsung</h4>
            <p class="text-sm text-on-surface-variant leading-relaxed break-all">+62 274 555 0123<br />concierge@elegance-motors.id</p>
          </div>
          <div class="tilt-card glass-card rounded-2xl border border-outline-variant/30 p-5">
            <span class="material-symbols-outlined text-metallic-start mb-2 block">schedule</span>
            <h4 class="text-primary font-bold mb-1.5">Jam Operasional</h4>
            <p class="text-sm text-on-surface-variant leading-relaxed">Senin&ndash;Sabtu<br />09.00 &ndash; 18.00 WIB</p>
          </div>
        </div>
      </div>

      <div class="w-full lg:w-7/12" data-reveal data-reveal-delay="80">
        <form method="POST" action="{{ route('contact.store') }}" class="glass-card p-6 sm:p-8 lg:p-10 rounded-2xl shadow-2xl relative tilt-card">
          @csrf
          <div class="space-y-5 sm:space-y-6">

            @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-green-400 rounded-lg p-4 text-sm flex items-center gap-2">
              <span class="material-symbols-outlined text-[20px]">check_circle</span>
              <span>{{ session('success') }}</span>
            </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
              <div class="space-y-2">
                <label class="font-label-sm text-label-sm text-outline uppercase block">Nama Lengkap</label>
                <input
                  name="name" value="{{ old('name') }}"
                  class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-3 px-4 transition-colors @error('name') border-red-500 @enderror"
                  placeholder="Nama lengkap Anda"
                  type="text" />
                @error('name')<p class="text-red-400 text-xs">{{ $message }}</p>@enderror
              </div>
              <div class="space-y-2">
                <label class="font-label-sm text-label-sm text-outline uppercase block">Nomor WhatsApp</label>
                <input
                  name="phone" value="{{ old('phone') }}"
                  class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-3 px-4 transition-colors @error('phone') border-red-500 @enderror"
                  placeholder="+62 8xx-xxxx-xxxx"
                  type="tel" />
                @error('phone')<p class="text-red-400 text-xs">{{ $message }}</p>@enderror
              </div>
            </div>

            <div class="space-y-2">
              <label class="font-label-sm text-label-sm text-outline uppercase block">Email</label>
              <input
                name="email" value="{{ old('email') }}"
                class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-3 px-4 transition-colors @error('email') border-red-500 @enderror"
                placeholder="nama@email.com"
                type="email" />
              @error('email')<p class="text-red-400 text-xs">{{ $message }}</p>@enderror
            </div>

            <div class="space-y-2">
              <label class="font-label-sm text-label-sm text-outline uppercase block">Pesan</label>
              <textarea
                name="message"
                class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-3 px-4 transition-colors @error('message') border-red-500 @enderror"
                placeholder="Ceritakan kebutuhan kendaraan atau jadwal kunjungan Anda di sini..."
                rows="5">{{ old('message') }}</textarea>
              @error('message')<p class="text-red-400 text-xs">{{ $message }}</p>@enderror
            </div>

            <button class="metallic-button w-full py-4 sm:py-5 rounded-lg text-white text-sm font-bold tracking-widest uppercase" type="submit">
              Kirim Pesan
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>
@endsection
