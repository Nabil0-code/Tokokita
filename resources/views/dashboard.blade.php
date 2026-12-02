@extends('layouts.app')
@section('content')
<h4 class="fw-bold mb-3">Ringkasan Toko</h4>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Kategori Produk</div>
            <h3 class="fw-bold mb-0">{{ $totalCategories }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Jenis Produk</div>
            <h3 class="fw-bold text-primary mb-0">{{ $totalProducts }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Pelanggan Terdaftar</div>
            <h3 class="fw-bold text-success mb-0">{{ $totalCustomers }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Total Pendapatan</div>
            <h4 class="fw-bold text-dark mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">5 Transaksi Pesanan Terbaru</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>Pelanggan</th><th>Produk</th><th>Qty</th><th>Total Harga</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td>{{ $order->order_date }}</td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->product->name }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-{{ $order->status == 'Selesai' ? 'success' : ($order->status == 'Diproses' ? 'warning text-dark' : 'danger') }}">
                            {{ $order->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection