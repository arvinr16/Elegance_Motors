@extends('admin.layouts.app')
@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori Baru')

@section('content')

<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Konten / Categories</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Tambah Kategori Baru</h1>
</div>

<div class="admin-card p-5 sm:p-6 max-w-xl">
    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="admin-label">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name') }}"
                placeholder="Contoh: Technical Review"
                class="admin-input">
            <p class="text-[11px] text-outline mt-1.5">Slug akan dibuat otomatis dari nama kategori.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
                Simpan Kategori
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-on-surface-var text-center">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
