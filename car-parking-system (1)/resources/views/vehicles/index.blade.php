@extends('layouts.app')

@section('content')
<style>
    .card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        transition: transform 0.25s ease;
    }
    .card:hover {
        transform: translateY(-4px);
    }
    .table th, .table td {
        vertical-align: middle !important;
    }
    .btn {
        border-radius: 10px;
        font-weight: 500;
    }
    .btn-primary {
        background-color: var(--primary);
        border: none;
    }
    .btn-warning {
        color: #fff;
    }
    .btn-danger {
        color: #fff;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">🚘 Vehicle Management</h3>
            <a href="{{ route('vehicles.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle"></i> Add Vehicle
            </a>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-car-front-fill me-2"></i> Vehicle List</span>
                <span class="badge bg-light text-dark">{{ $vehicles->count() }} Total</span>
            </div>

            <div class="card-body">
                @if($vehicles->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Plate Number</th>
                                <th>Owner Name</th>
                                <th>Check-in Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vehicles as $vehicle)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $vehicle->plate_number }}</td>
                                <td>{{ $vehicle->owner_name }}</td>
                                <td>{{ $vehicle->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    @if($vehicle->status == 'checked_in')
                                        <span class="badge bg-success">Checked In</span>
                                    @else
                                        <span class="badge bg-secondary">Checked Out</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this vehicle?')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-center text-muted my-3">No vehicles found yet.</p>
                @endif
            </div>
        </div>

        <footer class="mt-5 text-center text-muted">
            © {{ date('Y') }} Smart Parking — Crafted with 💙 by Arslan
        </footer>
    </div>
</div>
@endsection
