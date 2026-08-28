
@extends('layout.app')

@section('title', 'Detail Pegawai')

@section('content')
<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">Detail Pegawai</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th width="200">NIP</th><td>{{ $pegawai->nip }}</td></tr>
            <tr><th>Nama</th><td>{{ $pegawai->nama }}</td></tr>
            <tr><th>Email</th><td>{{ $pegawai->email }}</td></tr>
            <tr><th>Jabatan</th><td>{{ $pegawai->jabatan }}</td></tr>
            <tr><th>Departemen</th><td>{{ $pegawai->departemen }}</td></tr>
            <tr><th>Jenis Kelamin</th><td>{{ $pegawai->jenis_kelamin }}</td></tr>
            <tr><th>Tanggal Masuk</th><td>{{ $pegawai->tanggal_masuk->format('d M Y') }}</td></tr>
            <tr><th>Gaji</th><td>Rp {{ number_format($pegawai->gaji, 0, ',', '.') }}</td></tr>
            <tr><th>No. Telepon</th><td>{{ $pegawai->no_telepon ?? '-' }}</td></tr>
            <tr><th>Alamat</th><td>{{ $pegawai->alamat ?? '-' }}</td></tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('pegawai.edit', $pegawai) }}" class="btn btn-warning">Edit</a>
    </div>
</div>
@endsection

