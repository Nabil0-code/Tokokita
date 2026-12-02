<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Mengelola operasi CRUD untuk inventaris produk toko beserta relasinya ke kategori.
 */
class ProductController extends Controller
{
    /**
     * Menampilkan daftar seluruh produk terbaru beserta informasi kategorinya.
     */
    public function index()
    {
        // Eager loading relasi 'category' untuk mencegah masalah N+1 query saat merender tabel
        $products = Product::with('category')->latest()->get();

        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan formulir penambahan produk baru dengan pilihan kategori terurut abjad.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Memvalidasi aturan bisnis produk dan menyimpannya ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'], // Pastikan ID kategori terdaftar di tabel categories
            'sku'         => ['required', 'string', 'max:30', 'unique:products,sku'], // Kode SKU wajib unik per produk
            'name'        => ['required', 'string', 'max:150'],
            'price'       => ['required', 'integer', 'min:100'], // Harga minimal Rp 100
            'stock'       => ['required', 'integer', 'min:0'],   // Stok tidak boleh bernilai negatif
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah data produk (Route Model Binding).
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Memvalidasi dan memperbarui data produk yang sudah ada.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            // Abaikan ID produk saat ini agar validasi unique tidak menolak kode SKU miliknya sendiri
            'sku'         => ['required', 'string', 'max:30', 'unique:products,sku,' . $product->id],
            'name'        => ['required', 'string', 'max:150'],
            'price'       => ['required', 'integer', 'min:100'],
            'stock'       => ['required', 'integer', 'min:0'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus data produk dari inventaris toko.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}