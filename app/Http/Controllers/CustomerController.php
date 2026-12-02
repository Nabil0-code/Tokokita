<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

/**
 * Mengelola operasi CRUD untuk data master pelanggan terdaftar di toko.
 */
class CustomerController extends Controller
{
    /**
     * Menampilkan daftar seluruh pelanggan beserta jumlah riwayat transaksinya.
     */
    public function index()
    {
        // withCount menghitung total transaksi per pelanggan dalam satu query efisien
        $customers = Customer::withCount('orders')->latest()->get();

        return view('customers.index', compact('customers'));
    }

    /**
     * Menampilkan formulir pendaftaran pelanggan baru.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Memvalidasi dan menyimpan data pelanggan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'    => ['required', 'string', 'max:20', 'unique:customers,code'], // Kode pelanggan wajib unik
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah data pelanggan (Route Model Binding).
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Memvalidasi dan memperbarui data pelanggan yang sudah ada.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            // Abaikan ID pelanggan saat ini pada pengecekan unique kode pelanggan
            'code'    => ['required', 'string', 'max:20', 'unique:customers,code,' . $customer->id],
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus data pelanggan beserta riwayat pesanannya (cascadeOnDelete).
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}