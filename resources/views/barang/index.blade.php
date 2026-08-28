
@extends('layout.app')

@section('title', 'Data Barang')

@section('styles')
<style>
    .barcode {
        width: 80px !important;
        height: auto !important;
    }
    td, th {
        vertical-align: middle !important;
    }
    @media (max-width: 768px) {
        .barcode {
            width: 60px !important;
        }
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
<!-- Grafik Jumlah Barang -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-bar"></i> Grafik Jumlah Barang</h3>
    </div>
    <div class="card-body">
        <div class="chart-container" style="position: relative; width: 100%;">
            <canvas id="chartBarang" height="100"></canvas>
        </div>
    </div>
</div>

<!-- Tabel Data Barang -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-boxes"></i> Tabel Data Barang</h3>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <!-- Tombol Tambah & Filter -->
        <div class="row mb-3">
            <div class="col-md-6 col-sm-12 mb-2">
                <a href="{{ route('barang.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>
            <div class="col-md-6 col-sm-12">
                <form action="{{ route('barang.index') }}" method="GET" class="form-inline justify-content-md-end">
                    <select name="kategori" class="form-control mr-2 mb-2">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-success mb-2">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Responsive -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Barcode</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $index => $barang)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->stok }}</td>
                        <td class="text-nowrap">Rp. {{ number_format($barang->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <svg class="barcode"
                                 jsbarcode-value="{{ $barang->kode_barang }}"
                                 jsbarcode-width="1"
                                 jsbarcode-height="30"
                                 jsbarcode-fontsize="10"
                                 jsbarcode-margin="3"
                                 jsbarcode-displayvalue="true">
                            </svg>
                        </td>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($barang->tanggal)->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-success mb-1">
                                <i class="fas fa-edit"></i> <span class="d-none d-md-inline">Ubah</span>
                            </a>
                            <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?')">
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
                        <td colspan="7" class="text-center">Belum ada data barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    JsBarcode(".barcode").init();
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctx = document.getElementById('chartBarang').getContext('2d');
    var chartBarang = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Jumlah Barang',
              data: {!! json_encode($chartValues) !!},
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(153, 102, 255, 0.8)',
                    'rgba(255, 159, 64, 0.8)',
                    'rgba(199, 199, 199, 0.8)'
                ],
                borderWidth: 1
            }]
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

