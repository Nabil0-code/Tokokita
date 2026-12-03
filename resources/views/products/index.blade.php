@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Data Produk Toko</h4>
        <p class="text-muted small mb-0">Kelola daftar barang, harga jual, dan ketersediaan stok.</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary px-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

{{-- Filter Kategori --}}
<div class="card mb-3">
    <div class="card-body py-2.5">
        <form action="{{ route('products.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <label for="category_id" class="col-form-label small fw-semibold text-muted">
                    <i class="bi bi-funnel me-1"></i> Filter Kategori:
                </label>
            </div>
            <div class="col-md-4">
                <select name="category_id" id="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if(request('category_id'))
                <div class="col-auto">
                    <a href="{{ route('products.index') }}" class="btn btn-light border btn-sm">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

{{-- Tabel Data Produk --}}
<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace">{{ $product->sku }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $product->name }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary">{{ $product->category->name }}</span>
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            @if($product->stock > 0)
                                <span class="badge bg-success-subtle text-success">
                                    <i class="bi bi-check2 me-1"></i>{{ $product->stock }} unit
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">Habis</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-warning text-dark">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            Belum ada data produk untuk kategori ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection