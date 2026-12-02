<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Mengisi data awal (dummy data) ke seluruh tabel untuk kebutuhan pengujian dan demonstrasi aplikasi.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan proses pengisian data awal secara berurutan sesuai ketergantungan relasi tabel.
     */
    public function run(): void
    {
        // 1. Akun kasir default untuk pengujian login
        $admin = User::create([
            'name'     => 'Kasir Utama',
            'email'    => 'kasir@tokokita.test',
            'password' => Hash::make('password123'),
        ]);

        // 2. Data master kategori produk
        $catMinuman = Category::create([
            'name'        => 'Makanan & Minuman',
            'description' => 'Produk konsumsi siap saji dan minuman kemasan.',
        ]);

        $catAtk = Category::create([
            'name'        => 'Alat Tulis Kantor',
            'description' => 'Buku tulis, pulpen, kertas HVS, dan perlengkapan kantor.',
        ]);

        $catElektronik = Category::create([
            'name'        => 'Aksesoris Elektronik',
            'description' => 'Kabel data, baterai, dan perlengkapan gadget.',
        ]);

        // 3. Data master produk yang terhubung ke masing-masing category_id
        $prod1 = Product::create([
            'category_id' => $catMinuman->id,
            'sku'         => 'PRD-001',
            'name'        => 'Kopi Susu Botol 250ml',
            'price'       => 15000,
            'stock'       => 25,
        ]);

        $prod2 = Product::create([
            'category_id' => $catAtk->id,
            'sku'         => 'PRD-002',
            'name'        => 'Buku Catatan Hardcover A5',
            'price'       => 28000,
            'stock'       => 15,
        ]);

        Product::create([
            'category_id' => $catElektronik->id,
            'sku'         => 'PRD-003',
            'name'        => 'Kabel Data USB Type-C Fast Charging',
            'price'       => 45000,
            'stock'       => 12,
        ]);

        // 4. Data master pelanggan terdaftar
        $cust1 = Customer::create([
            'code'    => 'PLG-001',
            'name'    => 'Budi Santoso',
            'phone'   => '081234567890',
            'address' => 'Jl. Merdeka No. 12, Bandung',
        ]);

        $cust2 = Customer::create([
            'code'    => 'PLG-002',
            'name'    => 'Siti Aminah',
            'phone'   => '082198765432',
            'address' => 'Jl. Dago Asri No. 45, Bandung',
        ]);

        // 5. Sampel transaksi pesanan yang menghubungkan tabel products, customers, dan users
        Order::create([
            'product_id'  => $prod1->id,
            'customer_id' => $cust1->id,
            'user_id'     => $admin->id,
            'quantity'    => 3,
            'total_price' => 45000, // 3 x Rp 15.000
            'order_date'  => now()->subDay()->toDateString(),
            'status'      => 'Selesai',
        ]);

        Order::create([
            'product_id'  => $prod2->id,
            'customer_id' => $cust2->id,
            'user_id'     => $admin->id,
            'quantity'    => 2,
            'total_price' => 56000, // 2 x Rp 28.000
            'order_date'  => now()->toDateString(),
            'status'      => 'Diproses',
        ]);
    }
}