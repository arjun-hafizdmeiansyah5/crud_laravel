
@extends('layout.app')

@section('title', 'Data Akun')

@section('styles')
<style>
    td, th {
        vertical-align: middle !important;
    }
    @media (max-width: 768px) {
        .card-body {
            padding: 10px;
        }
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-cog"></i> Tabel Data Akun</h3>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('akun.create') }}" class="btn btn-primary mb-2">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>
        </div>

        <!-- Tabel Responsive -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Password</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($akuns as $index => $akun)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $akun->name }}</td>
                        <td>{{ $akun->username }}</td>
                        <td>{{ $akun->email }}</td>
                        <td>
                            @if($akun->role == 'admin')
                                <span class="badge badge-danger">Admin</span>
                            @elseif($akun->role == 'operator_barang')
                                <span class="badge badge-info">Operator Barang</span>
                            @elseif($akun->role == 'operator_mahasiswa')
                                <span class="badge badge-success">Operator Mahasiswa</span>
                            @endif
                        </td>
                        <td><span class="badge badge-secondary">Ter-enkripsi</span></td>
                        <td class="text-nowrap">
                            <a href="{{ route('akun.edit', $akun->id) }}" class="btn btn-sm btn-success mb-1">
                                <i class="fas fa-edit"></i> <span class="d-none d-md-inline">Ubah</span>
                            </a>
                            @if($akun->id !== auth()->id())
                            <form action="{{ route('akun.destroy', $akun->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus akun ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger mb-1">
                                    <i class="fas fa-trash"></i> <span class="d-none d-md-inline">Hapus</span>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data akun.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

