@extends('admin.layouts.app')
@section('title', 'Tambah Mobil')
@section('page-title', 'Tambah Mobil Baru')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Katalog / Cars</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Tambah Mobil Baru</h1>
</div>

<form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <!-- Info Dasar -->
    <div class="admin-card p-5 sm:p-6">
        <h3 class="text-primary font-bold mb-4">Informasi Dasar</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <div>
                <label class="admin-label">Merek (Brand) <span class="text-metallic-start">*</span></label>
                <select name="brand_id" class="admin-input" required>
                    <option value="">-- Pilih Merek --</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                    @endforeach
                </select>
                @error('brand_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="admin-label">Kategori Sistem Pakar (ES)</label>
                <select name="car_type_id" class="admin-input">
                    <option value="">-- Pilih Tipe Mobil --</option>
                    @foreach($carTypes ?? [] as $type)
                    <option value="{{ $type->id }}" {{ old('car_type_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->code }} — {{ $type->name }}
                    </option>
                    @endforeach
                </select>
                @error('car_type_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="admin-label">Nama Mobil <span class="text-metallic-start">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Alphard HEV" class="admin-input" required>
                @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Harga (Rp) <span class="text-metallic-start">*</span></label>
                <input type="number" name="price" value="{{ old('price') }}" placeholder="450000000" class="admin-input" required>
                @error('price')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="admin-label">Tahun <span class="text-metallic-start">*</span></label>
                <input type="number" name="year" value="{{ old('year', date('Y')) }}" min="1990" max="{{ date('Y') }}" class="admin-input" required>
            </div>
            <div class="sm:col-span-2 md:col-span-1">
                <label class="admin-label">Status <span class="text-metallic-start">*</span></label>
                <select name="status" class="admin-input" required>
                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Terjual</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Transmisi</label>
                <select name="transmission" class="admin-input">
                    <option value="">-- Pilih --</option>
                    <option value="Manual" {{ old('transmission') == 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="Matic" {{ old('transmission') == 'Matic' ? 'selected' : '' }}>Matic</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Bahan Bakar</label>
                <select name="fuel_type" class="admin-input">
                    <option value="">-- Pilih --</option>
                    @foreach(['Bensin', 'Diesel', 'Hybrid', 'Listrik (EV)'] as $fuel)
                    <option value="{{ $fuel }}" {{ old('fuel_type') == $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Kapasitas Kursi</label>
                <input type="number" name="seats" value="{{ old('seats') }}" min="2" max="16" placeholder="5 atau 7" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Kilometer</label>
                <input type="number" name="mileage" value="{{ old('mileage') }}" min="0" placeholder="15000" class="admin-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Kapasitas Mesin (Opsional)</label>
                <input type="text" name="engine_capacity" value="{{ old('engine_capacity') }}" placeholder="Contoh: 2.5L Hybrid / 1.5L VTEC Turbo" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Ringkasan Spesifikasi ES (Opsional)</label>
                <input type="text" name="short_specs" value="{{ old('short_specs') }}" placeholder="Contoh: 2.5L Hybrid • Captain Seat • 7 Kursi" class="admin-input">
            </div>
        </div>

        <div class="mt-4 sm:mt-5">
            <label class="admin-label">Deskripsi <span class="text-metallic-start">*</span></label>
            <textarea name="description" rows="4" placeholder="Deskripsikan kondisi, fitur unggulan, dan detail mobil..." class="admin-input" required>{{ old('description') }}</textarea>
            @error('description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <!-- GALERI FOTO -->
    <div class="admin-card p-5 sm:p-6">
        <div class="flex items-start sm:items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-primary font-bold">Galeri Foto</h3>
                <p class="text-[11px] text-outline mt-1">Upload hingga 6 foto dari berbagai angle. Klik ikon bintang untuk memilih foto utama.</p>
            </div>
            <span id="photoCount" class="font-mono text-xs text-outline shrink-0">0 / 6</span>
        </div>

        <input type="hidden" name="primary_index" id="primaryIndex" value="0">

        <!-- Upload Area -->
        <div id="dropZone" class="border-2 border-dashed border-outline-variant/30 rounded-xl p-6 sm:p-8 text-center hover:border-metallic-start/50 transition-colors cursor-pointer mb-4">
            <span class="material-symbols-outlined text-4xl text-outline mb-2">add_photo_alternate</span>
            <p class="text-sm text-on-surface-var">Klik atau drag foto ke sini</p>
            <p class="text-[11px] text-outline mt-1">JPG, PNG, WEBP — Maks 5MB per foto</p>
            <input type="file" name="gallery[]" id="galleryInput" accept="image/*" multiple class="hidden">
        </div>

        <!-- Preview Grid -->
        <div id="previewGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4"></div>
    </div>

    <!-- Submit Buttons -->
    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
            SIMPAN MOBIL
        </button>
        <a href="{{ route('admin.cars.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-center">
            Batal
        </a>
    </div>
</form>

<script>
var dropZone = document.getElementById('dropZone');
var galleryInput = document.getElementById('galleryInput');
var previewGrid = document.getElementById('previewGrid');
var primaryIndexInput = document.getElementById('primaryIndex');
var photoCount = document.getElementById('photoCount');
var files = [];
var primaryIdx = 0;

dropZone.addEventListener('click', function() { galleryInput.click(); });
dropZone.addEventListener('dragover', function(e) { e.preventDefault(); dropZone.classList.add('border-metallic-start'); });
dropZone.addEventListener('dragleave', function() { dropZone.classList.remove('border-metallic-start'); });
dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropZone.classList.remove('border-metallic-start');
    handleFiles(e.dataTransfer.files);
});
galleryInput.addEventListener('change', function() { handleFiles(galleryInput.files); });

function handleFiles(newFiles) {
    for (var i = 0; i < newFiles.length; i++) {
        var f = newFiles[i];
        if (files.length >= 6) { alert('Maksimal 6 foto!'); break; }
        if (!f.type.startsWith('image/')) { alert('Hanya file gambar yang diperbolehkan!'); continue; }
        if (f.size > 5 * 1024 * 1024) { alert('File terlalu besar! Maks 5MB.'); continue; }
        files.push(f);
    }
    renderPreviews();
}

function renderPreviews() {
    previewGrid.innerHTML = '';
    photoCount.textContent = files.length + ' / 6';

    for (var i = 0; i < files.length; i++) {
        (function(index) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var div = document.createElement('div');
                var isPrimary = (index === primaryIdx);
                div.className = 'relative group rounded-xl overflow-hidden border ' + (isPrimary ? 'border-metallic-start ring-2 ring-metallic-start/30' : 'border-outline-variant/20');
                div.innerHTML = '<img src="' + e.target.result + '" class="w-full h-32 sm:h-36 object-cover">' +
                    '<div class="absolute inset-0 bg-black/35 sm:bg-black/0 sm:group-hover:bg-black/50 transition-all flex items-end sm:items-center justify-end sm:justify-center gap-2 p-2 sm:p-0 opacity-100 sm:opacity-0 sm:group-hover:opacity-100">' +
                    '<button type="button" onclick="setPrimary(' + index + ')" class="bg-black/60 sm:bg-white/20 hover:bg-white/40 text-white p-2 rounded-full transition-colors" title="Jadikan Foto Utama">' +
                    '<span class="material-symbols-outlined text-[18px] block">' + (isPrimary ? 'star' : 'star_outline') + '</span></button>' +
                    '<button type="button" onclick="removeFile(' + index + ')" class="bg-red-500/80 sm:bg-red-500/60 hover:bg-red-500 text-white p-2 rounded-full transition-colors" title="Hapus Foto">' +
                    '<span class="material-symbols-outlined text-[18px] block">delete</span></button></div>' +
                    (isPrimary ? '<div class="absolute top-2 left-2 bg-metallic-start text-white text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1"><span class="material-symbols-outlined text-[12px]">star</span> UTAMA</div>' : '');
                previewGrid.appendChild(div);
            };
            reader.readAsDataURL(files[index]);
        })(i);
    }

    primaryIndexInput.value = primaryIdx;

    var dt = new DataTransfer();
    for (var j = 0; j < files.length; j++) {
        dt.items.add(files[j]);
    }
    galleryInput.files = dt.files;
}

function setPrimary(index) {
    primaryIdx = index;
    primaryIndexInput.value = index;
    renderPreviews();
}

function removeFile(index) {
    files.splice(index, 1);
    if (primaryIdx >= files.length) primaryIdx = Math.max(0, files.length - 1);
    if (primaryIdx === index) primaryIdx = 0;
    renderPreviews();
}
</script>
@endsection
