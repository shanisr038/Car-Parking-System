@extends('layouts.app')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <h3 class="fw-bold mb-4">👤 Profile Settings</h3>

        <!-- Flash Messages -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm p-3 mb-3" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm p-3 mb-3" role="alert">
            ❌ Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row">
            <div class="col-md-7">
                <!-- Profile Update Card -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <span>🧾 Update Profile</span>
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light">← Back</a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="form-control" required>
                            </div>
                            <button class="btn btn-primary w-100">Update Profile</button>
                        </form>
                    </div>
                </div>

                <!-- Password Update Card -->
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">🔑 Change Password</div>
                    <div class="card-body">
                        <form action="{{ route('profile.password') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <button class="btn btn-success w-100">Update Password</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <footer class="mt-5">
            © {{ date('Y') }} Smart Parking — Crafted with 💙 by Arslan
        </footer>
    </div>
</div>
@endsection
