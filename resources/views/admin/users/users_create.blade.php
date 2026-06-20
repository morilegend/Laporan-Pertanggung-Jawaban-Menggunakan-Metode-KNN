<div class="modal fade" id="tambahUserModal" tabindex="1" aria-labelledby="tambahUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.users.store') }}" method="POST" class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title" id="tambahUserModalLabel">Tambah User</h5>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="">Pilih Role</option>
                        <option value="petugas">Petugas</option>
                        <option value="perangkat daerah">Perangkat Daerah</option>
                    </select>
                </div>

                <div class="form-group" id="bidang-container" style="display: none;">
                    <label>Bidang</label>
                    <select name="bidang_id" class="form-control">
                        <option value="">Pilih Bidang</option>
                        @foreach($bidangs as $bidang)
                        <option value="{{ $bidang->id }}">{{ $bidang->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const roleSelect = document.querySelector('select[name="role"]');
        const bidangContainer = document.getElementById('bidang-container');

        roleSelect.addEventListener('change', function() {
            if (this.value === 'petugas') {
                bidangContainer.style.display = 'block';
            } else {
                bidangContainer.style.display = 'none';
            }
        });
    });
</script>