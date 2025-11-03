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
        transform: translateY(-3px);
    }
    .card-header {
        border-radius: 18px 18px 0 0;
        background: linear-gradient(90deg, #111827, #1e3a8a);
        color: white;
        font-weight: 600;
    }
    .form-label {
        font-weight: 500;
    }
    .btn-primary {
        border-radius: 8px;
    }
    .btn-secondary {
        border-radius: 8px;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        <h3 class="fw-bold mb-4">🚘 Vehicle Check-In</h3>

        <div class="card">
            <div class="card-header">Enter Vehicle Details</div>
            <div class="card-body">
                <form action="{{ route('checkin') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Owner Name</label>
                        <input type="text" name="owner_name" class="form-control" placeholder="Enter owner's name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Vehicle Plate Number</label>
                        <input type="text" name="plate_number" class="form-control" placeholder="Enter plate number" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Parking Slot</label>
                        <select name="slot_id" class="form-select" required>
                            <option value="">-- Choose Slot --</option>
                            @foreach($availableSlots as $slot)
                                <option value="{{ $slot->id }}">{{ $slot->slot_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary me-2">Check In</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>

        <footer class="mt-5 text-center text-muted">
            © {{ date('Y') }} Smart Parking — Designed with 💙 by Arslan
        </footer>
    </div>
</div>
@endsection
