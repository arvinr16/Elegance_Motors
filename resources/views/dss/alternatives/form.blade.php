@extends('admin.layouts.app')
@section('title', $alternative ? 'Edit Partner' : 'Add Partner')
@section('page-title', $alternative ? 'Edit Insurance Partner' : 'Add Insurance Partner Candidate')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Insurance DSS / Partner Form</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
            {{ $alternative ? 'Edit Partner: ' . $alternative->name : 'Add Insurance Partner Candidate' }}
        </h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Select directly from the <strong class="text-primary">OJK-Licensed General Insurance Directory</strong> to auto-fill, or enter details manually.
        </p>
    </div>
    <a href="{{ route('dss.alternatives.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold w-fit">&larr; Back to List</a>
</div>

<section class="admin-card p-5 sm:p-6 mb-6 border-l-4 border-l-sky-500">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-sky-500/15 text-sky-600 dark:text-sky-400 font-bold">
                    OJK Reference Directory
                </span>
                <span class="font-mono text-xs text-outline">{{ $ojkReferences->count() }} OJK-Supervised Insurers</span>
            </div>
            <h2 class="font-display text-base sm:text-lg font-bold text-primary">Auto-Fill from OJK Insurance Directory</h2>
            <p class="text-xs text-on-surface-var">
                Select a company below to populate company details, OJK standing, contact info, and reference service ratings (<code>C1, C2, C4</code>).
            </p>
        </div>
        <a href="https://www.ojk.go.id/id/kanal/iknb/data-dan-statistik/direktori/asuransi/Default.aspx"
           target="_blank" rel="noopener noreferrer" class="btn-ghost px-3.5 py-2 text-xs font-semibold w-fit shrink-0">
            Official OJK Portal &nearr;
        </a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-4">
        <input type="text" id="ojkSearchInput" class="admin-input flex-1"
               placeholder="Search insurer brand or legal entity (e.g. BCA Insurance, Sompo, Tokio Marine, Chubb)...">
        <label class="inline-flex items-center gap-2 text-xs text-on-surface-var cursor-pointer px-3.5 py-2.5 rounded-lg bg-surface-container-mid border border-outline-variant/30 shrink-0">
            <input type="checkbox" id="ojkHideExisting" class="rounded text-metallic-start" {{ $alternative ? '' : 'checked' }}>
            <span>Hide already added</span>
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
                            {{ $isInMatrix ? 'In Matrix' : 'Available' }}
                        </span>
                    </div>
                    <div class="text-[11px] text-on-surface-var mt-0.5">{{ $ref->company_name }}</div>
                    <div class="font-mono text-[10px] text-outline mt-1.5">
                        Ref Scores: C1={{ $ref->suggested_c1 ?? '-' }}, C2={{ $ref->suggested_c2 ?? '-' }}, C4={{ $ref->suggested_c4 ?? '-' }}
                    </div>
                </div>
                <button type="button"
                        class="js-pick-ojk btn-ghost py-1.5 px-3 text-xs font-semibold w-full hover:!border-metallic-start hover:!text-metallic-start"
                        data-brand="{{ $ref->brand_name }}"
                        data-company="{{ $ref->company_name }}"
                        data-status="Registered & Supervised by OJK - General Insurance"
                        data-contact="{{ $ref->contact_info ?? '' }}"
                        data-desc="{{ $ref->display_description }}"
                        data-c1="{{ $ref->suggested_c1 ?? 3 }}"
                        data-c2="{{ $ref->suggested_c2 ?? 3 }}"
                        data-c3="{{ $ref->suggested_c3 ?? 3 }}"
                        data-c4="{{ $ref->suggested_c4 ?? 3 }}">
                    Use This OJK Profile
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

    <input type="hidden" id="data_source" name="data_source" value="{{ old('data_source', $alternative->data_source ?? 'Manual Entry') }}">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="admin-card p-5 sm:p-6 space-y-4">
            <div>
                <h2 class="font-display text-lg font-bold text-primary">Company Profile &amp; OJK Standing</h2>
                <p class="text-xs text-on-surface-var">Basic company identity, OJK registration status, and public website visibility.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="admin-label">Code <span class="text-metallic-start">*</span></label>
                    <input type="text" id="code" name="code" class="admin-input font-mono" maxlength="10" required
                           value="{{ old('code', $alternative->code ?? $suggestedCode) }}" placeholder="A16">
                </div>
                <div class="sm:col-span-2">
                    <label for="name" class="admin-label">Insurance Company Name <span class="text-metallic-start">*</span></label>
                    <input type="text" id="name" name="name" class="admin-input" maxlength="150" required
                           value="{{ old('name', $alternative->name ?? '') }}" placeholder="e.g. BCA Insurance">
                </div>
            </div>

            <div>
                <label for="ojk_license_number" class="admin-label">OJK Registration / License Status</label>
                <input type="text" id="ojk_license_number" name="ojk_license_number" class="admin-input" maxlength="140"
                       value="{{ old('ojk_license_number', $alternative ? $alternative->display_ojk_license : '') }}"
                       placeholder="e.g. Registered & Supervised by OJK - General Insurance">
            </div>

            <div>
                <label for="contact_info" class="admin-label">B2B Contact / Call Center (Optional)</label>
                <input type="text" id="contact_info" name="contact_info" class="admin-input" maxlength="150"
                       value="{{ old('contact_info', $alternative->contact_info ?? '') }}" placeholder="Phone / Email">
            </div>

            <div>
                <label for="short_description" class="admin-label">After-Sales Service Summary</label>
                <textarea id="short_description" name="short_description" rows="3" class="admin-input !min-h-[92px]"
                          placeholder="Brief summary of claim speed, authorized workshop coverage, and coverage strengths...">{{ old('short_description', $alternative ? $alternative->display_description : '') }}</textarea>
            </div>

            <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30 space-y-3">
                <label class="flex items-center gap-3 cursor-pointer text-xs sm:text-sm text-primary">
                    <input type="checkbox" id="ojk_verified" name="ojk_verified" value="1"
                           class="rounded text-metallic-start"
                           {{ old('ojk_verified', $alternative ? $alternative->ojk_verified : true) ? 'checked' : '' }}>
                    <span><strong>OJK Registered &amp; Supervised</strong> (display verification badge)</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer text-xs sm:text-sm text-primary">
                    <input type="checkbox" name="is_active" value="1"
                           class="rounded text-metallic-start"
                           {{ old('is_active', $alternative ? $alternative->is_active : true) ? 'checked' : '' }}>
                    <span><strong>Active in TOPSIS Calculation</strong></span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer text-xs sm:text-sm text-primary">
                    <input type="checkbox" name="is_official_partner" value="1"
                           class="rounded text-metallic-start"
                           {{ old('is_official_partner', $alternative ? $alternative->is_official_partner : false) ? 'checked' : '' }}>
                    <span><strong>Designate as Official Showroom Partner</strong> (visible on public website)</span>
                </label>
            </div>
        </section>

        <section class="admin-card p-5 sm:p-6 flex flex-col justify-between space-y-4">
            <div class="space-y-4">
                <div>
                    <h2 class="font-display text-lg font-bold text-primary">Criteria Evaluation (1–5 Scale)</h2>
                    <p class="text-xs text-on-surface-var">Score 5 = Highest performance, Score 1 = Lowest performance (all criteria are Benefit).</p>
                </div>

                @foreach ($criteria as $crit)
                    @php
                        $currentScore = (int) old('scores.' . $crit->id, $existingScores[$crit->id] ?? 3);
                        $isCommission = strtoupper($crit->code) === 'C3';
                    @endphp
                    <div class="p-4 rounded-xl border {{ $isCommission ? 'bg-amber-500/10 border-amber-500/30' : 'bg-surface-container-mid border-outline-variant/30' }}">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <label for="score_{{ $crit->id }}" class="font-mono text-xs font-bold uppercase text-primary">
                                {{ $crit->code }} - {{ $crit->display_name }}
                            </label>
                            <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-on-surface-var">
                                Weight {{ number_format($crit->weight * 100, 0) }}%
                            </span>
                        </div>
                        <select id="score_{{ $crit->id }}"
                                data-crit-code="{{ $crit->code }}"
                                name="scores[{{ $crit->id }}]"
                                class="admin-input" required>
                            @foreach ($crit->score_labels as $scoreVal => $labelText)
                                <option value="{{ $scoreVal }}" {{ $currentScore === $scoreVal ? 'selected' : '' }}>
                                    Score {{ $scoreVal }} - {{ $labelText }}
                                </option>
                            @endforeach
                        </select>
                        @if ($isCommission)
                            <p class="text-[11px] text-amber-700 dark:text-amber-300 mt-1.5">
                                * C3 (B2B Commission) is confidential to management and omitted from public pages.
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-outline-variant/30">
                <a href="{{ route('dss.alternatives.index') }}" class="btn-ghost px-6 py-2.5 text-xs font-semibold text-center">Cancel</a>
                <button type="submit" class="btn-metallic px-6 py-2.5 text-xs text-center">
                    {{ $alternative ? 'Save Changes' : 'Add Partner Candidate' }}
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
                setVal('ojk_license_number', (btn.dataset.status || 'Registered & Supervised by OJK') + ' (' + (btn.dataset.company || '') + ')');
                setVal('contact_info', btn.dataset.contact || '');
                setVal('short_description', btn.dataset.desc || '');
                setVal('data_source', 'OJK Directory');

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
                    notice.innerHTML = '<strong>OJK Profile Loaded:</strong> Details for <strong>' + (btn.dataset.brand || '') + '</strong> have been populated below. Review the C3 commission score and click Save.';
                }

                var nameField = document.getElementById('name');
                if (nameField) nameField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });
    })();
</script>
@endpush
