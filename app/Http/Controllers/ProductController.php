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
     * Menampilkan daftar seluruh produk (dengan opsi filter kategori).
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        // Filter produk jika parameter category_id dipilih pada dropdown
        $products = Product::with('category')
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->latest()
            ->get();

        return view('products.index', compact('products', 'categories'));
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
            'category_id' => ['required', 'exists:categories,id'],
            'sku'         => ['required', 'string', 'max:30', 'unique:products,sku'],
            'name'        => ['required', 'string', 'max:150'],
            'price'       => ['required', 'integer', 'min:100'],
            'stock'       => ['required', 'integer', 'min:0'],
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