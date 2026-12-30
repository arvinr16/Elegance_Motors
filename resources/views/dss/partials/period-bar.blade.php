@php
    $barRoute = $targetRoute ?? 'dss.dashboard';
    $barExtraParams = $extraParams ?? [];
@endphp

{{-- Peringatan jika tidak ada periode yang aktif untuk publik --}}
@if (empty($activePeriod))
    <div class="mb-5 p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-800 dark:text-amber-300 text-xs sm:text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-start gap-2.5">
            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">warning</span>
            <div>
                <strong class="font-semibold">Belum ada periode SPK berstatus Aktif.</strong>
                Bagian <em>Mitra Resmi Asuransi</em> pada Web Profile publik sementara tidak ditampilkan sampai salah satu periode diaktifkan.
            </div>
        </div>
        @if ($selectedPeriod)
            <form action="{{ route('dss.periods.toggle-status', $selectedPeriod) }}" method="POST" class="shrink-0">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-metallic px-4 py-2 text-xs whitespace-nowrap">
                    Aktifkan {{ $selectedPeriod->name }}
                </button>
            </form>
        @endif
    </div>
@endif

{{-- Bar Pemilih Periode & Manajemen Cepat (Sinkron Antar Halaman SPK) --}}
<section class="admin-card p-4 sm:p-5 mb-6 border-l-4 {{ $selectedPeriod->isActive() ? 'border-l-emerald-500' : 'border-l-amber-500' }}">
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        {{-- Kiri: Info Periode Terpilih + Dropdown --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 min-w-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $selectedPeriod->isActive() ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : 'bg-amber-500/15 text-amber-600 dark:text-amber-400' }}">
                    <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-[10px] uppercase tracking-widest text-outline">Periode Keputusan SPK</span>
                        <span class="font-mono text-[10px] px-2.5 py-0.5 rounded-full font-bold {{ $selectedPeriod->isActive() ? 'badge-available' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30' }}">
                            {{ $selectedPeriod->isActive() ? '● Aktif' : '○ Tidak Aktif' }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-1">
                        <form action="{{ route($barRoute) }}" method="GET" class="inline-flex items-center gap-2">
                            @foreach ($barExtraParams as $k => $v)
                                @if ($v !== null && $v !== '')
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <select name="period"
                                    onchange="this.form.submit()"
                                    aria-label="Pilih Periode SPK"
                                    class="admin-input !w-auto !min-w-[205px] !py-1.5 !px-3 !text-sm font-display font-bold">
                                @foreach ($periods as $p)
                                    <option value="{{ $p->id }}" {{ $p->id === $selectedPeriod->id ? 'selected' : '' }}>
                                        {{ $p->name }} — {{ $p->status_label }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        @if ($selectedPeriod->isActive())
                            <span class="text-[11px] text-emerald-700 dark:text-emerald-400 font-medium hidden md:inline">
                                Sinkron ke Web Publik
                            </span>
                        @else
                            <span class="text-[11px] text-outline font-medium hidden md:inline">
                                Mode Arsip / Histori
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Kanan: Tombol Aksi Periode --}}
        @php
            $canDeletePeriod = !$selectedPeriod->isActive() && $periods->count() > 1;
            $deleteBlockedReason = $selectedPeriod->isActive()
                ? 'Periode berstatus Aktif tidak dapat dihapus. Nonaktifkan periode ini atau aktifkan periode lain terlebih dahulu.'
                : 'Minimal harus terdapat 1 periode SPK di dalam sistem.';
        @endphp
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <form action="{{ route('dss.periods.toggle-status', $selectedPeriod) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="px-3.5 py-2 rounded-lg text-xs font-semibold inline-flex items-center gap-1.5 border transition-colors cursor-pointer {{ $selectedPeriod->isActive() ? 'bg-amber-500/12 border-amber-500/40 text-amber-700 dark:text-amber-300 hover:bg-amber-500/20' : 'bg-emerald-500/12 border-emerald-500/40 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-500/20' }}">
                    <span class="material-symbols-outlined text-[16px]">
                        {{ $selectedPeriod->isActive() ? 'pause_circle' : 'check_circle' }}
                    </span>
                    <span>{{ $selectedPeriod->isActive() ? 'Nonaktifkan' : 'Aktifkan Periode' }}</span>
                </button>
            </form>

            @if (!empty($showPeriodEditModal ?? true))
                <button type="button"
                        onclick="openEditPeriodModal(this)"
                        data-url="{{ route('dss.periods.update', $selectedPeriod) }}"
                        data-name="{{ $selectedPeriod->name }}"
                        data-year="{{ $selectedPeriod->year }}"
                        data-month="{{ $selectedPeriod->month ?? '' }}"
                        data-status="{{ $selectedPeriod->status }}"
                        data-notes="{{ $selectedPeriod->notes ?? '' }}"
                        class="btn-ghost px-3.5 py-2 text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">edit_calendar</span>
                    <span>Edit Periode</span>
                </button>

                <button type="button"
                        onclick="openCreatePeriodModal()"
                        class="btn-metallic px-4 py-2 text-xs inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    <span>Periode Baru</span>
                </button>
            @endif

            {{-- Pemisah + Tombol Hapus Periode (Warna & gaya tegas berbeda agar tidak salah pencet) --}}
            <div class="sm:ml-1 sm:pl-2.5 sm:border-l sm:border-outline-variant/40 flex items-center">
                @if ($canDeletePeriod)
                    <button type="button"
                            data-url="{{ route('dss.periods.destroy', $selectedPeriod) }}"
                            data-message='Yakin ingin menghapus periode "{{ $selectedPeriod->name }}" beserta seluruh racikan kriteria, bobot, dan daftar alternatif asuransinya? Tindakan ini tidak dapat dibatalkan.'
                            onclick="confirmDelete(this.dataset.url, this.dataset.message)"
                            class="px-3.5 py-2 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 border border-dashed border-red-500/75 bg-red-600/10 text-red-600 dark:text-red-400 hover:bg-red-600 hover:text-white hover:border-solid transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">delete_forever</span>
                        <span>Hapus Periode</span>
                    </button>
                @else
                    <button type="button"
                            disabled
                            title="{{ $deleteBlockedReason }}"
                            class="px-3.5 py-2 rounded-lg text-xs font-semibold inline-flex items-center gap-1.5 border border-outline-variant/40 bg-surface-container-mid text-outline opacity-55 cursor-not-allowed">
                        <span class="material-symbols-outlined text-[16px]">lock</span>
                        <span>Hapus Periode</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Strip Pill Cepat Daftar Periode (Pindah Riwayat 1 Klik) --}}
    @if ($periods->count() > 1)
        <div class="mt-3.5 pt-3.5 border-t border-outline-variant/30 flex items-center gap-2 overflow-x-auto pb-1">
            <span class="font-mono text-[10px] uppercase tracking-wider text-outline shrink-0 mr-1">Riwayat Cepat:</span>
            @foreach ($periods as $p)
                @php
                    $pillParams = array_merge($barExtraParams, ['period' => $p->id]);
                    $isCurrentPill = $p->id === $selectedPeriod->id;
                @endphp
                <a href="{{ route($barRoute, $pillParams) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors border {{ $isCurrentPill ? 'bg-metallic-start text-white border-metallic-start font-semibold shadow-sm' : 'bg-surface-container-mid text-on-surface-var border-outline-variant/40 hover:border-metallic-start/50 hover:text-primary' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $p->isActive() ? ($isCurrentPill ? 'bg-white' : 'bg-emerald-500') : ($isCurrentPill ? 'bg-white/60' : 'bg-outline/60') }}"></span>
                    <span>{{ $p->name }}</span>
                </a>
            @endforeach
        </div>
    @endif
</section>
