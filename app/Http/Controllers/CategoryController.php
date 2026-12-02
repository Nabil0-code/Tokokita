<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

/**
 * Mengelola operasi CRUD (Create, Read, Update, Delete) untuk data kategori produk.
 */
class CategoryController extends Controller
{
    /**
     * Menampilkan daftar seluruh kategori beserta total produk di dalamnya.
     */
    public function index()
    {
        // withCount menghitung jumlah relasi produk secara efisien dalam satu query (menghindari N+1)
        $categories = Category::withCount('products')->latest()->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Menampilkan formulir pembuatan kategori baru.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Memvalidasi dan menyimpan data kategori baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah data untuk kategori yang dipilih (Route Model Binding).
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Memvalidasi dan memperbarui data kategori yang sudah ada.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            // Abaikan ID kategori saat ini pada pengecekan unique agar tidak bentrok dengan namanya sendiri
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori beserta seluruh produk terkait (cascadeOnDelete pada migration).
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}