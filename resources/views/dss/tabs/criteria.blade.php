{{-- TAB 3: KRITERIA & BOBOT (KUSTOM PENUH PER PERIODE) --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h2 class="font-display font-bold text-lg sm:text-xl text-primary">Kriteria &amp; Bobot Evaluasi — {{ $selectedPeriod->name }}</h2>
        <p class="text-xs sm:text-sm text-on-surface-var mt-0.5">Kustomisasi penuh bobot, jenis kriteria (Benefit/Cost), skala konversi 1–5, atau tambah kriteria baru khusus periode ini.</p>
    </div>
    <form action="{{ route('dss.criteria.reset') }}" method="POST"
          onsubmit="return confirm('Kembalikan kriteria & bobot periode {{ $selectedPeriod->name }} ke acuan standar (C1: 35%, C2: 30%, C3: 20%, C4: 15%)? Periode lain tidak terpengaruh.');">
        @csrf
        <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
        <button type="submit" class="btn-ghost px-4 py-2 text-xs font-semibold">Reset Bobot Standar Periode Ini</button>
    </form>
</div>

{{-- Editor Distribusi Bobot Kriteria --}}
<section class="admin-card p-5 sm:p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <div>
            <h3 class="font-display text-lg font-bold text-primary">Distribusi Bobot Kriteria (Total Harus 100%)</h3>
            <p class="text-xs text-on-surface-var">Perubahan bobot langsung menyinkronkan Matriks TOPSIS, Grafik Ringkasan, dan daftar Mitra Resmi periode {{ $selectedPeriod->name }}.</p>
        </div>
        <span id="weightSumBadge" class="{{ abs($totalWeight - 1.0) <= 0.005 ? 'badge-available' : 'badge-sold' }} font-mono text-xs px-3 py-1 rounded-full font-bold">
            Total: {{ number_format($totalWeight * 100, 2) }}%
        </span>
    </div>

    <form action="{{ route('dss.criteria.weights.update') }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
        <input type="hidden" name="return_tab" value="criteria">

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
            @foreach ($criteria as $crit)
                <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-mono text-xs font-bold px-2 py-0.5 rounded bg-metallic-start/15 text-metallic-start">{{ $crit->code }}</span>
                        <span class="font-mono text-[10px] uppercase text-outline">{{ ucfirst($crit->type) }}</span>
                    </div>
                    <label for="w_{{ $crit->id }}" class="admin-label !mb-2">{{ $crit->name }}</label>
                    <div class="flex items-center gap-2">
                        <input type="number"
                               id="w_{{ $crit->id }}"
                               name="weights[{{ $crit->id }}]"
                               step="0.5"
                               min="0.5"
                               max="100"
                               value="{{ old('weights.' . $crit->id, round($crit->weight * 100, 2)) }}"
                               class="admin-input weight-pct-input font-mono"
                               required>
                        <span class="font-mono text-sm font-bold text-outline">%</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <span class="text-xs text-outline font-mono">Pastikan total bobot seluruh kriteria tepat 100% agar perhitungan TOPSIS presisi.</span>
            <button type="submit" class="btn-metallic px-6 py-2.5 text-xs">Simpan Bobot Periode {{ $selectedPeriod->name }}</button>
        </div>
    </form>
</section>

{{-- Form Tambah Kriteria Kustom Baru pada Periode Ini --}}
<section class="admin-card p-5 sm:p-6 mb-6">
    <details>
        <summary class="cursor-pointer flex items-center justify-between gap-2 font-display text-base font-bold text-primary">
            <span class="inline-flex items-center gap-2">
                <span class="material-symbols-outlined text-metallic-start text-[20px]">add_circle</span>
                <span>Tambah Kriteria Kustom Baru untuk Periode {{ $selectedPeriod->name }}</span>
            </span>
            <span class="font-mono text-[11px] text-metallic-start">Klik untuk buka</span>
        </summary>

        <form action="{{ route('dss.criteria.store') }}" method="POST" class="space-y-4 mt-5 pt-4 border-t border-outline-variant/30">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="new_crit_code" class="admin-label">Kode <span class="text-metallic-start">*</span></label>
                    <input type="text" id="new_crit_code" name="code" maxlength="10" required value="{{ $suggestedCriterionCode }}" class="admin-input font-mono">
                </div>
                <div class="sm:col-span-2">
                    <label for="new_crit_name" class="admin-label">Nama Kriteria <span class="text-metallic-start">*</span></label>
                    <input type="text" id="new_crit_name" name="name" maxlength="150" required placeholder="Contoh: Dukungan Derek Darurat 24 Jam" class="admin-input">
                </div>
                <div>
                    <label for="new_crit_weight" class="admin-label">Bobot Awal (%) <span class="text-metallic-start">*</span></label>
                    <input type="number" id="new_crit_weight" name="weight_percent" step="0.5" min="0.5" max="100" value="10" required class="admin-input font-mono">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="new_crit_type" class="admin-label">Tipe Kriteria</label>
                    <select id="new_crit_type" name="type" class="admin-input">
                        <option value="benefit" selected>Benefit (Semakin Besar Semakin Baik)</option>
                        <option value="cost">Cost (Semakin Kecil Semakin Baik)</option>
                    </select>
                </div>
                <div>
                    <label for="new_crit_desc" class="admin-label">Deskripsi Singkat</label>
                    <input type="text" id="new_crit_desc" name="description" class="admin-input" placeholder="Penjelasan singkat indikator penilaian...">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                <div>
                    <label for="new_s5" class="admin-label">Skor 5 *</label>
                    <input type="text" id="new_s5" name="score_5_label" required value="Sangat Baik" class="admin-input">
                </div>
                <div>
                    <label for="new_s4" class="admin-label">Skor 4</label>
                    <input type="text" id="new_s4" name="score_4_label" value="Baik" class="admin-input">
                </div>
                <div>
                    <label for="new_s3" class="admin-label">Skor 3</label>
                    <input type="text" id="new_s3" name="score_3_label" value="Cukup" class="admin-input">
                </div>
                <div>
                    <label for="new_s2" class="admin-label">Skor 2</label>
                    <input type="text" id="new_s2" name="score_2_label" value="Kurang" class="admin-input">
                </div>
                <div>
                    <label for="new_s1" class="admin-label">Skor 1 *</label>
                    <input type="text" id="new_s1" name="score_1_label" required value="Sangat Kurang" class="admin-input">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <span class="text-xs text-on-surface-var">Skor awal <code>3</code> otomatis diisi pada seluruh alternatif di periode ini agar matriks tetap sinkron.</span>
                <button type="submit" class="btn-metallic px-5 py-2.5 text-xs shrink-0">Tambahkan Kriteria</button>
            </div>
        </form>
    </details>
</section>

{{-- Kartu Detail & Rubrik Kriteria --}}
<section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    @foreach ($criteria as $crit)
        <div class="admin-card p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded bg-metallic-start text-white">{{ $crit->code }}</span>
                    <span class="badge-available font-mono text-[10px] px-2.5 py-0.5 rounded-full">Tipe: {{ ucfirst($crit->type) }}</span>
                    <span class="font-mono text-xs text-outline">Bobot: {{ number_format($crit->weight * 100, 1) }}%</span>
                </div>
                @if ($criteria->count() > 1)
                    <button type="button"
                            class="btn-danger !py-1 !px-2.5 !text-[11px]"
                            data-url="{{ route('dss.criteria.destroy', $crit) }}"
                            data-message='Hapus kriteria "{{ $crit->code }} — {{ $crit->name }}" dari periode {{ $selectedPeriod->name }}?'
                            onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                        Hapus
                    </button>
                @endif
            </div>
            <h3 class="font-display text-lg font-bold text-primary mb-2">{{ $crit->name }}</h3>
            <p class="text-xs sm:text-sm text-on-surface-var leading-relaxed mb-4">{{ $crit->description ?: 'Kriteria evaluasi mitra asuransi.' }}</p>

            <div class="rounded-xl border border-outline-variant/30 overflow-hidden mb-4">
                <table class="admin-table w-full">
                    <thead>
                        <tr>
                            <th class="text-center w-20">Skor</th>
                            <th>Parameter Konversi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($crit->score_labels as $scoreVal => $labelText)
                            <tr>
                                <td class="text-center font-mono text-xs font-bold text-metallic-start">{{ $scoreVal }}</td>
                                <td class="text-xs sm:text-sm font-medium text-primary">{{ $labelText }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <details class="pt-3 border-t border-outline-variant/30">
                <summary class="cursor-pointer font-mono text-xs text-metallic-start font-bold">
                    Edit Detail &amp; Label Parameter {{ $crit->code }}
                </summary>
                <form action="{{ route('dss.criteria.update', $crit) }}" method="POST" class="space-y-3.5 mt-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="admin-label" for="name_{{ $crit->id }}">Nama Kriteria</label>
                        <input type="text" id="name_{{ $crit->id }}" name="name" class="admin-input" value="{{ $crit->name }}" required>
                    </div>
                    <div>
                        <label class="admin-label" for="type_{{ $crit->id }}">Tipe Kriteria</label>
                        <select id="type_{{ $crit->id }}" name="type" class="admin-input">
                            <option value="benefit" {{ $crit->type === 'benefit' ? 'selected' : '' }}>Benefit (Semakin Besar Semakin Baik)</option>
                            <option value="cost" {{ $crit->type === 'cost' ? 'selected' : '' }}>Cost (Semakin Kecil Semakin Baik)</option>
                        </select>
                    </div>
                    <div>
                        <label class="admin-label" for="desc_{{ $crit->id }}">Deskripsi</label>
                        <textarea id="desc_{{ $crit->id }}" name="description" rows="2" class="admin-input !min-h-[76px]">{{ $crit->description }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="admin-label" for="s5_{{ $crit->id }}">Label Skor 5 (Terbaik)</label>
                            <input type="text" id="s5_{{ $crit->id }}" name="score_5_label" class="admin-input" value="{{ $crit->score_5_label }}" required>
                        </div>
                        <div>
                            <label class="admin-label" for="s4_{{ $crit->id }}">Label Skor 4</label>
                            <input type="text" id="s4_{{ $crit->id }}" name="score_4_label" class="admin-input" value="{{ $crit->score_4_label }}">
                        </div>
                        <div>
                            <label class="admin-label" for="s3_{{ $crit->id }}">Label Skor 3</label>
                            <input type="text" id="s3_{{ $crit->id }}" name="score_3_label" class="admin-input" value="{{ $crit->score_3_label }}">
                        </div>
                        <div>
                            <label class="admin-label" for="s2_{{ $crit->id }}">Label Skor 2</label>
                            <input type="text" id="s2_{{ $crit->id }}" name="score_2_label" class="admin-input" value="{{ $crit->score_2_label }}">
                        </div>
                    </div>
                    <div>
                        <label class="admin-label" for="s1_{{ $crit->id }}">Label Skor 1 (Terburuk)</label>
                        <input type="text" id="s1_{{ $crit->id }}" name="score_1_label" class="admin-input" value="{{ $crit->score_1_label }}" required>
                    </div>
                    <button type="submit" class="btn-metallic px-5 py-2 text-xs">Simpan Detail {{ $crit->code }}</button>
                </form>
            </details>
        </div>
    @endforeach
</section>

@push('scripts')
<script>
    (function () {
        var inputs = document.querySelectorAll('.weight-pct-input');
        var badge = document.getElementById('weightSumBadge');
        function recalc() {
            var total = 0;
            inputs.forEach(function (i) { total += parseFloat(i.value || 0); });
            if (badge) {
                badge.textContent = 'Total: ' + total.toFixed(2) + '%';
                badge.className = (Math.abs(total - 100) <= 0.05 ? 'badge-available' : 'badge-sold') + ' font-mono text-xs px-3 py-1 rounded-full font-bold';
            }
        }
        inputs.forEach(function (i) { i.addEventListener('input', recalc); });
    })();
</script>
@endpush
