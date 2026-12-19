@extends('admin.layouts.app')
@section('title', 'Edit Brand')
@section('page-title', 'Edit Brand')

@section('content')

<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Katalog / Brands</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Edit Brand: {{ $brand->name }}</h1>
</div>

<div class="admin-card p-5 sm:p-6 max-w-2xl">
    <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="admin-label">Nama Brand</label>
            <input type="text" name="name" value="{{ old('name', $brand->name) }}"
                class="admin-input">
        </div>

        <div>
            <label class="admin-label">Logo Brand</label>

            @if($brand->logo)
            <div class="flex items-center gap-3 mb-3">
                <img src="{{ Storage::url($brand->logo) }}" alt="{{ $brand->name }}" class="w-16 h-16 rounded-lg object-cover border border-outline-variant/40">
                <span class="text-xs text-outline">Logo saat ini</span>
            </div>
            @endif

            <input type="file" name="logo" accept="image/*"
                class="admin-input file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-surface-container-high file:text-on-surface-var file:text-xs">
            <p class="text-[11px] text-outline mt-1.5">Kosongkan jika tidak ingin mengganti logo. Format: JPG, PNG, WEBP. Maks 1MB.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
                Update Brand
            </button>
            <a href="{{ route('admin.brands.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-on-surface-var text-center">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
