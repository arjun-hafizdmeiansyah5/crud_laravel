<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('created_at', 'desc')->get();

        $prodiList = ['Teknik Elektro', 'Teknik Informatika', 'Teknik Listrik', 'Teknik Mesin'];
        $prodiLabels = $prodiList;
        $lakiLakiData = [];
        $perempuanData = [];

        foreach ($prodiList as $prodi) {
            $lakiLakiData[] = Mahasiswa::where('jurusan', $prodi)->where('jenis_kelamin', 'Laki-laki')->count();
            $perempuanData[] = Mahasiswa::where('jurusan', $prodi)->where('jenis_kelamin', 'Perempuan')->count();
        }

        return view('mahasiswa.index', compact('mahasiswas', 'prodiLabels', 'lakiLakiData', 'perempuanData'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'nama' => 'required',
            'email' => 'required|email|unique:mahasiswa,email',
            'jurusan' => 'required',
            'angkatan' => 'required|max:4',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/mahasiswa'), $filename);
            $data['foto'] = $filename;
        }

        Mahasiswa::create($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama' => 'required',
            'email' => 'required|email|unique:mahasiswa,email,' . $mahasiswa->id,
            'jurusan' => 'required',
            'angkatan' => 'required|max:4',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($mahasiswa->foto && file_exists(public_path('uploads/mahasiswa/' . $mahasiswa->foto))) {
                unlink(public_path('uploads/mahasiswa/' . $mahasiswa->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/mahasiswa'), $filename);
            $data['foto'] = $filename;
        }

        $mahasiswa->update($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->foto && file_exists(public_path('uploads/mahasiswa/' . $mahasiswa->foto))) {
            unlink(public_path('uploads/mahasiswa/' . $mahasiswa->foto));
        }

        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    public function exportExcel()
    {
        $mahasiswas = Mahasiswa::all();
        $filename = 'data_mahasiswa_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($mahasiswas) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'NIM', 'Nama', 'Email', 'Jurusan', 'Angkatan', 'Jenis Kelamin', 'No Telepon', 'Alamat']);

            $no = 1;
            foreach ($mahasiswas as $mhs) {
                fputcsv($file, [$no++, $mhs->nim, $mhs->nama, $mhs->email, $mhs->jurusan, $mhs->angkatan, $mhs->jenis_kelamin, $mhs->no_telepon, $mhs->alamat]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $mahasiswas = Mahasiswa::all();

        $html = '<html><head><title>Data Mahasiswa</title>';
        $html .= '<style>table{border-collapse:collapse;width:100%}th,td{border:1px solid #000;padding:5px;font-size:12px}th{background:#333;color:#fff}</style>';
        $html .= '</head><body>';
        $html .= '<h2 style="text-align:center">Data Mahasiswa</h2>';
        $html .= '<table><tr><th>No</th><th>NIM</th><th>Nama</th><th>Email</th><th>Jurusan</th><th>Angkatan</th><th>Jenis Kelamin</th><th>No Telepon</th><th>Alamat</th></tr>';

        $no = 1;
        foreach ($mahasiswas as $mhs) {
            $html .= "<tr><td>{$no}</td><td>{$mhs->nim}</td><td>{$mhs->nama}</td><td>{$mhs->email}</td><td>{$mhs->jurusan}</td><td>{$mhs->angkatan}</td><td>{$mhs->jenis_kelamin}</td><td>{$mhs->no_telepon}</td><td>{$mhs->alamat}</td></tr>";
            $no++;
        }

        $html .= '</table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="data_mahasiswa_' . date('Y-m-d') . '.pdf"');
    }
}

