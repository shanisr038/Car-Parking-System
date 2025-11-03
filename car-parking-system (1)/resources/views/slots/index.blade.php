@extends('layouts.app')

@section('content')
<style>
    /* Card & Buttons */
    .card { border: none; border-radius: 18px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); transition: transform 0.25s ease; background: #fff; }
    .card:hover { transform: translateY(-4px); }
    .btn { border-radius: 10px; font-weight: 500; padding: 8px 18px; }
    .btn-primary { background-color: #2563eb; border: none; }
    .btn-warning { background-color: #f59e0b; border: none; }
    .btn-danger { background-color: #dc2626; border: none; }

    /* Table */
    table { border-radius: 12px; overflow: hidden; }
    thead.table-dark th { background-color: #111827 !important; border: none; }
    tbody tr:hover { background-color: #f3f4f6; transition: all 0.2s ease; }

    .badge { font-size: 0.85rem; padding: 6px 10px; border-radius: 8px; }
    .alert { border-radius: 10px; font-weight: 500; }

    /* Pagination */
    .pagination { justify-content: center; margin-top: 15px; }
    .pagination .page-item { margin: 0 2px; }
    .pagination .page-link {
        font-size: 0.75rem;
        padding: 0.25rem 0.45rem;
        min-width: 1.5rem;
        height: 1.5rem;
        line-height: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.35rem;
        border: 1px solid #ddd;
        color: #2563eb;
    }
    .pagination .page-item.active .page-link {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }
    .pagination .page-link:hover {
        background-color: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }

    /* Shrink < > arrows by replacing with icons */
    .pagination .page-link span {
        font-size: 0; /* hide default text */
    }
    .pagination .page-link.prev::before {
        content: "\f053"; /* Bootstrap icon: bi-chevron-left */
        font-family: "Bootstrap Icons";
        font-size: 0.75rem;
        display: inline-block;
    }
    .pagination .page-link.next::before {
        content: "\f054"; /* Bootstrap icon: bi-chevron-right */
        font-family: "Bootstrap Icons";
        font-size: 0.75rem;
        display: inline-block;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold"><i class="bi bi-grid"></i> Parking Slots</h3>
            <a href="{{ route('slots.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Slot
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card p-3">
            <div class="card-header bg-dark text-white rounded mb-3">
                <i class="bi bi-layout-text-sidebar-reverse"></i> Manage Parking Slots
            </div>
            <div class="card-body">
                @if($slots->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Slot Number</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($slots as $slot)
                                <tr>
                                    <td>{{ $slot->id }}</td>
                                    <td class="fw-semibold">{{ $slot->slot_number }}</td>
                                    <td>
                                        @if($slot->is_occupied)
                                            <span class="badge bg-danger">Occupied</span>
                                        @else
                                            <span class="badge bg-success">Available</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('slots.edit', $slot) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('slots.destroy', $slot) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this slot?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        {{-- Add prev/next classes for icon fix --}}
                        {{ $slots->links('vendor.pagination.bootstrap-5') }}
                    </div>
                @else
                    <p class="text-center text-muted my-3">No parking slots found. <a href="{{ route('slots.create') }}">Add a new slot</a>.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
