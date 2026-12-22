@extends('admin.layouts.app')
@section('title', $rule ? 'Edit Aturan ' . $rule->code : 'Tambah Aturan CF')
@section('page-title', $rule ? 'Edit Aturan CF Pakar: ' . $rule->code : 'Tambah Aturan CF Pakar Baru')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Sistem Pakar / Aturan &amp; CF Pakar</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
            {{ $rule ? 'Edit Aturan ' . $rule->code : 'Susun Aturan Inferensi Baru (IF → THEN)' }}
        </h1>
    </div>
    <a href="{{ route('admin.es.rules.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold self-start sm:self-auto">&larr; Kembali ke Daftar</a>
</div>

<form action="{{ $rule ? route('admin.es.rules.update', $rule) : route('admin.es.rules.store') }}" method="POST" class="space-y-6">
    @csrf
    @if($rule)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Identitas Aturan, Target Segmen, CF Pakar --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="admin-card p-5 sm:p-6 space-y-5">
                <h2 class="font-display font-semibold text-base text-primary border-b border-outline-variant/30 pb-3">
                    Kesimpulan &amp; Bobot Pakar
                </h2>

                <div>
                    <label for="code" class="admin-label">Kode Aturan *</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $suggestedCode) }}" required maxlength="15"
                           placeholder="R33" class="admin-input font-mono uppercase">
                </div>

                <div>
                    <label for="car_type_id" class="admin-label">Target Segmen Mobil (THEN) *</label>
                    <select id="car_type_id" name="car_type_id" required class="admin-input">
                        <option value="">-- Pilih Segmen Mobil --</option>
                        @foreach($carTypes as $type)
                            <option value="{{ $type->id }}" data-name="{{ $type->name }}"
                                    {{ (string) old('car_type_id', $rule->car_type_id ?? '') === (string) $type->id ? 'selected' : '' }}>
                                {{ $type->code }} — {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    @php $cfVal = number_format((float) old('cf_pakar', $rule->cf_pakar ?? 0.80), 2, '.', ''); @endphp
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="cf_pakar" class="admin-label !mb-0">Bobot CF Pakar (0.10 – 1.00) *</label>
                        <span id="cfBadge" class="font-mono text-xs font-bold text-metallic-start">{{ $cfVal }}</span>
                    </div>
                    <input type="range" id="cfRange" min="0.10" max="1.00" step="0.05" value="{{ $cfVal }}"
                           class="w-full accent-[#e23644] mb-2 cursor-pointer">
                    <input type="number" id="cf_pakar" name="cf_pakar" min="0.10" max="1.00" step="0.01" value="{{ $cfVal }}"
                           required class="admin-input font-mono">
                    <p class="text-[11px] text-outline mt-1">Semakin mendekati 1.00, semakin kuat tingkat keyakinan pakar pada aturan ini.</p>
                </div>

                <div>
                    <label for="description" class="admin-label">Deskripsi Aturan (Opsional)</label>
                    <textarea id="description" name="description" rows="3" class="admin-input text-xs"
                              placeholder="Kosongkan untuk digenerate otomatis (IF ... AND ... THEN ...)">{{ old('description', $rule->description ?? '') }}</textarea>
                </div>

                <label class="flex items-center gap-2.5 cursor-pointer pt-2 border-t border-outline-variant/30">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $rule ? $rule->is_active : true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-metallic-start border-outline-variant focus:ring-metallic-start">
                    <span class="text-sm font-medium text-primary">Aturan Aktif di Mesin Inferensi</span>
                </label>
            </div>

            {{-- Preview Rumus Live --}}
            <div class="admin-card p-5 border-l-4 border-l-metallic-start">
                <div class="font-mono text-[10px] uppercase tracking-widest text-metallic-start mb-2">Pratinjau Aturan</div>
                <p id="liveRulePreview" class="text-xs text-primary font-mono leading-relaxed break-words">
                    Pilih minimal satu fakta premis di sebelah kanan...
                </p>
            </div>
        </div>

        {{-- Kolom Kanan: Checklist Fakta Premis dikelompokkan per Langkah Wizard --}}
        <div class="lg:col-span-2 admin-card p-5 sm:p-6">
            <div class="border-b border-outline-variant/30 pb-3 mb-5">
                <h2 class="font-display font-semibold text-base text-primary">Pilih Fakta Premis (IF ... AND ...) *</h2>
                <p class="text-xs text-on-surface-var mt-0.5">
                    Aturan akan terpicu jika <strong>semua</strong> fakta yang dicentang di bawah ini dipilih oleh pelanggan saat konsultasi.
                </p>
            </div>

            @php
                $checkedIds = array_map('intval', old('fact_ids', $selectedFactIds));
            @endphp

            <div class="space-y-6">
                @foreach($stepLabels as $stepNum => $stepTitle)
                    @php $groupFacts = $factsByStep->get($stepNum, collect()); @endphp
                    @if($groupFacts->isNotEmpty())
                        <div>
                            <div class="font-mono text-[11px] uppercase tracking-wider text-metallic-start font-bold mb-2.5">
                                {{ $stepTitle }}
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($groupFacts as $fact)
                                    @php $isChecked = in_array((int) $fact->id, $checkedIds, true); @endphp
                                    <label class="rule-fact-card flex items-start gap-3 p-3.5 rounded-xl border cursor-pointer transition-colors {{ $isChecked ? 'border-metallic-start bg-metallic-start/10' : 'border-outline-variant/40 bg-surface-container-mid hover:border-metallic-start/40' }}">
                                        <input type="checkbox" name="fact_ids[]" value="{{ $fact->id }}"
                                               data-fact-text="{{ $fact->code }} ({{ $fact->label }})"
                                               {{ $isChecked ? 'checked' : '' }}
                                               class="rule-fact-cb mt-0.5 w-4 h-4 rounded text-metallic-start border-outline-variant focus:ring-metallic-start shrink-0">
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-primary">
                                                <span class="font-mono text-metallic-start">{{ $fact->code }}</span> &bull; {{ $fact->label }}
                                            </div>
                                            @if($fact->description)
                                                <div class="text-[11px] text-outline mt-0.5 line-clamp-2">{{ $fact->description }}</div>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="mt-6 pt-5 border-t border-outline-variant/30 flex flex-col-reverse sm:flex-row justify-end gap-3">
                <a href="{{ route('admin.es.rules.index') }}" class="btn-ghost px-6 py-3 text-xs font-semibold text-center">Batal</a>
                <button type="submit" class="btn-metallic px-8 py-3 text-xs">
                    {{ $rule ? 'Simpan Perubahan Aturan' : 'Simpan Aturan CF' }}
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var cfRange = document.getElementById('cfRange');
        var cfInput = document.getElementById('cf_pakar');
        var cfBadge = document.getElementById('cfBadge');
        var carTypeSel = document.getElementById('car_type_id');
        var preview = document.getElementById('liveRulePreview');
        var checkboxes = document.querySelectorAll('.rule-fact-cb');

        function syncPreview() {
            if (!preview) return;
            var selected = [];
            checkboxes.forEach(function (cb) {
                var card = cb.closest('.rule-fact-card');
                if (card) {
                    card.classList.toggle('border-metallic-start', cb.checked);
                    card.classList.toggle('bg-metallic-start/10', cb.checked);
                    card.classList.toggle('border-outline-variant/40', !cb.checked);
                    card.classList.toggle('bg-surface-container-mid', !cb.checked);
                }
                if (cb.checked) {
                    selected.push(cb.getAttribute('data-fact-text') || '');
                }
            });

            var opt = carTypeSel && carTypeSel.options[carTypeSel.selectedIndex];
            var targetName = (opt && opt.getAttribute('data-name')) ? opt.getAttribute('data-name') : '[Pilih Segmen]';
            var cfVal = cfInput ? Number(cfInput.value || 0).toFixed(2) : '0.80';

            if (selected.length === 0) {
                preview.textContent = 'Pilih minimal satu fakta premis di sebelah kanan...';
            } else {
                preview.textContent = 'IF ' + selected.join(' AND ') + ' THEN ' + targetName + ' (CF Pakar = ' + cfVal + ')';
            }
        }

        if (cfRange && cfInput) {
            cfRange.addEventListener('input', function () {
                var v = Number(cfRange.value).toFixed(2);
                cfInput.value = v;
                if (cfBadge) cfBadge.textContent = v;
                syncPreview();
            });
            cfInput.addEventListener('input', function () {
                var num = Math.max(0.1, Math.min(1.0, parseFloat(cfInput.value || 0.1)));
                cfRange.value = num.toFixed(2);
                if (cfBadge) cfBadge.textContent = num.toFixed(2);
                syncPreview();
            });
        }

        if (carTypeSel) carTypeSel.addEventListener('change', syncPreview);
        checkboxes.forEach(function (cb) { cb.addEventListener('change', syncPreview); });
        syncPreview();
    })();
</script>
@endpush
