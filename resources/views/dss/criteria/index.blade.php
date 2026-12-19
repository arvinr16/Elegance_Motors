@extends('admin.layouts.app')
@section('title', 'Kriteria & Bobot')
@section('page-title', 'Kriteria & Bobot Evaluasi TOPSIS')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">DSS Asuransi / Parameter</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Kriteria &amp; Bobot Evaluasi</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">Kelola bobot prioritas bisnis dan panduan skala konversi skor 1–5 seleksi mitra asuransi.</p>
    </div>
    <form action="{{ route('dss.criteria.reset') }}" method="POST"
          onsubmit="return confirm('Kembalikan seluruh bobot dan parameter kriteria ke acuan standar (35%, 30%, 20%, 15%)?');">
        @csrf
        <button type="submit" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset ke Bobot Standar</button>
    </form>
</div>

{{-- Bulk Weight Distribution Editor --}}
<section class="admin-card p-5 sm:p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <div>
            <h2 class="font-display text-lg font-bold text-primary">Distribusi Bobot Kriteria (Total Harus 100%)</h2>
            <p class="text-xs text-on-surface-var">Perubahan bobot di sini langsung memengaruhi peringkat resmi TOPSIS di seluruh dashboard.</p>
        </div>
        <span id="weightSumBadge" class="{{ abs($totalWeight - 1.0) < 0.001 ? 'badge-available' : 'badge-sold' }} font-mono text-xs px-3 py-1 rounded-full font-bold">
            Total: {{ number_format($totalWeight * 100, 2) }}%
        </span>
    </div>

    <form action="{{ route('dss.criteria.weights.update') }}" method="POST">
        @csrf
        @method('PUT')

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
                               min="1"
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
            <span class="text-xs text-outline font-mono">Acuan resmi: C1 = 35%, C2 = 30%, C3 = 20%, C4 = 15% (Total 100%).</span>
            <button type="submit" class="btn-metallic px-6 py-2.5 text-xs">Simpan Perubahan Bobot</button>
        </div>
    </form>
</section>

{{-- Detailed Rubric & Metadata Cards --}}
<section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    @foreach ($criteria as $crit)
        <div class="admin-card p-5 sm:p-6">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded bg-metallic-start text-white">{{ $crit->code }}</span>
                <span class="badge-available font-mono text-[10px] px-2.5 py-0.5 rounded-full">Tipe: {{ ucfirst($crit->type) }}</span>
                <span class="font-mono text-xs text-outline">Bobot: {{ number_format($crit->weight * 100, 0) }}%</span>
            </div>
            <h3 class="font-display text-lg font-bold text-primary mb-2">{{ $crit->name }}</h3>
            <p class="text-xs sm:text-sm text-on-surface-var leading-relaxed mb-4">{{ $crit->description }}</p>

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
@endsection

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
