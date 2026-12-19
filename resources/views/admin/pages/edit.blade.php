@extends('admin.layouts.app')
@section('title', 'Edit Halaman')
@section('page-title', 'Edit Halaman')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Konten / Pages</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Edit Halaman: {{ $page->title }}</h1>
</div>

<div class="admin-card p-5 sm:p-6 max-w-3xl">
    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="admin-label">Judul Halaman</label>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" class="admin-input" required>
        </div>

        <div>
            <label class="admin-label">Slug (URL)</label>
            <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" class="admin-input font-mono" required>
            <p class="text-[11px] text-outline mt-1.5">
                Hanya huruf kecil, angka, dan tanda hubung (-). Contoh: about-us
            </p>
        </div>

        <div>
            <label class="admin-label">Gambar Sampul (opsional)</label>
            @if($page->image)
            <div class="flex items-center gap-3 mb-3">
                <img src="{{ Storage::url($page->image) }}" alt="{{ $page->title }}" class="w-32 h-20 rounded-lg object-cover border border-outline-variant/20">
                <p class="text-xs text-outline">Gambar saat ini</p>
            </div>
            @endif
            <input type="file" name="image" accept="image/*"
                class="admin-input file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-surface-container-high file:text-on-surface-var file:text-xs">
            <p class="text-[11px] text-outline mt-1.5">Kosongkan jika tidak ingin mengganti gambar. Maks 2MB.</p>
        </div>

        <div>
            <label class="admin-label">Isi Halaman</label>
            <textarea name="content" rows="10" class="admin-input" required>{{ old('content', $page->content) }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
                Update Halaman
            </button>
            <a href="{{ route('admin.pages.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-on-surface-var text-center">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
