@extends('layouts.app')
@section('content')
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-1">TokoKita</h4>
                <p class="text-muted text-center small mb-4">Masuk ke Sistem Kasir Toko</p>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="kasir@tokokita.test" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Login</button>
                </form>
                <div class="text-center mt-3 small">
                    Belum punya akun kasir? <a href="{{ route('register') }}">Daftar</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection