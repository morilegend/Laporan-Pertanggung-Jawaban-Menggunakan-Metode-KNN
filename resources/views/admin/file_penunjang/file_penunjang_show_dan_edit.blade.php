@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <h4>File Penunjang / Detail</h4>

    <div class="row mt-4">

        
        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                <h3 class="mb-3">Edit File Penunjang</h3>
                <form action="{{ url('admin/file_penunjang/' . $file->id . '/update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 

                    <div class="mb-3">
                        <label for="nama_file" class="form-label">Nama File</label>
                        <input type="text" name="nama_file" class="form-control" value="{{ old('nama_file', $file->nama_file) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" style="resize: none;">{{ old('keterangan', $file->keterangan) }}</textarea>
                    </div>

                    <div class="form-group mt-3">
                        <label>Upload File</label>
                        <input type="file" name="file_upload" class="form-control" id="file_upload" required>
                        <div id="file_info" class="text-muted mt-2" style="font-size: 0.9rem;"></div> 
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
            <div class="d-flex justify-content-end mt-2">
                <a href="{{ route('admin.file_penunjang') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </div>

        
        <div class="col-md-6">
            <div class="card p-4 shadow-sm bg-light">
                <h3 class="mb-3">Detail File</h3>
                <p><strong>Nama File:</strong> {{ $file->nama_file }}</p>
                <p><strong>Keterangan:</strong> {{ $file->keterangan ?? '-' }}</p>
                <p><strong>File:</strong>
                    <td> <a href="{{ asset(str_replace('public/', 'storage/', $file->file_upload)) }}" target="_blank">
                            {{ basename($file->file_upload) }}
                        </a>
                    </td>
                </p>
                <p><strong>Dibuat:</strong> {{ $file->created_at->format('d-m-Y H:i') }}</p>
                <p><strong>Diperbarui:</strong> {{ $file->updated_at->format('d-m-Y H:i') }}</p>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileUploadInput = document.getElementById('file_upload');
        const fileInfoDiv = document.getElementById('file_info');

        if (fileUploadInput && fileInfoDiv) {
            fileUploadInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const sizeKB = (file.size / 1024).toFixed(2);
                    const extension = file.name.split('.').pop().toUpperCase();
                    fileInfoDiv.innerHTML = `<strong>*Ukuran:</strong> ${sizeKB} KB<br><strong>*Ekstensi:</strong> .${extension}`;
                } else {
                    fileInfoDiv.textContent = '';
                }
            });
        }
    });
</script>
@endpush