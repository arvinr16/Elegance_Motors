@extends('admin.layouts.app')
@section('title', $alternative ? 'Edit Penilaian Asuransi' : 'Tambah Penilaian Manual')
@section('page-title', $alternative ? 'Edit Penilaian & Nilai Data Asuransi' : 'Tambah Penilaian Asuransi Manual')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex flex-wrap items-center gap-2 font-mono text-[11px] text-outline tracking-widest uppercase mb-1">
            <span>Kustom SPK / Penilaian Asuransi</span>
            <span>&bull;</span>
            <span class="text-metallic-start font-bold">Periode {{ $selectedPeriod->name }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedPeriod->isActive() ? 'badge-available' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                {{ $selectedPeriod->status_label }}
            </span>
        </div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
            {{ $alternative ? 'Edit Nilai & Profil: ' . $alternative->name : 'Tambah Penilaian Asuransi Manual' }}
        </h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Kelola nilai data kriteria (1–5) dan profil perusahaan khusus untuk periode <strong class="text-primary">{{ $selectedPeriod->name }}</strong>.
        </p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
        <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">domain</span>
            <span>Master Asuransi</span>
        </a>
        <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">&larr; Kembali ke Penilaian</a>
    </div>
</div>

@if (!$alternative)
    {{-- Banner Tip Cepat ke Halaman Master Asuransi --}}
    <div class="admin-card p-4 mb-6 border-l-4 border-l-sky-500 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs sm:text-sm text-on-surface-var">
            <strong class="text-primary">Ingin memilih perusahaan tanpa mengisi nilai satu per satu?</strong>
            Gunakan halaman <strong>Master Asuransi</strong> untuk memilih perusahaan dengan nilai template otomatis.
        </div>
        <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="btn-metallic px-4 py-2 text-xs shrink-0 text-center">
            Buka Master Asuransi &rarr;
        </a>
    </div>
@endif

<form action="{{ $alternative ? route('dss.alternatives.update', $alternative) : route('dss.alternatives.store') }}" method="POST">
    @csrf
    @if ($alternative)
        @method('PUT')
    @endif

    <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
    <input type="hidden" id="data_source" name="data_source" value="{{ old('data_source', $alternative->data_source ?? 'Manual Owner') }}">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Kiri: Profil Perusahaan & Legalitas OJK --}}
        <section class="admin-card p-5 sm:p-6 space-y-4">
            <div>
                <h2 class="font-display text-lg font-bold text-primary">Profil Perusahaan &amp; Legalitas OJK</h2>
                <p class="text-xs text-on-surface-var">Informasi dasar perusahaan, status izin OJK, dan visibilitas pada Web Profile publik.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="admin-label">Kode Alternatif <span class="text-metallic-start">*</span></label>
                    <input type="text" id="code" name="code" class="admin-input font-mono" maxlength="10" required
                           value="{{ old('code', $alternative->code ?? $suggestedCode) }}" placeholder="A16">
                </div>
                <div class="sm:col-span-2">
                    <label for="name" class="admin-label">Nama Perusahaan Asuransi <span class="text-metallic-start">*</span></label>
                    <input type="text" id="name" name="name" class="admin-input" maxlength="150" required
                           value="{{ old('name', $alternative->name ?? '') }}" placeholder="Contoh: BCA Insurance">
                </div>
            </div>

            <div>
                <label for="company_name" class="admin-label">Nama Badan Usaha / PT (Opsional)</label>
                <input type="text" id="company_name" name="company_name" class="admin-input" maxlength="180"
                       value="{{ old('company_name', $alternative?->masterReference?->company_name ?? '') }}"
                       placeholder="Contoh: PT Asuransi Umum BCA">
            </div>

            <div>
                <label for="ojk_license_number" class="admin-label">Status Legalitas / Nomor Izin OJK</label>
                <input type="text" id="ojk_license_number" name="ojk_license_number" class="admin-input" maxlength="140"
                       value="{{ old('ojk_license_number', $alternative->ojk_license_number ?? 'Terdaftar & Diawasi OJK — Asuransi Umum') }}"
                       placeholder="Contoh: Terdaftar & Diawasi OJK — Asuransi Umum">
            </div>

            <div>
                <label for="contact_info" class="admin-label">Kontak PIC B2B / Call Center (Opsional)</label>
                <input type="text" id="contact_info" name="contact_info" class="admin-input" maxlength="150"
                       value="{{ old('contact_info', $alternative->contact_info ?? '') }}" placeholder="Telepon / Email">
            </div>

            <div>
                <label for="short_description" class="admin-label">Catatan Profil / Keunggulan Purna Jual</label>
                <textarea id="short_description" name="short_description" rows="3" class="admin-input !min-h-[92px]"
                          placeholder="Ringkasan layanan klaim, jaringan bengkel rekanan, atau keunggulan produk...">{{ old('short_description', $alternative->short_description ?? '') }}</textarea>
            </div>

            <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30 space-y-3">
                <label class="flex items-center gap-3 cursor-pointer text-xs sm:text-sm text-primary">
                    <input type="checkbox" id="ojk_verified" name="ojk_verified" value="1"
                           class="rounded text-metallic-start"
                           {{ old('ojk_verified', $alternative ? $alternative->ojk_verified : true) ? 'checked' : '' }}>
                    <span><strong>Terdaftar &amp; Diawasi OJK</strong> (tampilkan badge verifikasi OJK)</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer text-xs sm:text-sm text-primary">
                    <input type="checkbox" name="is_active" value="1"
                           class="rounded text-metallic-start"
                           {{ old('is_active', $alternative ? $alternative->is_active : true) ? 'checked' : '' }}>
                    <span><strong>Aktif dalam Perhitungan TOPSIS</strong></span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer text-xs sm:text-sm text-primary">
                    <input type="checkbox" name="is_official_partner" value="1"
                           class="rounded text-metallic-start"
                           {{ old('is_official_partner', $alternative ? $alternative->is_official_partner : false) ? 'checked' : '' }}>
                    <span><strong>Tandai sebagai Mitra Resmi Showroom</strong> (tampil di Web Profile publik saat periode aktif)</span>
                </label>
            </div>
        </section>

        {{-- Kanan: Nilai Data Kriteria (Skala 1-5) + Opsi Sinkronisasi Master (Standar Industri) --}}
        <section class="admin-card p-5 sm:p-6 flex flex-col justify-between space-y-4">
            <div class="space-y-4">
                <div>
                    <h2 class="font-display text-lg font-bold text-primary">Penilaian Kriteria (Skala Skor 1–5)</h2>
                    <p class="text-xs text-on-surface-var">Skor 5 = Terbaik, Skor 1 = Terburuk. Berlaku khusus untuk periode <strong>{{ $selectedPeriod->name }}</strong>.</p>
                </div>

                @foreach ($criteria as $crit)
                    @php
                        $currentScore = (int) old('scores.' . $crit->id, $existingScores[$crit->id] ?? 3);
                        $isCommission = strtoupper($crit->code) === 'C3';
                    @endphp
                    <div class="p-4 rounded-xl border {{ $isCommission ? 'bg-amber-500/10 border-amber-500/30' : 'bg-surface-container-mid border-outline-variant/30' }}">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <label for="score_{{ $crit->id }}" class="font-mono text-xs font-bold uppercase text-primary">
                                {{ $crit->code }} — {{ $crit->name }}
                            </label>
                            <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-on-surface-var">
                                Bobot {{ number_format($crit->weight * 100, 1) }}%
                            </span>
                        </div>
                        <select id="score_{{ $crit->id }}"
                                data-crit-code="{{ $crit->code }}"
                                name="scores[{{ $crit->id }}]"
                                class="admin-input" required>
                            @foreach ($crit->score_labels as $scoreVal => $labelText)
                                <option value="{{ $scoreVal }}" {{ $currentScore === $scoreVal ? 'selected' : '' }}>
                                    Skor {{ $scoreVal }} — {{ $labelText }}
                                </option>
                            @endforeach
                        </select>
                        @if ($isCommission)
                            <p class="text-[11px] text-amber-700 dark:text-amber-300 mt-1.5">
                                * Khusus C3 (Komisi B2B): rahasia internal Admin/Owner, tidak ditampilkan ke publik.
                            </p>
                        @endif
                    </div>
                @endforeach

                {{-- Explicit Opt-in Sync ke Master Asuransi --}}
                <div class="p-4 rounded-xl bg-sky-500/10 border border-sky-500/30">
                    <label class="flex items-start gap-3 cursor-pointer text-xs sm:text-sm text-primary">
                        <input type="checkbox"
                               name="sync_to_master"
                               value="1"
                               class="rounded text-metallic-start mt-0.5"
                               {{ old('sync_to_master', $alternative ? false : true) ? 'checked' : '' }}>
                        <div>
                            <div class="font-bold text-primary">
                                {{ $alternative ? 'Perbarui juga sebagai nilai standar (template) di Master Asuransi' : 'Simpan juga perusahaan & nilai ini ke Master Asuransi' }}
                            </div>
                            <p class="text-[11px] text-on-surface-var mt-0.5 leading-relaxed">
                                {{ $alternative
                                    ? 'Biarkan tidak dicentang jika perubahan nilai hanya khusus periode ' . $selectedPeriod->name . ' (misal promo/kondisi sementara). Centang hanya jika ingin memperbarui nilai standar permanen di Master.'
                                    : 'Agar perusahaan ini tersedia di halaman Master Asuransi dan dapat langsung dipilih kembali pada periode berikutnya tanpa isi skor ulang.' }}
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-outline-variant/30">
                <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-ghost px-6 py-2.5 text-xs font-semibold text-center">Batal</a>
                <button type="submit" class="btn-metallic px-6 py-2.5 text-xs text-center">
                    {{ $alternative ? 'Simpan Perubahan Penilaian' : 'Tambahkan Penilaian' }}
                </button>
            </div>
        </section>
    </div>
</form>
@endsection
