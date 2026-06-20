@extends('admin.layouts.main')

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

                    <form action="{{ route('admin.dokumen.update', $file->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h6 class="mb-3 fw-bold">File Yang Sudah Dikirim</h6>

                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="hardcopy" id="hardcopy" class="form-check-input" {{ $file->hardcopy ? 'checked' : '' }}>
                            <label for="hardcopy" class="form-check-label fw-semibold">Hardcopy</label>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="softcopy" id="softcopy" class="form-check-input" {{ $file->softcopy ? 'checked' : '' }}>
                            <label for="softcopy" class="form-check-label fw-semibold">Softcopy</label>
                        </div>

                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                        <a href="{{ route('admin.dokumen') }}" class="btn btn-secondary ml-2">Kembali</a>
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