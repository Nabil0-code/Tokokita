@extends('layouts.app')
@section('content')
<div class="card border-0 shadow-sm col-md-6 mx-auto">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Edit Data Pelanggan</h5>
        <form action="{{ route('customers.update', $customer) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kode Pelanggan</label>
                <input type="text" name="code" value="{{ old('code', $customer->code) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $customer->address) }}</textarea>
            </div>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-dark">Perbarui</button>
        </form>
    </div>
</div>
@endsection