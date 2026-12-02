<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Mengelola transaksi pesanan kasir, kalkulasi total harga otomatis, dan sinkronisasi stok produk.
 */
class OrderController extends Controller
{
    /**
     * Menampilkan seluruh daftar transaksi pesanan terbaru beserta relasi produk, pelanggan, dan kasir.
     */
    public function index()
    {
        // Eager loading 3 relasi sekaligus untuk mencegah masalah N+1 query pada tabel transaksi
        $orders = Order::with(['product', 'customer', 'user'])->latest()->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * Menampilkan formulir pencatatan transaksi pesanan baru.
     */
    public function create()
    {
        // Hanya tampilkan produk yang masih memiliki stok tersedia (> 0)
        $products  = Product::where('stock', '>', 0)->orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();

        return view('orders.create', compact('products', 'customers'));
    }

    /**
     * Menyimpan transaksi baru, menghitung total harga, dan mengurangi stok produk secara atomik.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'  => ['required', 'exists:products,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'quantity'    => ['required', 'integer', 'min:1'],
            'order_date'  => ['required', 'date'],
            'status'      => ['required', 'in:Diproses,Selesai,Dibatalkan'],
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Validasi ketersediaan stok sebelum transaksi diproses
        if ($validated['status'] !== 'Dibatalkan' && $product->stock < $validated['quantity']) {
            return back()
                ->withErrors(['quantity' => "Stok produk tidak mencukupi (tersisa {$product->stock} unit)."])
                ->withInput();
        }

        // Gunakan DB::transaction agar penyimpanan order dan pengurangan stok berjalan serentak atau batal bersamaan
        DB::transaction(function () use ($validated, $product) {
            Order::create([
                'product_id'  => $product->id,
                'customer_id' => $validated['customer_id'],
                'user_id'     => Auth::id(), // Mencatat kasir yang sedang login
                'quantity'    => $validated['quantity'],
                'total_price' => $product->price * $validated['quantity'], // Kalkulasi total otomatis dari server
                'order_date'  => $validated['order_date'],
                'status'      => $validated['status'],
            ]);

            // Kurangi stok produk jika pesanan aktif (Diproses atau Selesai)
            if ($validated['status'] !== 'Dibatalkan') {
                $product->decrement('stock', $validated['quantity']);
            }
        });

        return redirect()->route('orders.index')
            ->with('success', 'Transaksi pesanan berhasil dicatat dan stok diperbarui.');
    }

    /**
     * Menampilkan formulir pembaruan status pesanan (Route Model Binding).
     */
    public function edit(Order $order)
    {
        $order->load(['product', 'customer']);

        return view('orders.edit', compact('order'));
    }

    /**
     * Memperbarui status pesanan dan menyesuaikan stok produk secara otomatis jika dibatalkan/diaktifkan kembali.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_date' => ['required', 'date'],
            'status'     => ['required', 'in:Diproses,Selesai,Dibatalkan'],
        ]);

        $product = $order->product;

        // Jika status berubah dari Dibatalkan menjadi aktif, pastikan stok mencukupi
        if ($order->status === 'Dibatalkan' && $validated['status'] !== 'Dibatalkan') {
            if ($product->stock < $order->quantity) {
                return back()->withErrors([
                    'status' => "Gagal mengaktifkan pesanan karena stok {$product->name} hanya tersisa {$product->stock} unit.",
                ]);
            }
        }

        DB::transaction(function () use ($order, $validated, $product) {
            // Kembalikan stok jika pesanan baru saja dibatalkan
            if ($order->status !== 'Dibatalkan' && $validated['status'] === 'Dibatalkan') {
                $product->increment('stock', $order->quantity);
            }

            // Kurangi kembali stok jika pesanan yang tadinya dibatalkan diaktifkan lagi
            if ($order->status === 'Dibatalkan' && $validated['status'] !== 'Dibatalkan') {
                $product->decrement('stock', $order->quantity);
            }

            $order->update($validated);
        });

        return redirect()->route('orders.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Menghapus transaksi pesanan dan mengembalikan stok produk jika pesanan belum berstatus Dibatalkan.
     */
    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            if ($order->status !== 'Dibatalkan' && $order->product) {
                $order->product->increment('stock', $order->quantity);
            }

            $order->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Data pesanan dihapus dan stok telah disesuaikan.');
    }
}