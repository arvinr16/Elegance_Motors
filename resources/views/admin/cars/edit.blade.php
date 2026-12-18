@extends('admin.layouts.app')
@section('title', 'Edit Mobil')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Katalog / Cars</div>
    <h1 class="font-display font-bold text-2xl text-primary">Edit Mobil: {{ $car->name }}</h1>
</div>

@if($errors->any())
<div class="admin-card p-4 mb-6 border-l-4 border-red-500 bg-red-500/10">
    <h3 class="text-red-400 font-bold mb-2">⚠️ Validasi Gagal:</h3>
    <ul class="list-disc list-inside text-sm text-red-300">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- FORM UTAMA -->
<form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <!-- Info Dasar -->
    <div class="admin-card p-6">
        <h3 class="text-primary font-bold mb-4">Informasi Dasar</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="admin-label">Merek (Brand) <span class="text-metallic-start">*</span></label>
                <select name="brand_id" class="admin-input" required>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id', $car->brand_id) == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Nama Mobil <span class="text-metallic-start">*</span></label>
                <input type="text" name="name" value="{{ old('name', $car->name) }}" class="admin-input" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-5">
            <div>
                <label class="admin-label">Harga (Rp) <span class="text-metallic-start">*</span></label>
                <input type="number" name="price" value="{{ old('price', $car->price) }}" class="admin-input" required min="0">
            </div>
            <div>
                <label class="admin-label">Tahun <span class="text-metallic-start">*</span></label>
                <input type="number" name="year" value="{{ old('year', $car->year) }}" min="1990" max="{{ date('Y') }}" class="admin-input" required>
            </div>
            <div>
                <label class="admin-label">Status <span class="text-metallic-start">*</span></label>
                <select name="status" class="admin-input" required>
                    <option value="available" {{ old('status', $car->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="sold" {{ old('status', $car->status) == 'sold' ? 'selected' : '' }}>Terjual</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
            <div>
                <label class="admin-label">Transmisi</label>
                <select name="transmission" class="admin-input">
                    <option value="">-- Pilih --</option>
                    <option value="Manual" {{ old('transmission', $car->transmission) == 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="Matic" {{ old('transmission', $car->transmission) == 'Matic' ? 'selected' : '' }}>Matic</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Kilometer</label>
                <input type="number" name="mileage" value="{{ old('mileage', $car->mileage) }}" min="0" class="admin-input">
            </div>
        </div>

        <div class="mt-5">
            <label class="admin-label">Deskripsi <span class="text-metallic-start">*</span></label>
            <textarea name="description" rows="4" class="admin-input" required>{{ old('description', $car->description) }}</textarea>
        </div>
    </div>

    <!-- GALERI FOTO EXISTING -->
    <div class="admin-card p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-primary font-bold">Galeri Foto ({{ $car->images->count() }} / 6)</h3>
                <p class="text-[11px] text-outline mt-1">Kelola foto mobil. Klik ⭐ untuk foto utama, 🗑️ untuk hapus.</p>
            </div>
        </div>

        @if($car->images->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
            @foreach($car->images as $img)
            <div class="relative group rounded-xl overflow-hidden border {{ $img->is_primary ? 'border-metallic-start ring-2 ring-metallic-start/30' : 'border-outline-variant/20' }}">
                <img src="{{ $img->image_url }}" alt="Foto" class="w-full h-36 object-cover">

                @if($img->is_primary)
                <div class="absolute top-2 left-2 bg-metallic-start text-white text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                    <span class="material-symbols-outlined text-[12px]">star</span> UTAMA
                </div>
                @endif

                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-all flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100">
                    @if(!$img->is_primary)
                    <button type="button"
                        data-action-url="{{ route('admin.car-images.setPrimary', $img) }}"
                        data-action-method="PATCH"
                        class="btn-gallery-action bg-white/20 hover:bg-white/40 text-white p-2 rounded-full transition-colors"
                        title="Jadikan Foto Utama">
                        <span class="material-symbols-outlined text-[18px]">star_outline</span>
                    </button>
                    @endif

                    <button type="button"
                        data-action-url="{{ route('admin.car-images.delete', $img) }}"
                        data-action-method="DELETE"
                        data-confirm="Yakin ingin menghapus foto ini?"
                        class="btn-gallery-action bg-red-500/50 hover:bg-red-500/80 text-white p-2 rounded-full transition-colors"
                        title="Hapus Foto">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-outline text-sm mb-6">
            Belum ada foto. Upload foto baru di bawah.
        </div>
        @endif

        <!-- Upload Foto Baru -->
        <div class="border-t border-outline-variant/20 pt-6">
            <h4 class="text-primary font-bold mb-3">Tambah Foto Baru (Opsional)</h4>
            <div id="dropZone"
                data-max-total="6"
                data-existing-count="{{ $car->images->count() }}"
                class="border-2 border-dashed border-outline-variant/30 rounded-xl p-6 text-center hover:border-metallic-start/50 transition-colors cursor-pointer mb-4">
                <span class="material-symbols-outlined text-3xl text-outline mb-2">add_photo_alternate</span>
                <p class="text-sm text-on-surface-var">Klik untuk upload foto baru</p>
                <p class="text-[11px] text-outline mt-1">Maksimal {{ 6 - $car->images->count() }} foto lagi</p>
                <input type="file" name="gallery[]" id="galleryInput" accept="image/*" multiple class="hidden">
            </div>
            <div id="previewGrid" class="grid grid-cols-2 md:grid-cols-3 gap-4"></div>
        </div>
    </div>

    <!-- Submit Buttons -->
    <div class="flex gap-3">
        <button type="submit" class="btn-metallic px-6 py-2.5 rounded-lg text-sm font-bold text-white">
            UPDATE MOBIL
        </button>
        <a href="{{ route('admin.cars.index') }}" class="btn-ghost px-6 py-2.5 rounded-lg text-sm font-medium">
            Batal
        </a>
    </div>
</form>

<script>
    (function() {
        // === 1. Ambil CSRF token dari meta tag (WAJIB ada di layout) ===
        var csrfMeta = document.querySelector('meta[name="csrf-token"]');
        var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

        // === 2. Handle tombol galeri (set primary & delete) ===
        document.querySelectorAll('.btn-gallery-action').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var url = this.getAttribute('data-action-url');
                var method = this.getAttribute('data-action-method');
                var confirmMsg = this.getAttribute('data-confirm');

                if (confirmMsg && !confirm(confirmMsg)) return;

                var form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                form.style.display = 'none';

                var tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = csrfToken;
                form.appendChild(tokenInput);

                var methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = method;
                form.appendChild(methodInput);

                document.body.appendChild(form);
                form.submit();
            });
        });

        // === 3. Handle upload foto baru ===
        var dropZone = document.getElementById('dropZone');
        var galleryInput = document.getElementById('galleryInput');
        var previewGrid = document.getElementById('previewGrid');

        if (!dropZone || !galleryInput || !previewGrid) return;

        var maxTotal = parseInt(dropZone.getAttribute('data-max-total')) || 6;
        var existingCount = parseInt(dropZone.getAttribute('data-existing-count')) || 0;
        var files = [];

        dropZone.addEventListener('click', function() {
            galleryInput.click();
        });

        galleryInput.addEventListener('change', function() {
            handleFiles(galleryInput.files);
        });

        function handleFiles(newFiles) {
            for (var i = 0; i < newFiles.length; i++) {
                var f = newFiles[i];
                if (existingCount + files.length >= maxTotal) {
                    alert('Maksimal ' + maxTotal + ' foto total!');
                    break;
                }
                if (!f.type.startsWith('image/')) continue;
                files.push(f);
            }
            renderPreviews();
        }

        function renderPreviews() {
            previewGrid.innerHTML = '';
            for (var i = 0; i < files.length; i++) {
                (function(index) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        var div = document.createElement('div');
                        div.className = 'relative rounded-xl overflow-hidden border border-green-500/30 bg-green-500/5';

                        var img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-full h-36 object-cover';
                        div.appendChild(img);

                        var badge = document.createElement('div');
                        badge.className = 'absolute top-2 left-2 bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full';
                        badge.textContent = 'BARU';
                        div.appendChild(badge);

                        var removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'absolute top-2 right-2 bg-red-500/80 text-white p-1.5 rounded-full hover:bg-red-500';
                        removeBtn.innerHTML = '<span class="material-symbols-outlined text-[14px]">close</span>';
                        removeBtn.addEventListener('click', function() {
                            removeFile(index);
                        });
                        div.appendChild(removeBtn);

                        previewGrid.appendChild(div);
                    };
                    reader.readAsDataURL(files[index]);
                })(i);
            }

            var dt = new DataTransfer();
            for (var j = 0; j < files.length; j++) {
                dt.items.add(files[j]);
            }
            galleryInput.files = dt.files;
        }

        window.removeFile = function(index) {
            files.splice(index, 1);
            renderPreviews();
        };
    })();
</script>
@endsection