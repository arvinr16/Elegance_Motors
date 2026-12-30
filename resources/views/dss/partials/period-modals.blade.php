@php
    $defaultRedirect = $periodRedirectTo ?? 'custom';
    $defaultYear = (int) now()->format('Y');
    $defaultMonth = (int) now()->format('n');
    $monthsList = $monthOptions ?? \App\Models\DssPeriod::monthOptions();
@endphp

@push('modals')
{{-- Modal Buat Periode SPK Baru (Render langsung di root viewport agar selalu pas di tengah layar) --}}
<div id="createPeriodModal" class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 backdrop-blur-sm p-3 sm:p-4">
    <div class="admin-card p-5 sm:p-6 max-w-xl w-full max-h-[calc(100vh-2rem)] overflow-y-auto animate-fade-in">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-widest text-metallic-start font-bold">SPK TOPSIS &bull; Periode Baru</span>
                <h3 class="font-display font-bold text-lg sm:text-xl text-primary mt-0.5">Buat Periode Keputusan SPK</h3>
                <p class="text-xs text-on-surface-var mt-0.5">Setiap periode memiliki racikan kriteria, bobot, dan daftar asuransi independen.</p>
            </div>
            <button type="button" onclick="closeCreatePeriodModal()" class="p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container-high shrink-0">
                <span class="material-symbols-outlined text-[20px] block">close</span>
            </button>
        </div>

        <form action="{{ route('dss.periods.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ $defaultRedirect }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="new_period_month" class="admin-label">Bulan Periode</label>
                    <select id="new_period_month" name="month" class="admin-input">
                        <option value="">Kustom / Kuartal (Tanpa Bulan)</option>
                        @foreach ($monthsList as $mNum => $mLabel)
                            <option value="{{ $mNum }}" {{ $mNum === $defaultMonth ? 'selected' : '' }}>{{ $mLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="new_period_year" class="admin-label">Tahun <span class="text-metallic-start">*</span></label>
                    <input type="number" id="new_period_year" name="year" min="2020" max="2050"
                           value="{{ $defaultYear }}" class="admin-input font-mono" required>
                </div>
            </div>

            <div>
                <label for="new_period_name" class="admin-label">Nama Periode <span class="text-metallic-start">*</span></label>
                <input type="text" id="new_period_name" name="name" maxlength="120" required
                       value="{{ ($monthsList[$defaultMonth] ?? 'Januari') . ' ' . $defaultYear }}"
                       placeholder="Contoh: Januari 2027 atau Q1 2027"
                       class="admin-input">
                <p class="text-[11px] text-outline mt-1">Otomatis terisi saat bulan/tahun diubah, tetap bebas dikustomisasi.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="new_period_status" class="admin-label">Status Periode <span class="text-metallic-start">*</span></label>
                    <select id="new_period_status" name="status" class="admin-input" required>
                        <option value="inactive" selected>Tidak Aktif (Draf / Evaluasi Dulu)</option>
                        <option value="active">Aktif (Langsung Sinkron ke Web Publik)</option>
                    </select>
                </div>

                <div>
                    <label for="new_period_recipe" class="admin-label">Racikan Awal Asuransi <span class="text-metallic-start">*</span></label>
                    <select id="new_period_recipe" name="recipe_source" class="admin-input" required>
                        <option value="clone" selected>Salin dari Periode Sebelumnya</option>
                        <option value="baseline">Acuan Standar OJK (15 Asuransi)</option>
                        <option value="empty">Kosong / Kustom Penuh dari Nol</option>
                    </select>
                </div>
            </div>

            <div id="cloneSourceWrapper" class="p-3 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                <label for="new_period_source_id" class="admin-label">Salin Racikan Dari Periode</label>
                <select id="new_period_source_id" name="source_period_id" class="admin-input">
                    @foreach ($periods as $p)
                        <option value="{{ $p->id }}" {{ $p->id === $selectedPeriod->id ? 'selected' : '' }}>
                            {{ $p->name }} ({{ $p->status_label }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-on-surface-var mt-1">
                    Menyalin kriteria, bobot, daftar asuransi, dan seluruh skor penilaian ke periode baru secara terpisah.
                </p>
            </div>

            <div>
                <label for="new_period_notes" class="admin-label">Catatan Strategi Owner (Opsional)</label>
                <textarea id="new_period_notes" name="notes" rows="2" class="admin-input !min-h-[68px]"
                          placeholder="Contoh: Penyesuaian bobot komisi dan evaluasi ulang SLA klaim bengkel rekanan Yogyakarta."></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-3 border-t border-outline-variant/30">
                <button type="button" onclick="closeCreatePeriodModal()" class="btn-ghost px-5 py-2.5 text-xs font-semibold">Batal</button>
                <button type="submit" class="btn-metallic px-6 py-2.5 text-xs">Buat &amp; Buka Periode</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Periode SPK (Render langsung di root viewport agar selalu pas di tengah layar) --}}
<div id="editPeriodModal" class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 backdrop-blur-sm p-3 sm:p-4">
    <div class="admin-card p-5 sm:p-6 max-w-lg w-full max-h-[calc(100vh-2rem)] overflow-y-auto animate-fade-in">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-widest text-metallic-start font-bold">SPK TOPSIS &bull; Edit Periode</span>
                <h3 class="font-display font-bold text-lg sm:text-xl text-primary mt-0.5">Ubah Informasi &amp; Status Periode</h3>
            </div>
            <button type="button" onclick="closeEditPeriodModal()" class="p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container-high shrink-0">
                <span class="material-symbols-outlined text-[20px] block">close</span>
            </button>
        </div>

        <form id="editPeriodForm" method="POST" class="space-y-3.5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_period_month" class="admin-label">Bulan</label>
                    <select id="edit_period_month" name="month" class="admin-input">
                        <option value="">Kustom / Kuartal</option>
                        @foreach ($monthsList as $mNum => $mLabel)
                            <option value="{{ $mNum }}">{{ $mLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit_period_year" class="admin-label">Tahun <span class="text-metallic-start">*</span></label>
                    <input type="number" id="edit_period_year" name="year" min="2020" max="2050" class="admin-input font-mono" required>
                </div>
            </div>

            <div>
                <label for="edit_period_name" class="admin-label">Nama Periode <span class="text-metallic-start">*</span></label>
                <input type="text" id="edit_period_name" name="name" maxlength="120" class="admin-input" required>
            </div>

            <div>
                <label for="edit_period_status" class="admin-label">Status Periode <span class="text-metallic-start">*</span></label>
                <select id="edit_period_status" name="status" class="admin-input" required>
                    <option value="active">Aktif (Tampil di Web Profile Publik)</option>
                    <option value="inactive">Tidak Aktif (Arsip / Histori)</option>
                </select>
            </div>

            <div>
                <label for="edit_period_notes" class="admin-label">Catatan Strategi Owner</label>
                <textarea id="edit_period_notes" name="notes" rows="2" class="admin-input !min-h-[72px]"></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-3 border-t border-outline-variant/30">
                <button type="button" onclick="closeEditPeriodModal()" class="btn-ghost px-5 py-2.5 text-xs font-semibold">Batal</button>
                <button type="submit" class="btn-metallic px-6 py-2.5 text-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Salin / Duplikasi Periode --}}
<div id="clonePeriodModal" class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 backdrop-blur-sm p-3 sm:p-4">
    <div class="admin-card p-5 sm:p-6 max-w-md w-full animate-fade-in">
        <div class="flex items-start justify-between gap-3 mb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-sky-500/15 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">content_copy</span>
                </div>
                <div>
                    <span class="font-mono text-[10px] uppercase tracking-widest text-sky-600 dark:text-sky-400 font-bold">Konfirmasi Aksi</span>
                    <h3 class="font-display font-bold text-lg text-primary leading-tight">Salin / Duplikasi Periode</h3>
                </div>
            </div>
            <button type="button" onclick="closeClonePeriodModal()" class="p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container-high shrink-0">
                <span class="material-symbols-outlined text-[20px] block">close</span>
            </button>
        </div>

        <p id="clonePeriodMessage" class="text-sm text-on-surface-var leading-relaxed mb-5">
            Apakah Anda yakin ingin menyalin racikan periode ini menjadi periode draf baru?
        </p>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5">
            <button type="button" onclick="closeClonePeriodModal()" class="btn-ghost px-5 py-2.5 text-xs font-semibold w-full sm:w-auto">Tidak, Batal</button>
            <form id="clonePeriodForm" method="POST" class="inline w-full sm:w-auto">
                @csrf
                <button type="submit" class="btn-metallic px-5 py-2.5 text-xs w-full sm:w-auto">Ya, Salin Periode</button>
            </form>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
    (function () {
        var monthNames = @json($monthsList);
        var createModal = document.getElementById('createPeriodModal');
        var editModal = document.getElementById('editPeriodModal');
        var cloneModal = document.getElementById('clonePeriodModal');
        var monthSelect = document.getElementById('new_period_month');
        var yearInput = document.getElementById('new_period_year');
        var nameInput = document.getElementById('new_period_name');
        var recipeSelect = document.getElementById('new_period_recipe');
        var cloneWrapper = document.getElementById('cloneSourceWrapper');
        var userEditedName = false;

        if (nameInput) {
            nameInput.addEventListener('input', function () {
                userEditedName = true;
            });
        }

        function syncSuggestedName() {
            if (userEditedName || !nameInput) return;
            var m = monthSelect ? monthSelect.value : '';
            var y = yearInput ? yearInput.value : '';
            if (m && monthNames[m] && y) {
                nameInput.value = monthNames[m] + ' ' + y;
            } else if (y) {
                nameInput.value = 'Periode ' + y;
            }
        }

        if (monthSelect) monthSelect.addEventListener('change', syncSuggestedName);
        if (yearInput) yearInput.addEventListener('input', syncSuggestedName);

        function syncCloneVisibility() {
            if (!recipeSelect || !cloneWrapper) return;
            cloneWrapper.classList.toggle('hidden', recipeSelect.value !== 'clone');
        }
        if (recipeSelect) {
            recipeSelect.addEventListener('change', syncCloneVisibility);
            syncCloneVisibility();
        }

        function syncBodyLock() {
            var anyOpen = (createModal && !createModal.classList.contains('hidden'))
                || (editModal && !editModal.classList.contains('hidden'))
                || (cloneModal && !cloneModal.classList.contains('hidden'));
            document.body.style.overflow = anyOpen ? 'hidden' : '';
        }

        window.openCreatePeriodModal = function () {
            if (!createModal) return;
            userEditedName = false;
            syncSuggestedName();
            syncCloneVisibility();
            createModal.classList.remove('hidden');
            createModal.classList.add('flex');
            syncBodyLock();
        };

        window.closeCreatePeriodModal = function () {
            if (!createModal) return;
            createModal.classList.add('hidden');
            createModal.classList.remove('flex');
            syncBodyLock();
        };

        window.openEditPeriodModal = function (btn) {
            if (!editModal || !btn) return;
            var form = document.getElementById('editPeriodForm');
            if (form) form.action = btn.dataset.url || '';
            var nameEl = document.getElementById('edit_period_name');
            var yearEl = document.getElementById('edit_period_year');
            var monthEl = document.getElementById('edit_period_month');
            var statusEl = document.getElementById('edit_period_status');
            var notesEl = document.getElementById('edit_period_notes');

            if (nameEl) nameEl.value = btn.dataset.name || '';
            if (yearEl) yearEl.value = btn.dataset.year || '';
            if (monthEl) monthEl.value = btn.dataset.month || '';
            if (statusEl) statusEl.value = btn.dataset.status || 'inactive';
            if (notesEl) notesEl.value = btn.dataset.notes || '';

            editModal.classList.remove('hidden');
            editModal.classList.add('flex');
            syncBodyLock();
        };

        window.closeEditPeriodModal = function () {
            if (!editModal) return;
            editModal.classList.add('hidden');
            editModal.classList.remove('flex');
            syncBodyLock();
        };

        window.openClonePeriodModal = function (btn) {
            if (!cloneModal || !btn) return;
            var form = document.getElementById('clonePeriodForm');
            var msg = document.getElementById('clonePeriodMessage');
            if (form) form.action = btn.dataset.url || '';
            var periodName = btn.dataset.name || 'periode ini';
            if (msg) {
                msg.textContent = 'Apakah Anda yakin ingin menyalin seluruh racikan (kriteria, bobot, daftar asuransi, dan penilaian) dari periode "' + periodName + '" menjadi periode draf baru berstatus Tidak Aktif?';
            }
            cloneModal.classList.remove('hidden');
            cloneModal.classList.add('flex');
            syncBodyLock();
        };

        window.closeClonePeriodModal = function () {
            if (!cloneModal) return;
            cloneModal.classList.add('hidden');
            cloneModal.classList.remove('flex');
            syncBodyLock();
        };

        if (createModal) {
            createModal.addEventListener('click', function (e) {
                if (e.target === createModal) window.closeCreatePeriodModal();
            });
        }
        if (editModal) {
            editModal.addEventListener('click', function (e) {
                if (e.target === editModal) window.closeEditPeriodModal();
            });
        }
        if (cloneModal) {
            cloneModal.addEventListener('click', function (e) {
                if (e.target === cloneModal) window.closeClonePeriodModal();
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                window.closeCreatePeriodModal();
                window.closeEditPeriodModal();
                window.closeClonePeriodModal();
            }
        });
    })();
</script>
@endpush
