
@extends('layout.app')

@section('title', 'Data Mahasiswa')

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
<!-- Grafik Mahasiswa -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-line"></i> Grafik Mahasiswa</h3>
    </div>
    <div class="card-body">
        <div class="chart-container" style="position: relative; width: 100%;">
            <canvas id="chartMahasiswa" height="100"></canvas>
        </div>
    </div>
</div>

<!-- Tabel Data Mahasiswa -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-graduate"></i> Data Mahasiswa</h3>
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
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb-2">
                    <i class="fas fa-plus"></i> Tambah
                </a>
                <a href="{{ route('mahasiswa.export.excel') }}" class="btn btn-success mb-2">
                    <i class="fas fa-file-excel"></i> <span class="d-none d-sm-inline">Download</span> Excel
                </a>
                <a href="{{ route('mahasiswa.export.pdf') }}" class="btn btn-danger mb-2">
                    <i class="fas fa-file-pdf"></i> <span class="d-none d-sm-inline">Download</span> PDF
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
                        <th>Prodi</th>
                        <th>Jenis Kelamin</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswas as $index => $mhs)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $mhs->nama }}</td>
                        <td>{{ $mhs->jurusan }}</td>
                        <td>{{ $mhs->jenis_kelamin }}</td>
                        <td>{{ $mhs->no_telepon ?? '-' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="btn btn-sm btn-info mb-1">
                                <i class="fas fa-eye"></i> <span class="d-none d-md-inline">Detail</span>
                            </a>
                            <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-sm btn-success mb-1">
                                <i class="fas fa-edit"></i> <span class="d-none d-md-inline">Ubah</span>
                            </a>
                            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?')">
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
                        <td colspan="6" class="text-center">Belum ada data mahasiswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctx = document.getElementById('chartMahasiswa').getContext('2d');
    var chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($prodiLabels) !!},
            datasets: [
                {
                    label: 'Laki-laki',
                    data: {!! json_encode($lakiLakiData) !!},
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: false,
                    tension: 0.3
                },
                {
                    label: 'Perempuan',
                    data: {!! json_encode($perempuanData) !!},
                    borderColor: 'rgba(255, 159, 64, 1)',
                    backgroundColor: 'rgba(255, 159, 64, 0.2)',
                    fill: false,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: true, position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection

