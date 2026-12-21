@extends('admin.layouts.app')
@section('title', 'Edit Vehicle')
@section('page-title', 'Edit Vehicle')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Catalog / Cars</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Edit Vehicle: {{ $car->name }}</h1>
</div>

<form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="admin-card p-5 sm:p-6">
        <h3 class="text-primary font-bold mb-4">Vehicle Details</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <div>
                <label class="admin-label">Brand <span class="text-metallic-start">*</span></label>
                <select name="brand_id" class="admin-input" required>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id', $car->brand_id) == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Car Advisor Segment</label>
                <select name="car_type_id" class="admin-input">
                    <option value="">-- Select Segment --</option>
                    @foreach($carTypes ?? [] as $type)
                    <option value="{{ $type->id }}" {{ old('car_type_id', $car->car_type_id) == $type->id ? 'selected' : '' }}>
                        {{ $type->code }} - {{ $type->display_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Vehicle Name <span class="text-metallic-start">*</span></label>
                <input type="text" name="name" value="{{ old('name', $car->name) }}" class="admin-input" required>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Price (IDR) <span class="text-metallic-start">*</span></label>
                <input type="number" name="price" value="{{ old('price', $car->price) }}" class="admin-input" required min="0">
            </div>
            <div>
                <label class="admin-label">Year <span class="text-metallic-start">*</span></label>
                <input type="number" name="year" value="{{ old('year', $car->year) }}" min="1990" max="{{ date('Y') }}" class="admin-input" required>
            </div>
            <div class="sm:col-span-2 md:col-span-1">
                <label class="admin-label">Status <span class="text-metallic-start">*</span></label>
                <select name="status" class="admin-input" required>
                    <option value="available" {{ old('status', $car->status) == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="sold" {{ old('status', $car->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Transmission</label>
                <select name="transmission" class="admin-input">
                    <option value="">-- Select --</option>
                    <option value="Manual" {{ old('transmission', $car->transmission) == 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="Automatic" {{ in_array(old('transmission', $car->transmission), ['Automatic', 'Matic']) ? 'selected' : '' }}>Automatic</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Fuel Type</label>
                @php $currentFuel = old('fuel_type', $car->fuel_label); @endphp
                <select name="fuel_type" class="admin-input">
                    <option value="">-- Select --</option>
                    @foreach(['Gasoline', 'Diesel', 'Hybrid', 'Electric (EV)'] as $fuel)
                    <option value="{{ $fuel }}" {{ $currentFuel == $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Seating Capacity</label>
                <input type="number" name="seats" value="{{ old('seats', $car->seats) }}" min="2" max="16" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Mileage (km)</label>
                <input type="number" name="mileage" value="{{ old('mileage', $car->mileage) }}" min="0" class="admin-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Engine Capacity (Optional)</label>
                <input type="text" name="engine_capacity" value="{{ old('engine_capacity', $car->engine_capacity) }}" placeholder="e.g. 2.5L Hybrid" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Short Specs Summary (Optional)</label>
                <input type="text" name="short_specs" value="{{ old('short_specs', $car->short_specs) }}" placeholder="e.g. 2.5L Hybrid • Captain Seats • 7 Seats" class="admin-input">
            </div>
        </div>

        <div class="mt-4 sm:mt-5">
            <label class="admin-label">Description <span class="text-metallic-start">*</span></label>
            <textarea name="description" rows="4" class="admin-input" required>{{ old('description', $car->display_description) }}</textarea>
        </div>
    </div>

    <div class="admin-card p-5 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-primary font-bold">Photo Gallery ({{ $car->images->count() }} / 6)</h3>
                <p class="text-[11px] text-outline mt-1">Manage vehicle photos. Click the star icon to set the primary photo, or the trash icon to delete.</p>
            </div>
        </div>

        @if($car->images->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 mb-6">
            @foreach($car->images as $img)
            <div class="relative group rounded-xl overflow-hidden border {{ $img->is_primary ? 'border-metallic-start ring-2 ring-metallic-start/30' : 'border-outline-variant/20' }}">
                <img src="{{ $img->image_url }}" alt="Vehicle photo" class="w-full h-32 sm:h-36 object-cover">

                @if($img->is_primary)
                <div class="absolute top-2 left-2 bg-metallic-start text-white text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                    <span class="material-symbols-outlined text-[12px]">star</span> PRIMARY
                </div>
                @endif

                <div class="absolute inset-0 bg-black/35 sm:bg-black/0 sm:group-hover:bg-black/50 transition-all flex items-end sm:items-center justify-end sm:justify-center gap-2 p-2 sm:p-0 opacity-100 sm:opacity-0 sm:group-hover:opacity-100">
                    @if(!$img->is_primary)
                    <button type="button"
                        data-action-url="{{ route('admin.car-images.setPrimary', $img) }}"
                        data-action-method="PATCH"
                        class="btn-gallery-action bg-black/60 sm:bg-white/20 hover:bg-white/40 text-white p-2 rounded-full transition-colors"
                        title="Set as Primary Photo">
                        <span class="material-symbols-outlined text-[18px] block">star_outline</span>
                    </button>
                    @endif

                    <button type="button"
                        data-action-url="{{ route('admin.car-images.delete', $img) }}"
                        data-action-method="DELETE"
                        data-confirm="Delete this photo?"
                        class="btn-gallery-action bg-red-500/80 sm:bg-red-500/60 hover:bg-red-500 text-white p-2 rounded-full transition-colors"
                        title="Delete Photo">
                        <span class="material-symbols-outlined text-[18px] block">delete</span>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-outline text-sm mb-6">
            No photos uploaded yet. Add new photos below.
        </div>
        @endif

        <div class="border-t border-outline-variant/20 pt-6">
            <h4 class="text-primary font-bold mb-3">Upload Additional Photos (Optional)</h4>
            <div id="dropZone"
                data-max-total="6"
                data-existing-count="{{ $car->images->count() }}"
                class="border-2 border-dashed border-outline-variant/30 rounded-xl p-6 text-center hover:border-metallic-start/50 transition-colors cursor-pointer mb-4">
                <span class="material-symbols-outlined text-3xl text-outline mb-2">add_photo_alternate</span>
                <p class="text-sm text-on-surface-var">Click to upload new photos</p>
                <p class="text-[11px] text-outline mt-1">Up to {{ 6 - $car->images->count() }} additional photos</p>
                <input type="file" name="gallery[]" id="galleryInput" accept="image/*" multiple class="hidden">
            </div>
            <div id="previewGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4"></div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
            UPDATE VEHICLE
        </button>
        <a href="{{ route('admin.cars.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-center">
            Cancel
        </a>
    </div>
</form>

<script>
    (function() {
        var csrfMeta = document.querySelector('meta[name="csrf-token"]');
        var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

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

        var dropZone = document.getElementById('dropZone');
        var galleryInput = document.getElementById('galleryInput');
        var previewGrid = document.getElementById('previewGrid');

        if (!dropZone || !galleryInput || !previewGrid) return;

        var maxTotal = parseInt(dropZone.getAttribute('data-max-total'), 10) || 6;
        var existingCount = parseInt(dropZone.getAttribute('data-existing-count'), 10) || 0;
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
                    alert('Maximum ' + maxTotal + ' photos in total.');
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
                        img.className = 'w-full h-32 sm:h-36 object-cover';
                        div.appendChild(img);

                        var badge = document.createElement('div');
                        badge.className = 'absolute top-2 left-2 bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full';
                        badge.textContent = 'NEW';
                        div.appendChild(badge);

                        var removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'absolute top-2 right-2 bg-red-500/80 text-white p-1.5 rounded-full hover:bg-red-500';
                        removeBtn.innerHTML = '<span class="material-symbols-outlined text-[14px] block">close</span>';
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
