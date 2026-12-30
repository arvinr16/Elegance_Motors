@extends('admin.layouts.app')
@section('title', $alternative ? 'Edit Alternatif' : 'Tambah Alternatif')
@section('page-title', $alternative ? 'Edit Alternatif Asuransi' : 'Tambah Kandidat Mitra Asuransi')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex flex-wrap items-center gap-2 font-mono text-[11px] text-outline tracking-widest uppercase mb-1">
            <span>Kustom SPK / Form Alternatif</span>
            <span>&bull;</span>
            <span class="text-metallic-start font-bold">Periode {{ $selectedPeriod->name }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedPeriod->isActive() ? 'badge-available' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                {{ $selectedPeriod->status_label }}
            </span>
        </div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
            {{ $alternative ? 'Edit Alternatif: ' . $alternative->name : 'Tambah Kandidat Mitra Asuransi' }}
        </h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Pilih langsung dari <strong class="text-primary">Katalog Perusahaan Asuransi Umum Berizin OJK</strong> untuk auto-fill ke periode <strong class="text-primary">{{ $selectedPeriod->name }}</strong>, atau isi manual.
        </p>
    </div>
    <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold w-fit">&larr; Kembali ke Kustom SPK</a>
</div>

{{-- Interactive OJK Reference Catalog Picker --}}
<section class="admin-card p-5 sm:p-6 mb-6 border-l-4 border-l-sky-500">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-sky-500/15 text-sky-600 dark:text-sky-400 font-bold">
                    Katalog Referensi OJK
                </span>
                <span class="font-mono text-xs text-outline">{{ $ojkReferences->count() }} Perusahaan Terdaftar &amp; Diawasi OJK</span>
            </div>
            <h2 class="font-display text-base sm:text-lg font-bold text-primary">Auto-Fill dari Direktori Perusahaan Asuransi OJK</h2>
            <p class="text-xs text-on-surface-var">
                Klik salah satu perusahaan untuk mengisi otomatis identitas, status OJK, kontak, dan estimasi skor layanan (<code>C1, C2, C4</code>).
            </p>
        </div>
        <a href="https://www.ojk.go.id/id/kanal/iknb/data-dan-statistik/direktori/asuransi/Default.aspx"
           target="_blank" rel="noopener noreferrer" class="btn-ghost px-3.5 py-2 text-xs font-semibold w-fit shrink-0">
            Portal Resmi OJK &nearr;
        </a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-4">
        <input type="text" id="ojkSearchInput" class="admin-input flex-1"
               placeholder="Cari nama merek atau PT (contoh: BCA Insurance, Sompo, Tokio Marine, Chubb)...">
        <label class="inline-flex items-center gap-2 text-xs text-on-surface-var cursor-pointer px-3.5 py-2.5 rounded-lg bg-surface-container-mid border border-outline-variant/30 shrink-0">
            <input type="checkbox" id="ojkHideExisting" class="rounded text-metallic-start" {{ $alternative ? '' : 'checked' }}>
            <span>Hanya yang belum di matriks</span>
        </label>
    </div>

    <div id="ojkSelectedNotice" class="hidden mb-4 p-3.5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-green-400 text-xs"></div>

    <div id="ojkCatalogGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3 max-h-72 overflow-y-auto pr-1">
        @foreach ($ojkReferences as $ref)
            @php
                $isInMatrix = in_array(mb_strtolower(trim($ref->brand_name)), $existingNames, true);
            @endphp
            <div class="ojk-item p-3.5 rounded-xl bg-surface-container-mid border border-outline-variant/30 flex flex-col justify-between gap-3 {{ (!$alternative && $isInMatrix) ? 'hidden' : 'flex' }}"
                 data-search="{{ mb_strtolower($ref->brand_name . ' ' . $ref->company_name . ' ' . $ref->category) }}"
                 data-existing="{{ $isInMatrix ? '1' : '0' }}">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-sm text-primary">{{ $ref->brand_name }}</strong>
                        <span class="font-mono text-[10px] px-2 py-0.5 rounded {{ $isInMatrix ? 'bg-surface-container-high text-outline' : 'bg-sky-500/15 text-sky-600 dark:text-sky-400' }}">
                            {{ $isInMatrix ? 'Di Matriks' : 'Tersedia' }}
                        </span>
                    </div>
                    <div class="text-[11px] text-on-surface-var mt-0.5">{{ $ref->company_name }}</div>
                    <div class="font-mono text-[10px] text-outline mt-1.5">
                        Ref Skor: C1={{ $ref->suggested_c1 ?? '-' }}, C2={{ $ref->suggested_c2 ?? '-' }}, C4={{ $ref->suggested_c4 ?? '-' }}
                    </div>
                </div>
                <button type="button"
                        class="js-pick-ojk btn-ghost py-1.5 px-3 text-xs font-semibold w-full hover:!border-metallic-start hover:!text-metallic-start"
                        data-brand="{{ $ref->brand_name }}"
                        data-company="{{ $ref->company_name }}"
                        data-status="{{ $ref->ojk_status }}"
                        data-contact="{{ $ref->contact_info ?? '' }}"
                        data-desc="{{ $ref->description ?? '' }}"
                        data-c1="{{ $ref->suggested_c1 ?? 3 }}"
                        data-c2="{{ $ref->suggested_c2 ?? 3 }}"
                        data-c3="{{ $ref->suggested_c3 ?? 3 }}"
                        data-c4="{{ $ref->suggested_c4 ?? 3 }}">
                    Gunakan Data OJK Ini
                </button>
            </div>
        @endforeach
    </div>
</section>

<form action="{{ $alternative ? route('dss.alternatives.update', $alternative) : route('dss.alternatives.store') }}" method="POST">
    @csrf
    @if ($alternative)
        @method('PUT')
    @endif

    <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
    <input type="hidden" id="data_source" name="data_source" value="{{ old('data_source', $alternative->data_source ?? 'Manual Owner') }}">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Left: Profile & OJK Info --}}
        <section class="admin-card p-5 sm:p-6 space-y-4">
            <div>
                <h2 class="font-display text-lg font-bold text-primary">Profil Perusahaan &amp; Legalitas OJK</h2>
                <p class="text-xs text-on-surface-var">Informasi dasar, status izin OJK, dan visibilitas pada website publik.</p>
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
                <label for="ojk_license_number" class="admin-label">Status Legalitas / Nomor Izin OJK</label>
                <input type="text" id="ojk_license_number" name="ojk_license_number" class="admin-input" maxlength="140"
                       value="{{ old('ojk_license_number', $alternative->ojk_license_number ?? '') }}"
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
                    <span><strong>Tandai sebagai Mitra Resmi Showroom</strong> (tampil di Web Profile publik)</span>
                </label>
            </div>
        </section>

        {{-- Right: Guided 1-5 Scores --}}
        <section class="admin-card p-5 sm:p-6 flex flex-col justify-between space-y-4">
            <div class="space-y-4">
                <div>
                    <h2 class="font-display text-lg font-bold text-primary">Penilaian Kriteria (Skala Skor 1–5)</h2>
                    <p class="text-xs text-on-surface-var">Skor 5 = Terbaik, Skor 1 = Terburuk (semua kriteria bertipe Benefit).</p>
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
                                Bobot {{ number_format($crit->weight * 100, 0) }}%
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
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-outline-variant/30">
                <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-ghost px-6 py-2.5 text-xs font-semibold text-center">Batal</a>
                <button type="submit" class="btn-metallic px-6 py-2.5 text-xs text-center">
                    {{ $alternative ? 'Simpan Perubahan' : 'Tambahkan Alternatif' }}
                </button>
            </div>
        </section>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var searchInput = document.getElementById('ojkSearchInput');
        var hideExisting = document.getElementById('ojkHideExisting');
        var items = document.querySelectorAll('#ojkCatalogGrid .ojk-item');
        var notice = document.getElementById('ojkSelectedNotice');

        function filterCatalog() {
            var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            var onlyNew = hideExisting ? hideExisting.checked : false;

            items.forEach(function (item) {
                var haystack = item.dataset.search || '';
                var isExisting = item.dataset.existing === '1';
                var show = (!q || haystack.includes(q)) && (!onlyNew || !isExisting);
                item.classList.toggle('hidden', !show);
                item.classList.toggle('flex', show);
            });
        }

        if (searchInput) searchInput.addEventListener('input', filterCatalog);
        if (hideExisting) hideExisting.addEventListener('change', filterCatalog);

        document.querySelectorAll('.js-pick-ojk').forEach(function (btn) {
            btn.addEventListener('click', function () {
                items.forEach(function (i) { i.classList.remove('border-metallic-start', 'ring-1', 'ring-metallic-start/40'); });
                var card = btn.closest('.ojk-item');
                if (card) card.classList.add('border-metallic-start', 'ring-1', 'ring-metallic-start/40');

                var setVal = function (id, val) {
                    var el = document.getElementById(id);
                    if (el) el.value = val;
                };

                setVal('name', btn.dataset.brand || '');
                setVal('ojk_license_number', (btn.dataset.status || 'Terdaftar & Diawasi OJK') + ' (' + (btn.dataset.company || '') + ')');
                setVal('contact_info', btn.dataset.contact || '');
                setVal('short_description', btn.dataset.desc || '');
                setVal('data_source', 'Katalog OJK');

                var verifiedCb = document.getElementById('ojk_verified');
                if (verifiedCb) verifiedCb.checked = true;

                var scoreMap = {
                    'C1': btn.dataset.c1,
                    'C2': btn.dataset.c2,
                    'C3': btn.dataset.c3,
                    'C4': btn.dataset.c4
                };

                document.querySelectorAll('select[data-crit-code]').forEach(function (sel) {
                    var code = (sel.dataset.critCode || '').toUpperCase();
                    if (scoreMap[code]) sel.value = scoreMap[code];
                });

                if (notice) {
                    notice.classList.remove('hidden');
                    notice.innerHTML = '<strong>Auto-Fill Katalog OJK Berhasil:</strong> Data <strong>' + (btn.dataset.brand || '') + '</strong> telah diisikan ke form di bawah. Silakan sesuaikan skor C3 (Komisi) lalu klik Simpan.';
                }

                var nameField = document.getElementById('name');
                if (nameField) nameField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });
    })();
</script>
@endpush
