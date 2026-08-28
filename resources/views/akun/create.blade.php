
@extends('layout.app')

@section('title', 'Tambah Akun')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus"></i> Tambah Akun Baru</h3>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('akun.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
                <small class="text-muted">Minimal 5 karakter.</small>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Akses Semua)</option>
                    <option value="operator_barang" {{ old('role') == 'operator_barang' ? 'selected' : '' }}>Operator Barang</option>
                    <option value="operator_mahasiswa" {{ old('role') == 'operator_mahasiswa' ? 'selected' : '' }}>Operator Mahasiswa</option>
                </select>
                <small class="text-muted">
                    <strong>Admin:</strong> Akses semua fitur |
                    <strong>Operator Barang:</strong> Hanya Data Barang |
                    <strong>Operator Mahasiswa:</strong> Hanya Data Mahasiswa
                </small>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('akun.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </form>
    </div>
</div>
@endsection

