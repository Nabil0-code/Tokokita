@extends('layouts.app')
@section('content')
<div class="card border-0 shadow-sm col-md-6 mx-auto">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Catat Transaksi Pesanan Baru</h5>
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->code }} - {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Produk (Hanya Stok Tersedia)</label>
                <select name="product_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah Beli (Unit)</label>
                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" class="form-control" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Transaksi</label>
                <input type="date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Pesanan</label>
                <select name="status" class="form-select" required>
                    <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Diproses" {{ old('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Dibatalkan" {{ old('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-dark">Simpan Transaksi</button>
        </form>
    </div>
</div>
@endsection