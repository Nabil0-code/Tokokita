<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

/**
 * Mengelola penyajian data ringkasan statistik dan aktivitas terbaru pada halaman Dashboard.
 */
class DashboardController extends Controller
{
    /**
     * Mengambil metrik utama toko dan 5 transaksi pesanan terakhir.
     */
    public function index()
    {
        return view('dashboard', [
            'totalCategories' => Category::count(),
            'totalProducts'   => Product::count(),
            'totalCustomers'  => Customer::count(),

            // Hitung total pendapatan hanya dari pesanan yang valid (mengecualikan status Dibatalkan)
            'totalRevenue'    => Order::where('status', '!=', 'Dibatalkan')->sum('total_price'),

            // Eager loading relasi product & customer untuk mencegah masalah N+1 query pada tabel ringkasan
            'recentOrders'    => Order::with(['product', 'customer'])->latest()->take(5)->get(),
        ]);
    }
}