@extends('petugas.layouts.main')

@section('title', 'Dashboard')

@section('content')
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
    {{ session('success') }}
</div>
@endif


<div class="mb-5">
    <h2 class="fw-bold text-dark">
        <i class="bi bi-person-circle me-2"></i>Selamat Datang, {{ Auth::user()->name }}!
    </h2>
</div>

<div class="row g-4">

    
    <div class="col-md-4">
        <div class="card status-card shadow-sm border-0 bg-diterima">
            <div class="card-body text-center py-5">
                <i class="bi bi-check2-circle text-success icon-style"></i>
                <h4 class="mt-4 mb-1 text-success fw-bold fs-4">File Diterima</h4>
                <h1 class="fw-bold text-success">{{ $jumlahDiterima }}</h1>
            </div>
        </div>
    </div>

    
    <div class="col-md-4">
        <div class="card status-card shadow-sm border-0 bg-ditolak">
            <div class="card-body text-center py-5">
                <i class="bi bi-x-octagon-fill text-danger icon-style"></i>
                <h4 class="mt-4 mb-1 text-danger fw-bold fs-4">File Ditolak</h4>
                <h1 class="fw-bold text-danger">{{ $jumlahDitolak }}</h1>
            </div>
        </div>
    </div>

    
    <div class="col-md-4">
        <div class="card status-card shadow-sm border-0 bg-menunggu">
            <div class="card-body text-center py-5">
                <i class="bi bi-clock-history text-primary icon-style"></i>
                <h4 class="mt-4 mb-1 text-primary fw-bold fs-4">Sedang Menunggu</h4>
                <h1 class="fw-bold text-primary">{{ $jumlahMenunggu }}</h1>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .status-card {
        border-radius: 1rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }

    .status-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }

    .icon-style {
        font-size: 3.5rem;
        transition: transform 0.3s ease;
    }

    .status-card:hover .icon-style {
        transform: scale(1.2) rotate(5deg);
    }

    .bg-diterima {
        background: linear-gradient(135deg, #d4f5e8, #a9e5c0);
    }

    .bg-ditolak {
        background: linear-gradient(135deg, #fbdada, #f8b4b4);
    }

    .bg-menunggu {
        background: linear-gradient(135deg, #d7eaff, #b3d4fc);
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.4em 0.75em;
        border-radius: 999px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

<script>
    // Auto-dismiss success alert
    setTimeout(function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 200);
        }
    }, 3000);
</script>
@endpush