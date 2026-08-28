
@extends('layout.app')

@section('title', 'Edit Akun')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit"></i> Edit Akun</h3>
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

        <form action="{{ route('akun.update', $akun->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $akun->name) }}" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $akun->username) }}" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $akun->email) }}" required>
            </div>
            <div class="form-group">
                <label>Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small></label>
                <input type="password" name="password" class="form-control">
                <small class="text-muted">Minimal 5 karakter.</small>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin" {{ old('role', $akun->role) == 'admin' ? 'selected' : '' }}>Admin (Akses Semua)</option>
                    <option value="operator_barang" {{ old('role', $akun->role) == 'operator_barang' ? 'selected' : '' }}>Operator Barang</option>
                    <option value="operator_mahasiswa" {{ old('role', $akun->role) == 'operator_mahasiswa' ? 'selected' : '' }}>Operator Mahasiswa</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('akun.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </form>
    </div>
</div>
@endsection

