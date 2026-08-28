<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function index()
    {
        $akuns = User::orderBy('created_at', 'desc')->get();
        return view('akun.index', compact('akuns'));
    }

    public function create()
    {
        return view('akun.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
            'role' => 'required|in:admin,operator_barang,operator_mahasiswa',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('akun.index')->with('success', 'Akun berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $akun = User::findOrFail($id);
        return view('akun.edit', compact('akun'));
    }

    public function update(Request $request, $id)
    {
        $akun = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $akun->id,
            'email' => 'required|email|unique:users,email,' . $akun->id,
            'password' => 'nullable|min:5',
            'role' => 'required|in:admin,operator_barang,operator_mahasiswa',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $akun->update($data);
        return redirect()->route('akun.index')->with('success', 'Akun berhasil diupdate!');
    }

    public function destroy($id)
    {
        $akun = User::findOrFail($id);

        if ($akun->id === auth()->id()) {
            return redirect()->route('akun.index')->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        $akun->delete();
        return redirect()->route('akun.index')->with('success', 'Akun berhasil dihapus!');
    }
}

