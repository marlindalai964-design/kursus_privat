<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        return view('siswa.index', [
            'siswas' => Siswa::all()
        ]);
    }

    public function store(Request $request)
    {
        // 1. Validasi input form
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
        ]);

        // 2. Simpan langsung ke kolom 'kelas' sesuai database Anda
        Siswa::create([
            'nama' => $validated['nama'],
            'kelas' => $validated['kelas'], 
        ]);

        // 3. Kembali dengan pesan sukses
        return back()->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        return view('siswa.edit', [
            'siswa' => Siswa::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
        ]);

        // Update menggunakan kolom 'kelas'
        $siswa->update([
            'nama' => $validated['nama'],
            'kelas' => $validated['kelas'],
        ]);

        return back()->with('success', 'Data siswa berhasil diubah!');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return back()->with('success', 'Data siswa berhasil dihapus!');
    }
}