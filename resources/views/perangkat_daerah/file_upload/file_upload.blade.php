@extends('perangkat_daerah.layouts.main')

@section('content')
<link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

<div class="container-fluid">
    <div class="col-xl-4 col-md-6 mb-4">
        <h1 class="mb-5 text-dark">File Upload</h1>
    </div>

    <div class="mb-4 d-flex justify-content-start">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#file_uploadModal">
            Tambah File
        </button>
    </div>

    
    <div class="card shadow mb-4">
        <div class="card-header py-3"></div>
        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="text-white dark bg-secondary">
                        <tr>
                            <th>No</th>
                            <th>Perangkat Daerah</th>
                            <th>Tahun</th>
                            <th>File Upload</th>
                            <th>Tanggal/Tahun Upload</th>
                            <th>Status</th>
                            <th>Keterangan (Catatan Tolak)</th>
                            <th>Detail</th>
                            <th>Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($files as $file)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $file->perangkatDaerah->nama_perangkat_daerah ?? '-' }}</td>
                            <td>{{ $file->tahun }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $file->file_upload) }}" target="_blank">
                                    {{ basename($file->file_upload) }}
                                </a>
                            </td>
                            <td>{{ $file->created_at->format('d-m-Y') }}</td>

                            <td class="text-center align-middle">
                                <span class="badge rounded-pill fw-semibold px-3 py-2 fs-6 
                                    @if($file->status == 'Diterima') text-success border border-success
                                    @elseif($file->status == 'Sedang Menunggu') text-primary border border-primary
                                    @elseif($file->status == 'Ditolak') text-danger border border-danger
                                    @else text-secondary border border-secondary
                                    @endif" style="background-color: transparent;">
                                    {{ ucfirst($file->status) }}
                                </span>
                            </td>
                            <td style="max-width: 650px; white-space: normal; word-wrap: break-word;">
                                {{ $file->keterangan ?? '-' }}
                            </td>

                            <td>

                                <a href="{{ route('perangkat_daerah.file_upload.show', $file->id) }}" class="btn btn-info btn-sm">
                                    Detail
                                </a>
                            </td>

                            <td>
                                <form action="{{ route('perangkat_daerah.file_upload.destroy', $file->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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

@include('perangkat_daerah.file_upload.file_upload_create')
@endsection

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