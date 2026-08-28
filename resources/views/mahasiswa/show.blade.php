
@extends('layout.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-graduate"></i> Detail Mahasiswa</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <!-- Foto -->
            <div class="col-md-4 text-center mb-3">
                @if($mahasiswa->foto)
                    <img src="{{ asset('uploads/mahasiswa/' . $mahasiswa->foto) }}" alt="Foto {{ $mahasiswa->nama }}" class="img-thumbnail" style="max-width: 250px; max-height: 300px;">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 200px; height: 250px; margin: 0 auto; border-radius: 5px;">
                        <i class="fas fa-user fa-5x"></i>
                    </div>
                    <p class="text-muted mt-2">Tidak ada foto</p>
                @endif
            </div>

            <!-- Detail Info -->
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="200">NIM</th>
                        <td>{{ $mahasiswa->nim }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $mahasiswa->nama }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $mahasiswa->email }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td>{{ $mahasiswa->jurusan }}</td>
                    </tr>
                    <tr>
                        <th>Angkatan</th>
                        <td>{{ $mahasiswa->angkatan }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $mahasiswa->jenis_kelamin }}</td>
                    </tr>
                    <tr>
                        <th>No Telepon</th>
                        <td>{{ $mahasiswa->no_telepon ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $mahasiswa->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $mahasiswa->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-success"><i class="fas fa-edit"></i> Edit</a>
    </div>
</div>
@endsection

