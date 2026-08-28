<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Mahasiswa;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = ['user' => $user];

        if ($user->isAdmin()) {
            $data['totalBarang'] = Barang::count();
            $data['totalMahasiswa'] = Mahasiswa::count();
            $data['totalPegawai'] = Pegawai::count();
            $data['totalAkun'] = User::count();
            $data['barangTerbaru'] = Barang::latest()->take(5)->get();
            $data['mahasiswaTerbaru'] = Mahasiswa::latest()->take(5)->get();
        } elseif ($user->isOperatorBarang()) {
            $data['totalBarang'] = Barang::count();
            $data['totalStok'] = Barang::sum('stok');
            $data['nilaiInventaris'] = Barang::selectRaw('SUM(stok * harga) as total')->value('total') ?? 0;
            $data['barangTerbaru'] = Barang::latest()->take(5)->get();
        } elseif ($user->isOperatorMahasiswa()) {
            $data['totalMahasiswa'] = Mahasiswa::count();
            $data['totalLaki'] = Mahasiswa::where('jenis_kelamin', 'Laki-laki')->count();
            $data['totalPerempuan'] = Mahasiswa::where('jenis_kelamin', 'Perempuan')->count();
            $data['mahasiswaTerbaru'] = Mahasiswa::latest()->take(5)->get();
        }

        return view('dashboard.index', $data);
    }
}

