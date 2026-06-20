@extends('admin.layouts.main')

@section('title', 'Dashboard Admin')

@section('content')
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
    {{ session('success') }}
</div>
@endif


<div class="mb-5">
    <h2 class="fw-bold text-dark">Selamat Datang, {{ Auth::user()->name }}!</h2>
</div>

<div class="row g-4">

    
    <div class="col-md-4">
        <div class="card status-card shadow-sm border-0 bg-users">
            <div class="card-body text-center py-5">
                <i class="bi bi-people-fill text-primary icon-style"></i>
                <h4 class="mt-4 mb-1 text-dark fw-bold fs-4">Total Users</h4>
                <h1 class="fw-bold text-primary">{{ $totalUsers }}</h1>
            </div>
        </div>
    </div>

    
    <div class="col-md-4">
        <div class="card status-card shadow-sm border-0 bg-dokumen">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-check-fill text-success icon-style"></i>
                <h4 class="mt-4 mb-1 text-dark fw-bold fs-4">Dokumen</h4>
                <h1 class="fw-bold text-success">{{ $totalDokumen }}</h1>
            </div>
        </div>
    </div>

    
    <div class="col-md-4">
        <div class="card status-card shadow-sm border-0 bg-penunjang">
            <div class="card-body text-center py-5">
                <i class="bi bi-folder-fill text-warning icon-style"></i>
                <h4 class="mt-4 mb-1 text-dark fw-bold fs-4">File Penunjang</h4>
                <h1 class="fw-bold text-warning">{{ $totalFilePenunjang }}</h1>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .status-card {
        border-radius: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .status-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
    }

    .icon-style {
        font-size: 3.5rem;
        transition: transform 0.3s ease;
    }

    .status-card:hover .icon-style {
        transform: scale(1.1);
    }

    .bg-users {
        background: linear-gradient(135deg, #e0f0ff, #b3d9ff);
    }

    .bg-dokumen {
        background: linear-gradient(135deg, #d4f5e8, #a9e5c0);
    }

    .bg-penunjang {
        background: linear-gradient(135deg, #fff6d4, #ffe9a9);
    }
</style>
@endpush

@push('scripts')
<script>
    setTimeout(function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 300);
        }
    }, 3000);
</script>

<script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
@endpush