@extends('admin.layouts.app')
@section('title', 'Brands')
@section('page-title', 'Vehicle Brands')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Catalog</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Vehicle Brands</h1>
    </div>
    <a href="{{ route('admin.brands.create') }}" class="btn-metallic px-5 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white flex items-center justify-center gap-2 w-full sm:w-auto">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Add Brand
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[540px]">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Logo</th>
                    <th>Brand Name</th>
                    <th>Vehicles</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                <tr>
                    <td class="font-mono text-xs text-outline">{{ $loop->iteration + ($brands->currentPage()-1) * $brands->perPage() }}</td>
                    <td>
                        @if($brand->logo)
                        <img src="{{ Storage::url($brand->logo) }}" alt="{{ $brand->name }}" class="w-10 h-10 rounded-lg object-cover border border-outline-variant/40">
                        @else
                        <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center">
                            <span class="material-symbols-outlined text-[16px] text-outline">image</span>
                        </div>
                        @endif
                    </td>
                    <td class="font-medium text-primary">{{ $brand->name }}</td>
                    <td>
                        <span class="font-mono text-xs text-on-surface-var">{{ $brand->cars_count }} {{ $brand->cars_count === 1 ? 'unit' : 'units' }}</span>
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.brands.edit', $brand) }}" class="btn-edit">Edit</a>
                            <button
                                type="button"
                                class="btn-danger"
                                data-url="{{ route('admin.brands.destroy', $brand) }}"
                                data-message='Delete brand "{{ $brand->name }}"? This action cannot be undone.'
                                onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-10 text-outline text-sm">
                        No brands found. Click "Add Brand" to create one.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($brands->hasPages())
<div class="mt-5 pagination">
    {{ $brands->links() }}
</div>
@endif
@endsection
