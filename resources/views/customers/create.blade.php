@extends('layouts.app')
@section('content')
<div class="card border-0 shadow-sm col-md-6 mx-auto">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Pelanggan Baru</h5>
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kode Pelanggan (Unik)</label>
                <input type="text" name="code" value="{{ old('code') }}" class="form-control" placeholder="Contoh: PLG-003" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="0812xxxxxxxx">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
            </div>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-dark">Simpan</button>
        </form>
    </div>
</div>
@endsection