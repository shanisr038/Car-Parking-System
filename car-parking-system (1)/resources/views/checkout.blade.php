@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Check Out Vehicles</h3>

    <table class="table table-bordered mt-3">
        <thead>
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
                <td>{{ $record->vehicle->plate_number }}</td>
                <td>{{ $record->vehicle->owner_name }}</td>
                <td>{{ $record->slot->slot_number }}</td>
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
</div>
@endsection
