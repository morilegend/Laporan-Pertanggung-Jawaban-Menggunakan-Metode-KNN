@extends('admin.layouts.main')

@section('content')
<link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

<div class="container-fluid">
    <div class="col-xl-4 col-md-6 mb-4">
        <h1 class="mb-5 text-dark">File Penunjang</h1>
    </div>

    <div class="mb-4 d-flex justify-content-start">
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#file_uploadModal">
            Tambah File Penunjang
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%">
                    <thead class="text-white dark bg-secondary">
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>File Penunjang</th>
                            <th>Keterangan</th>
                            <th>Tanggal Dibuat</th>
                            <th>Detail</th>
                            <th>Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($files as $filePenunjang)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $filePenunjang->nama_file }}</td>
                            <td> <a href="{{ asset(str_replace('public/', 'storage/', $filePenunjang->file_upload)) }}" target="_blank">
                                    {{ basename($filePenunjang->file_upload) }}
                                </a>
                            </td>

                            <td style="max-width: 650px; white-space: normal; word-wrap: break-word;">{{ $filePenunjang->keterangan }}</td>
                            <td>{{ $filePenunjang->created_at->format('Y-m-d') }}</td>
                            <td class="text-center align-middle">
                                <a href="{{ route('admin.file_penunjang.show', $filePenunjang->id) }}" class="btn btn-info btn-sm">Detail</a>
                            </td>

                            <td class="text-center align-middle">
                                <a href="#" class="btn btn-danger btn-sm"
                                    onclick="event.preventDefault(); if(confirm('Yakin ingin menghapus file ini?')) { document.getElementById('delete-form-{{ $filePenunjang->id }}').submit(); }">
                                    Hapus
                                </a>
                                <form id="delete-form-{{ $filePenunjang->id }}" action="{{ url('admin/file_penunjang/' . $filePenunjang->id) }}" method="POST" style="display:none;">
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

@include('admin.file_penunjang.file_penunjang_create')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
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