@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm p-3 mb-3" role="alert">
    ✅ {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm p-3 mb-3" role="alert">
    <strong>❌ Please fix the following errors:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<style>
    .alert {
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }
    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #4ade80;
    }
    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #f87171;
    }
</style>
