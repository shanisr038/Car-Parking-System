@extends('layouts.app')

@section('content')
<div class="main-content d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-4">
        <div class="card shadow-lg rounded-4">
            <div class="card-header bg-dark text-white text-center fs-5">
                🔐 Admin Login
            </div>
            <div class="card-body p-4">

                <!-- Flash Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
                    ✅ {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                    ❌ {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-3">Login</button>
                </form>

                <div class="mt-3 text-center">
                    <a href="{{ route('forgot.password') }}" class="text-decoration-none">Forgot Password?</a><br>
                    <a href="{{ route('register') }}" class="text-decoration-none">Create Account</a>
                </div>
            </div>
        </div>

        <footer class="text-center mt-4 text-muted">
            © {{ date('Y') }} Smart Parking — Crafted with 💙 by Arslan
        </footer>
    </div>
</div>
@endsection
