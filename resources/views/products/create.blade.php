@extends('layouts.app')
@section('content')
<div class="card border-0 shadow-sm col-md-6 mx-auto">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Produk Baru</h5>
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Kode SKU (Unik)</label>
                <input type="text" name="sku" value="{{ old('sku') }}" class="form-control" placeholder="Contoh: PRD-004" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" class="form-control" min="100" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok Awal</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-control" min="0" required>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-dark">Simpan</button>
        </form>
    </div>
</div>
@endsection