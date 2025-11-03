@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">🚗 Smart Parking Dashboard</h3>

    <!-- Dashboard Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3 border-primary">
                <div class="card-body">
                    <i class="bi bi-grid-fill display-4 text-primary mb-2"></i>
                    <h5 class="card-title">Total Slots</h5>
                    <h2 class="fw-bold">{{ $totalSlots }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3 border-danger">
                <div class="card-body">
                    <i class="bi bi-car-front-fill display-4 text-danger mb-2"></i>
                    <h5 class="card-title">Occupied Slots</h5>
                    <h2 class="fw-bold">{{ $occupied }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3 border-success">
                <div class="card-body">
                    <i class="bi bi-circle-fill display-4 text-success mb-2"></i>
                    <h5 class="card-title">Available Slots</h5>
                    <h2 class="fw-bold">{{ $available }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3 border-warning">
                <div class="card-body">
                    <i class="bi bi-calendar-day-fill display-4 text-warning mb-2"></i>
                    <h5 class="card-title">Vehicles Today</h5>
                    <h2 class="fw-bold">{{ $todayVehicles }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart-fill"></i> Vehicles Per Day (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <canvas id="vehiclesChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-currency-dollar"></i> Revenue This Month</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Parking Records Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">🚘 Active Parking Records</h5>
        </div>
        <div class="card-body table-responsive">
            @if($activeRecords->count() > 0)
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Plate Number</th>
                        <th>Owner</th>
                        <th>Slot</th>
                        <th>Entry Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activeRecords as $record)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-info text-dark">{{ $record->vehicle->plate_number }}</span></td>
                        <td>{{ $record->vehicle->owner_name }}</td>
                        <td>
                            @if($record->slot->is_occupied)
                                <span class="badge bg-danger">{{ $record->slot->slot_number }}</span>
                            @else
                                <span class="badge bg-success">{{ $record->slot->slot_number }}</span>
                            @endif
                        </td>
                        <td>{{ $record->entry_time ? \Carbon\Carbon::parse($record->entry_time)->format('d M Y H:i') : '-' }}</td>
                        <td>
                            <form action="{{ route('checkout', $record->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Checkout this vehicle?')">
                                    <i class="bi bi-box-arrow-right"></i> Check Out
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="text-muted">No active vehicles in the parking lot.</p>
            @endif
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Vehicles Chart
    const vehiclesCtx = document.getElementById('vehiclesChart').getContext('2d');
    new Chart(vehiclesCtx, {
        type: 'bar',
        data: {
            labels: @json($vehiclesPerDay['labels']),
            datasets: [{
                label: 'Vehicles',
                data: @json($vehiclesPerDay['data']),
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, precision: 0 }
            }
        }
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: @json($revenueMonth['labels']),
            datasets: [{
                label: 'Revenue',
                data: @json($revenueMonth['data']),
                backgroundColor: 'rgba(75, 192, 192, 0.3)',
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.4,
                fill: true,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
