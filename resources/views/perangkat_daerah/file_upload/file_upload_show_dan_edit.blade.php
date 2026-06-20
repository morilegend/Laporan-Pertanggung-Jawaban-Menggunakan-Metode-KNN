@extends('perangkat_daerah.layouts.main')

@section('content')
<div class="container-fluid">
    <h4>File Upload / Detail</h4>
    <div class="row mt-4">

        
        <div class="col-md-6">
            @if($file->status !== 'Diterima')
            <div class="card p-4 shadow-sm">
                <h3 class="mb-3"> Edit File</h3>
                <form action="{{ route('perangkat_daerah.file_upload.update', $file->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="perangkat_daerah_id" class="form-label d-block">Perangkat Daerah</label>
                        <select name="perangkat_daerah_id" id="perangkat_daerah_id" class="form-select" style="width: 100%; border: 1px solid #ced4da; border-radius: 0.375rem; padding: 0.375rem 0.75rem; color: #6c757d;" required>
                            <option value="" disabled selected>Pilih Perangkat Daerah</option>
                            @foreach($perangkatDaerahList as $pd)
                            <option value="{{ $pd->id }}" {{ $pd->id == $file->perangkat_daerah_id ? 'selected' : '' }}>
                                {{ $pd->nama_perangkat_daerah }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $file->tahun) }}" required min="2020" max="2050">
                    </div>

                    <div class="mb-3">
                        <label for="file_upload" class="form-label">File (Kosongkan jika tidak ingin mengganti)</label>
                        <input type="file" name="file_upload" id="file_upload" class="form-control">
                        <small id="file_info" class="text-muted d-block mt-1"></small>
                    </div>

                    @if($file->status === 'Ditolak')
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan Perbaikan</label>
                        <textarea style="resize: none;" name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Tuliskan alasan atau perbaikan yang dilakukan..." required></textarea>
                    </div>
                    @endif

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
            <div class="d-flex justify-content-end mt-2">
                <a href="{{ route('perangkat_daerah.file_upload.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            @else
            <div class="alert alert-info">
                <strong>Info:</strong> File telah <strong>diterima</strong> dan tidak dapat diedit.
            </div>
            <div class="d-flex justify-content-end mt-2">
                <a href="{{ route('perangkat_daerah.file_upload.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            @endif
        </div>


        
        <div class="col-md-6">
            <div class="card p-4 shadow-sm bg-light">
                <h3 class="mb-3"> Keterangan FIle</h3>
                <p><strong>Perangkat Daerah:</strong> {{ $file->perangkatDaerah->nama_perangkat_daerah ?? '-' }}</p>
                <p><strong>Tahun:</strong> {{ $file->tahun }}</p>
                <p><strong>Status:</strong> {{ $file->status }}</p>
                <p><strong>Keterangan:</strong> {{ $file->keterangan ?? '-' }}</p>
                <p><strong>File:</strong>
                    <a href="{{ asset('storage/' . $file->file_upload) }}" target="_blank">
                        {{ basename($file->file_upload) }}
                    </a>
                </p>
                <p><strong>Diupload pada:</strong> {{ $file->created_at->format('d-m-Y H:i') }}</p>
                <p><strong>Diedit pada:</strong> {{ $file->updated_at->format('d-m-Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileUpload = document.getElementById('file_upload');
        const fileInfo = document.getElementById('file_info');
        if (fileUpload && fileInfo) {
            fileUpload.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const sizeKB = (file.size / 1024).toFixed(2);
                    const extension = file.name.split('.').pop().toUpperCase();
                    fileInfo.innerHTML = `<strong>*Ukuran:</strong> ${sizeKB} KB<br> <strong>*Ekstensi:</strong> .${extension}`;
                } else {
                    fileInfo.textContent = '';
                }
            });
        }
    });
</script>
@endpush