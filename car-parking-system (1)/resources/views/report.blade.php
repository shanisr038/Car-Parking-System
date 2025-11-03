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
    table {
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.9rem;
    }
    .text-end h4 {
        font-weight: 600;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        <h3 class="fw-bold mb-4">💰 Parking Fee Report</h3>

        @if($records->count() > 0)
        <div class="card mb-4">
            <div class="card-header">Completed Parkings</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Vehicle</th>
                            <th>Owner</th>
                            <th>Slot</th>
                            <th>Entry Time</th>
                            <th>Exit Time</th>
                            <th>Fee (Rs)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $record->vehicle->plate_number }}</td>
                            <td>{{ $record->vehicle->owner_name }}</td>
                            <td>{{ $record->slot->slot_number }}</td>
                            <td>{{ \Carbon\Carbon::parse($record->entry_time)->format('d M Y, h:i A') }}</td>
                            <td>{{ \Carbon\Carbon::parse($record->exit_time)->format('d M Y, h:i A') }}</td>
                            <td><span class="badge bg-success">Rs. {{ number_format($record->fee, 2) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-end mb-5">
            <h4>Total Revenue: <span class="badge bg-success">Rs. {{ number_format($totalRevenue, 2) }}</span></h4>
        </div>
        @else
        <div class="alert alert-info text-center py-4">No completed parking records yet.</div>
        @endif

        <footer class="mt-5 text-center text-muted">
            © {{ date('Y') }} Smart Parking — Designed with 💙 by Arslan
        </footer>
    </div>
</div>
@endsection
