@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Transaksi Pesanan</h4>
    <a href="{{ route('orders.create') }}" class="btn btn-dark">+ Catat Pesanan Baru</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Kasir</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                    <td class="fw-semibold">{{ $order->customer->name }}</td>
                    <td>{{ $order->product->name }}</td>
                    <td>{{ $order->quantity }} unit</td>
                    <td class="fw-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="small text-muted">{{ $order->user->name }}</td>
                    <td>
                        @php
                            $badge = match($order->status) {
                                'Selesai'    => 'success',
                                'Diproses'   => 'warning text-dark',
                                'Dibatalkan' => 'danger',
                            };
                        @endphp
                        <span class="badge bg-{{ $badge }}">{{ $order->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Status</a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-3">Belum ada transaksi pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection