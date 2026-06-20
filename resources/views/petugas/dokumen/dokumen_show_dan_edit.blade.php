@extends('petugas.layouts.main')

@section('content')

<div class="container-fluid">
    <h4 class="mb-4">Dokumen / Detail</h4>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Detail Dokumen</h5>
                </div>

                <div class="card-body">
                    <dl class="row mb-4">
                        <dt class="col-sm-4">Nama File</dt>
                        <dd class="col-sm-8">
                            <a href="{{ asset('storage/' . $file->file_upload) }}" target="_blank" class="text-decoration-none">
                                {{ basename($file->file_upload) }}
                            </a>
                        </dd>

                        <dt class="col-sm-4">Perangkat Daerah</dt>
                        <dd class="col-sm-8">{{ $file->perangkatDaerah->nama_perangkat_daerah ?? '-' }}</dd>

                        <dt class="col-sm-4">Tahun</dt>
                        <dd class="col-sm-8">{{ $file->tahun }}</dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">{{ $file->status }}</dd>

                        <dt class="col-sm-4">Tanggal Diterima</dt>
                        <dd class="col-sm-8">{{ $file->tanggal_diterima ?? '-' }}</dd>
                    </dl>

                    <form action="{{ route('petugas.dokumen.update', $file->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Status Dokumen</label>
                            <select name="status" id="status" class="form-select" style="width: 100%; border: 1px solid #ced4da; border-radius: 0.375rem; padding: 0.375rem 0.75rem; color: #6c757d;" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Diterima" {{ $file->status === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="Ditolak" {{ $file->status === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="mb-3" id="keterangan-field" style="display: none;">
                            <label for="keterangan" class="form-label fw-semibold">Keterangan Penolakan</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" style="resize: none;" rows="3">{{ $file->keterangan }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                        <a href="{{ route('petugas.dokumen') }}" class="btn btn-secondary ml-2 justify-content-end">Kembali</a>
                    </form>

                    <hr>

                    <dl class="row mb-0">
                        <dt class="col-sm-4">Diupload oleh</dt>
                        <dd class="col-sm-8">{{ $file->user->name ?? '-' }}</dd>

                        <dt class="col-sm-4">Dibuat pada</dt>
                        <dd class="col-sm-8">{{ $file->created_at->format('d-m-Y H:i') }}</dd>

                        <dt class="col-sm-4">Diedit pada</dt>
                        <dd class="col-sm-8">{{ $file->updated_at->format('d-m-Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const keteranganField = document.getElementById('keterangan-field');

        function toggleKeterangan() {
            if (statusSelect.value === 'Ditolak') {
                keteranganField.style.display = 'block';
            } else {
                keteranganField.style.display = 'none';
                document.getElementById('keterangan').value = '';
            }
        }
        toggleKeterangan();
        statusSelect.addEventListener('change', toggleKeterangan);
    });
</script>
@endpush