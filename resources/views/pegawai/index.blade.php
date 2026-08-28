
@extends('layout.app')

@section('title', 'Data Pegawai')

@section('styles')
<style>
    td, th {
        vertical-align: middle !important;
    }
    @media (max-width: 768px) {
        .btn-group-action .btn {
            padding: 3px 6px;
            font-size: 11px;
        }
        .card-body {
            padding: 10px;
        }
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users"></i> Data Pegawai</h3>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-2">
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
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawais as $index => $pegawai)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $pegawai->nama }}</td>
                        <td>{{ $pegawai->jabatan }}</td>
                        <td>{{ $pegawai->email }}</td>
                        <td>{{ $pegawai->telepon }}</td>
                        <td>{{ $pegawai->alamat }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('pegawai.show', $pegawai->id) }}" class="btn btn-sm btn-info mb-1">
                                <i class="fas fa-eye"></i> <span class="d-none d-md-inline">Detail</span>
                            </a>
                            <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="btn btn-sm btn-success mb-1">
                                <i class="fas fa-edit"></i> <span class="d-none d-md-inline">Ubah</span>
                            </a>
                            <form action="{{ route('pegawai.destroy', $pegawai->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger mb-1">
                                    <i class="fas fa-trash"></i> <span class="d-none d-md-inline">Hapus</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data pegawai.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

