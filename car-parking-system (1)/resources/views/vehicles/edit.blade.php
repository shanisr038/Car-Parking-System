@extends('layouts.app')

@section('content')
<style>
    .card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        transition: transform 0.25s ease;
        background: #fff;
    }

    .card:hover {
        transform: translateY(-4px);
    }

    .form-control {
        border-radius: 12px;
        border: 1px solid #ddd;
        padding: 10px 14px;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }

    .btn {
        border-radius: 10px;
        font-weight: 500;
        padding: 8px 18px;
    }

    .btn-success {
        background-color: #16a34a;
        border: none;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
    }

    label.form-label {
        font-weight: 600;
        color: #333;
    }

    .card-header i {
        margin-right: 8px;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold"><i class="bi bi-pencil-square text-success"></i> Edit Vehicle</h3>
            <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card p-4">
            <div class="card-header bg-dark text-white rounded mb-3">
                <i class="bi bi-car-front"></i> Update Vehicle Details
            </div>

            <div class="card-body">
                <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Plate Number</label>
                            <input type="text" name="plate_number" value="{{ $vehicle->plate_number }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Owner Name</label>
                            <input type="text" name="owner_name" value="{{ $vehicle->owner_name }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Update Vehicle
                        </button>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <footer class="mt-5 text-center text-muted">
            © {{ date('Y') }} Smart Parking — Crafted with 💚 by Arslan
        </footer>
    </div>
</div>
@endsection
