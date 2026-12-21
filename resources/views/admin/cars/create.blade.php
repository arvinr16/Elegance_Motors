@extends('admin.layouts.app')
@section('title', 'Add Vehicle')
@section('page-title', 'Add New Vehicle')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Catalog / Cars</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Add New Vehicle</h1>
</div>

<form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div class="admin-card p-5 sm:p-6">
        <h3 class="text-primary font-bold mb-4">Vehicle Details</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <div>
                <label class="admin-label">Brand <span class="text-metallic-start">*</span></label>
                <select name="brand_id" class="admin-input" required>
                    <option value="">-- Select Brand --</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                    @endforeach
                </select>
                @error('brand_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="admin-label">Car Advisor Segment</label>
                <select name="car_type_id" class="admin-input">
                    <option value="">-- Select Segment --</option>
                    @foreach($carTypes ?? [] as $type)
                    <option value="{{ $type->id }}" {{ old('car_type_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->code }} - {{ $type->display_name }}
                    </option>
                    @endforeach
                </select>
                @error('car_type_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="admin-label">Vehicle Name <span class="text-metallic-start">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Alphard HEV" class="admin-input" required>
                @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Price (IDR) <span class="text-metallic-start">*</span></label>
                <input type="number" name="price" value="{{ old('price') }}" placeholder="450000000" class="admin-input" required>
                @error('price')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="admin-label">Year <span class="text-metallic-start">*</span></label>
                <input type="number" name="year" value="{{ old('year', date('Y')) }}" min="1990" max="{{ date('Y') }}" class="admin-input" required>
            </div>
            <div class="sm:col-span-2 md:col-span-1">
                <label class="admin-label">Status <span class="text-metallic-start">*</span></label>
                <select name="status" class="admin-input" required>
                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Transmission</label>
                <select name="transmission" class="admin-input">
                    <option value="">-- Select --</option>
                    <option value="Manual" {{ old('transmission') == 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="Automatic" {{ in_array(old('transmission'), ['Automatic', 'Matic']) ? 'selected' : '' }}>Automatic</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Fuel Type</label>
                <select name="fuel_type" class="admin-input">
                    <option value="">-- Select --</option>
                    @foreach(['Gasoline', 'Diesel', 'Hybrid', 'Electric (EV)'] as $fuel)
                    <option value="{{ $fuel }}" {{ old('fuel_type') == $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Seating Capacity</label>
                <input type="number" name="seats" value="{{ old('seats') }}" min="2" max="16" placeholder="5 or 7" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Mileage (km)</label>
                <input type="number" name="mileage" value="{{ old('mileage') }}" min="0" placeholder="15000" class="admin-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 mt-4 sm:mt-5">
            <div>
                <label class="admin-label">Engine Capacity (Optional)</label>
                <input type="text" name="engine_capacity" value="{{ old('engine_capacity') }}" placeholder="e.g. 2.5L Hybrid / 1.5L VTEC Turbo" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Short Specs Summary (Optional)</label>
                <input type="text" name="short_specs" value="{{ old('short_specs') }}" placeholder="e.g. 2.5L Hybrid • Captain Seats • 7 Seats" class="admin-input">
            </div>
        </div>

        <div class="mt-4 sm:mt-5">
            <label class="admin-label">Description <span class="text-metallic-start">*</span></label>
            <textarea name="description" rows="4" placeholder="Describe vehicle condition, key equipment, and provenance..." class="admin-input" required>{{ old('description') }}</textarea>
            @error('description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="admin-card p-5 sm:p-6">
        <div class="flex items-start sm:items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-primary font-bold">Photo Gallery</h3>
                <p class="text-[11px] text-outline mt-1">Upload up to 6 photos. Click the star icon to set the primary cover image.</p>
            </div>
            <span id="photoCount" class="font-mono text-xs text-outline shrink-0">0 / 6</span>
        </div>

        <input type="hidden" name="primary_index" id="primaryIndex" value="0">

        <div id="dropZone" class="border-2 border-dashed border-outline-variant/30 rounded-xl p-6 sm:p-8 text-center hover:border-metallic-start/50 transition-colors cursor-pointer mb-4">
            <span class="material-symbols-outlined text-4xl text-outline mb-2">add_photo_alternate</span>
            <p class="text-sm text-on-surface-var">Click or drag photos here</p>
            <p class="text-[11px] text-outline mt-1">JPG, PNG, WEBP &bull; Max 5MB per photo</p>
            <input type="file" name="gallery[]" id="galleryInput" accept="image/*" multiple class="hidden">
        </div>

        <div id="previewGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4"></div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
            SAVE VEHICLE
        </button>
        <a href="{{ route('admin.cars.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-center">
            Cancel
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
        if (files.length >= 6) { alert('Maximum 6 photos allowed.'); break; }
        if (!f.type.startsWith('image/')) { alert('Only image files are allowed.'); continue; }
        if (f.size > 5 * 1024 * 1024) { alert('File is too large. Maximum size is 5MB.'); continue; }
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
                    '<button type="button" onclick="setPrimary(' + index + ')" class="bg-black/60 sm:bg-white/20 hover:bg-white/40 text-white p-2 rounded-full transition-colors" title="Set as Primary Photo">' +
                    '<span class="material-symbols-outlined text-[18px] block">' + (isPrimary ? 'star' : 'star_outline') + '</span></button>' +
                    '<button type="button" onclick="removeFile(' + index + ')" class="bg-red-500/80 sm:bg-red-500/60 hover:bg-red-500 text-white p-2 rounded-full transition-colors" title="Remove Photo">' +
                    '<span class="material-symbols-outlined text-[18px] block">delete</span></button></div>' +
                    (isPrimary ? '<div class="absolute top-2 left-2 bg-metallic-start text-white text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1"><span class="material-symbols-outlined text-[12px]">star</span> PRIMARY</div>' : '');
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
