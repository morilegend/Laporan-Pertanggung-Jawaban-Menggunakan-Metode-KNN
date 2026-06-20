<div class="modal fade" id="file_uploadModal" tabindex="-1" aria-labelledby="fileUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('perangkat_daerah.file_upload.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="fileUploadModalLabel">Upload File Baru</h5>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label for="perangkat_daerah_id" class="form-label d-block">Perangkat Daerah</label>
                    <select name="perangkat_daerah_id" id="perangkat_daerah_id" class="form-select" style="width: 100%; border: 1px solid #ced4da; border-radius: 0.375rem; padding: 0.375rem 0.75rem; color: #6c757d;" required>
                        <option value="" disabled selected>Pilih Perangkat Daerah</option>
                        @foreach($perangkatDaerahList as $pd)
                        <option value="{{ $pd->id }}">{{ $pd->nama_perangkat_daerah }}</option>
                        @endforeach
                    </select>
                </div>


                <div class="mb-3">
                    <label for="tahun" class="form-label">Tahun</label>
                    <input type="number" name="tahun" id="tahun" class="form-control" style="width: 50%;" required min="2020" max="2050" placeholder="Masukkan Tahun">
                </div>

                <div class="mb-3">
                    <label for="file_upload" class="form-label">Pilih File</label>
                    <input type="file" name="file_upload" id="file_upload" class="form-control" required>
                    <small id="file_info" class="text-muted d-block mt-1"></small>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Upload</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>

        </form>
    </div>
</div>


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