
<div class="modal fade" id="file_uploadModal" tabindex="-1" aria-labelledby="fileUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ url('admin/file_penunjang/store') }}" method="POST" class="modal-content" enctype="multipart/form-data">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title" id="fileUploadModalLabel">Tambah File Penunjang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-group">
                    <label>Nama File</label>
                    <input type="text" name="nama_file" class="form-control" required>
                </div>


                <div class="form-group mt-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" style="resize: none;" rows="3"></textarea>
                </div>

                <div class="form-group mt-3">
                    <label>Pilih File</label>
                    <input type="file" name="file_upload" class="form-control" id="file_upload" required>
                    <div id="file_info" class="text-muted mt-2" style="font-size: 0.9rem;"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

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