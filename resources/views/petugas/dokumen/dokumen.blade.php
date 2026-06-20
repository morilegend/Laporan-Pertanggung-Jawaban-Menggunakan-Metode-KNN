@extends('petugas.layouts.main')

@section('content')

<link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<div class="container-fluid">
    <div class="col-xl-4 col-md-6 mb-4 ">
        <h1 class="mb-5 text-dark d-flex">Dokumen</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-center">
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="1">
                    <thead class="text-white dark bg-secondary">
                        <tr>
                            <th>No</th>
                            <th>Perangkat Daerah</th>
                            <th>Files</th>
                            <th>Tahun</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Detail File</th>
                        </tr>
                    </thead>


                    <tbody>
                        @foreach($files as $file)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $file->perangkatDaerah->nama_perangkat_daerah ?? '-' }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $file->file_upload) }}" target="_blank">
                                    {{ basename($file->file_upload) }}
                                </a>
                            </td>
                            <td>{{ $file->tahun }}</td>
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

                            <td class="text-center align-middle">
                                <a href="{{ route('petugas.dokumen.show', $file->id) }}" class="btn btn-info btn-sm btn-sm-large">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

@endsection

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