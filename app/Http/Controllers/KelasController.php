<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $kelas = Kelas::all();
        return view('kelas.index', compact('kelas'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('kelas.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'pengajar' => $request->pengajar,
        ]);

        return redirect()->route('kelas.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('kelas.edit', compact('kelas'));
    }

   public function update(Request $request, $id)
{
    $kelas = Kelas::findOrFail($id);

    $kelas->update([
        'nama_kelas' => $request->nama_kelas,
        'pengajar' => $request->pengajar,
        'hari' => $request->hari,
        'jam' => $request->jam,
        'ruangan' => $request->ruangan,
    ]);

    return redirect()->route('kelas.index')
        ->with('success', 'Data berhasil diupdate');
}
    // HAPUS DATA
    public function destroy($id)
    {
        Kelas::findOrFail($id)->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data berhasil dihapus');
    }
}