
@extends('layout.app')

@section('title', 'Dashboard')

@section('content')

{{-- ==================== ADMIN DASHBOARD ==================== --}}
@if(auth()->user()->isAdmin())

<!-- Info Boxes Admin -->
<div class="row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalBarang }}</h3>
                <p>Total Barang</p>
            </div>
            <div class="icon">
                <i class="fas fa-boxes"></i>
            </div>
            <a href="{{ route('barang.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalMahasiswa }}</h3>
                <p>Total Mahasiswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="{{ route('mahasiswa.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalPegawai }}</h3>
                <p>Total Pegawai</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('pegawai.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalAkun }}</h3>
                <p>Total Akun</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-cog"></i>
            </div>
            <a href="{{ route('akun.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Data Terbaru Admin -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header border-transparent">
                <h3 class="card-title"><i class="fas fa-boxes text-info"></i> Barang Terbaru</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table m-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Stok</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangTerbaru as $b)
                            <tr>
                                <td>{{ $b->nama_barang }}</td>
                                <td><span class="badge badge-info">{{ $b->stok }}</span></td>
                                <td>Rp. {{ number_format($b->harga, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('barang.index') }}" class="text-sm">Lihat Semua Barang</a>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header border-transparent">
                <h3 class="card-title"><i class="fas fa-user-graduate text-success"></i> Mahasiswa Terbaru</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table m-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mahasiswaTerbaru as $m)
                            <tr>
                                <td>{{ $m->nama }}</td>
                                <td>{{ $m->jurusan }}</td>
                                <td>
                                    @if($m->jenis_kelamin == 'Laki-laki')
                                        <span class="badge badge-primary">L</span>
                                    @else
                                        <span class="badge badge-danger">P</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('mahasiswa.index') }}" class="text-sm">Lihat Semua Mahasiswa</a>
            </div>
        </div>
    </div>
</div>

{{-- ==================== OPERATOR BARANG DASHBOARD ==================== --}}
@elseif(auth()->user()->isOperatorBarang())

<!-- Info Boxes Operator Barang -->
<div class="row">
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalBarang }}</h3>
                <p>Total Jenis Barang</p>
            </div>
            <div class="icon">
                <i class="fas fa-boxes"></i>
            </div>
            <a href="{{ route('barang.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalStok }}</h3>
                <p>Total Stok Tersedia</p>
            </div>
            <div class="icon">
                <i class="fas fa-cubes"></i>
            </div>
            <a href="{{ route('barang.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-4 col-md-12 col-sm-12 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>Rp. {{ number_format($nilaiInventaris, 0, ',', '.') }}</h3>
                <p>Nilai Inventaris</p>
            </div>
            <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <a href="{{ route('barang.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Barang Terbaru -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clock"></i> Barang Terbaru</h3>
        <div class="card-tools">
            <a href="{{ route('barang.create') }}" class="btn btn-sm btn-info">
                <i class="fas fa-plus"></i> Tambah Barang
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped m-0">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangTerbaru as $b)
                    <tr>
                        <td>{{ $b->nama_barang }}</td>
                        <td><span class="badge badge-info">{{ $b->stok }} unit</span></td>
                        <td>Rp. {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td>{{ $b->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data barang</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-center">
        <a href="{{ route('barang.index') }}">Lihat Semua Barang <i class="fas fa-arrow-right"></i></a>
    </div>
</div>

{{-- ==================== OPERATOR MAHASISWA DASHBOARD ==================== --}}
@elseif(auth()->user()->isOperatorMahasiswa())

<!-- Info Boxes Operator Mahasiswa -->
<div class="row">
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalMahasiswa }}</h3>
                <p>Total Mahasiswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="{{ route('mahasiswa.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalLaki }}</h3>
                <p>Laki-laki</p>
            </div>
            <div class="icon">
                <i class="fas fa-male"></i>
            </div>
            <a href="{{ route('mahasiswa.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-4 col-md-12 col-sm-12 col-12">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalPerempuan }}</h3>
                <p>Perempuan</p>
            </div>
            <div class="icon">
                <i class="fas fa-female"></i>
            </div>
            <a href="{{ route('mahasiswa.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Mahasiswa Terbaru -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clock"></i> Mahasiswa Terbaru</h3>
        <div class="card-tools">
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-sm btn-success">
                <i class="fas fa-plus"></i> Tambah Mahasiswa
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped m-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswaTerbaru as $m)
                    <tr>
                        <td>{{ $m->nama }}</td>
                        <td>{{ $m->jurusan }}</td>
                        <td>
                            @if($m->jenis_kelamin == 'Laki-laki')
                                <span class="badge badge-primary">Laki-laki</span>
                            @else
                                <span class="badge badge-danger">Perempuan</span>
                            @endif
                        </td>
                        <td>{{ $m->no_telepon ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data mahasiswa</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-center">
        <a href="{{ route('mahasiswa.index') }}">Lihat Semua Mahasiswa <i class="fas fa-arrow-right"></i></a>
    </div>
</div>

@endif

@endsection

