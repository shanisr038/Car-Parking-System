@extends('layouts.app')

@section('content')
<style>
    /* Card & Form Styles */
    .card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        background: #fff;
        transition: all 0.25s ease;
    }

    .card:hover { transform: translateY(-3px); }

    .card-header {
        border-radius: 18px 18px 0 0;
        font-weight: 600;
        font-size: 1.1rem;
        background: linear-gradient(90deg, #111827, #1e3a8a);
        color: #fff;
    }

    label { font-weight: 500; color: #374151; }

    .form-control {
        border-radius: 10px;
        border: 1px solid #d1d5db;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
    }

    .btn {
        border-radius: 10px;
        font-weight: 500;
        padding: 8px 20px;
        transition: all 0.3s ease;
    }

    .btn-success { background-color: #16a34a; border: none; }
    .btn-success:hover { background-color: #15803d; }

    .btn-secondary { background-color: #6b7280; border: none; }
    .btn-secondary:hover { background-color: #4b5563; }
</style>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold"><i class="bi bi-pencil-square"></i> Edit Parking Slot</h3>
            <a href="{{ route('slots.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="bi bi-square-fill"></i> Update Slot
            </div>
            <div class="card-body">
                <form action="{{ route('slots.update', $slot) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Slot Number</label>
                        <input type="text" name="slot_number" value="{{ $slot->slot_number }}" class="form-control" placeholder="Enter slot number" required>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Update Slot
                        </button>
                        <a href="{{ route('slots.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
