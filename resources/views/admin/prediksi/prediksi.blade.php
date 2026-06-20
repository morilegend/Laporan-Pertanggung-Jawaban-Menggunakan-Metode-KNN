@extends('admin.layouts.main')

@section('content')
<link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

<div class="container-fluid">
    <div class="col-xl-4 col-md-6 mb-4">
        <h1 class="mb-5 text-dark">Prediksi Diterima</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%">
                    <thead class="text-white dark bg-secondary">
                        <tr>
                            <th>No</th>
                            <th>Perangkat Daerah</th>
                            <th>File</th>
                            <th>Tanggal Dibuat</th>
                            <th>Prediksi Lama Diterima (hari)</th>
                            <th>Prediksi Tanggal Diterima</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($files as $i => $file)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $file->perangkatDaerah->nama_perangkat_daerah ?? '-' }}</td>
                            <td>

                                <a href="{{ asset(str_replace('public/', 'storage/', $file->file_upload)) }}" target="_blank">
                                    {{ basename($file->file_upload) }}
                                </a>
                            </td>
                            <td>{{ $file->created_at->format('Y-m-d') }}</td>
                            <td>{{ $file->prediction->prediksi_lama_diterima ?? 'Belum Diprediksi' }}</td>
                            <td>
                                {{ $file->prediction && $file->prediction->prediksi_tanggal_diterima 
                                    ? \Carbon\Carbon::parse($file->prediction->prediksi_tanggal_diterima)->format('Y-m-d') 
                                    : '-' }}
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
@endpush