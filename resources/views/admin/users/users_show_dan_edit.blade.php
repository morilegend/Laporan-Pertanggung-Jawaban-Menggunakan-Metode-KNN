@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <h4>Users / Detail</h4>
    <div class="row mt-4">

        
        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                <h3 class="mb-3">Edit User</h3>
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password (Kosongkan jika tidak ingin diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" readonly>
                        <input type="hidden" name="role" value="{{ $user->role }}">
                    </div>

                    @if($user->role == 'petugas')
                    <div class="mb-3" id="bidang-container">
                        <label for="bidang_id" class="form-label">Bidang</label>
                        <select name="bidang_id" class="form-control">
                            <option value="">-- Pilih Bidang --</option>
                            @foreach($bidangs as $bidang)
                            <option value="{{ $bidang->id }}" {{ $user->bidang_id == $bidang->id ? 'selected' : '' }}>
                                {{ $bidang->nama_bidang }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
            <div class="d-flex justify-content-end mt-2">
                <a href="{{ route('admin.users') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        
        <div class="col-md-6">
            <div class="card p-4 shadow-sm bg-light">
                <h3 class="mb-3">Detail User</h3>
                <p><strong>Nama:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Role:</strong> {{ $user->role }}</p>
                @if ($user->role === 'petugas')
                <p><strong>Bidang:</strong> {{ $user->bidang ? $user->bidang->nama_bidang : '-' }}</p>
                @endif
                <p><strong>Dibuat pada:</strong> {{ $user->created_at->format('d-m-Y H:i') }}</p>
                <p><strong>Diedit pada:</strong> {{ $user->updated_at->format('d-m-Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection