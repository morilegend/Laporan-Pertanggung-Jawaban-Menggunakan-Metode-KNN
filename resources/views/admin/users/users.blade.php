@extends('admin.layouts.main')

@section('content')
<link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

<div class="container-fluid">
    <div class="col-xl-4 col-md-6 mb-4">
        <h1 class="mb-5 text-dark">Users</h1>
    </div>

    <div class="mb-4 d-flex justify-content-start">
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahUserModal">
            Tambah Users
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-center"></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                    <thead class="text-white dark bg-secondary">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Bidang</th>
                            <th>Detail</th>
                            <th>Hapus</th>
                        </tr>
                    </thead>

                    </thead>
                    <tbody>
                        @foreach ($users->where('role', '!=', 'admin')->values() as $index => $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->bidang ? $user->bidang->nama_bidang : 'Tidak Ada Bidang' }}</td>

                            <td class="text-center align-middle">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <td class="text-center align-middle">
                                <a href="#" class="btn btn-danger btn-sm" onclick="event.preventDefault(); if(confirm('Hapus user ini?')) { document.getElementById('delete-form-{{ $user->id }}').submit(); }">Hapus</a>
                                <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('admin.users.users_create', ['bidangs' => $bidangs])
@endsection

<script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            info: false,
            paging: true,
            lengthChange: true,
            searching: true,
            ordering: true,
            autoWidth: true,
            columnDefs: [{
                targets: [0],
                orderable: false
            }],
            language: {
                paginate: {
                    previous: 'Prev',
                    next: 'Next'
                },
                info: 'Menampilkan _START_ hingga _END_ dari _TOTAL_ entri',
                emptyTable: 'Tidak ada data tersedia',
                zeroRecords: 'Tidak ada data yang cocok ditemukan',
                search: 'Cari: ',
                lengthMenu: 'Tampilkan _MENU_ entri',
            }
        });
    });
</script>