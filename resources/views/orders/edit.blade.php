@extends('layouts.app')
@section('content')
<div class="card border-0 shadow-sm col-md-6 mx-auto">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Perbarui Status Pesanan</h5>

        <div class="bg-light p-3 rounded mb-3 small">
            <div><strong>Pelanggan:</strong> {{ $order->customer->name }}</div>
            <div><strong>Produk:</strong> {{ $order->product->name }} ({{ $order->quantity }} unit)</div>
            <div><strong>Total Bayar:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
        </div>

        <form action="{{ route('orders.update', $order) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Tanggal Transaksi</label>
                <input type="date" name="order_date" value="{{ old('order_date', $order->order_date) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Pesanan</label>
                <select name="status" class="form-select" required>
                    <option value="Diproses" {{ old('status', $order->status) == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Selesai" {{ old('status', $order->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ old('status', $order->status) == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                <div class="form-text">Mengubah status ke "Dibatalkan" akan otomatis mengembalikan stok produk.</div>
            </div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection