<?php

namespace App\Http\Controllers;

use App\Models\Transaksi; // Pastikan memanggil Transaksi
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function store(Request $request)
    {
        Transaksi::create([
            'nama_siswa' => $request->nama_siswa,
            'nominal'    => $request->nominal,
            'status'     => $request->status,
        ]);

        return redirect()->route('dashboard');
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'nama_siswa' => $request->nama_siswa,
            'nominal'    => $request->nominal,
            'status'     => $request->status,
        ]);

        return redirect()->route('dashboard');
    }

    public function destroy($id)
    {
        Transaksi::findOrFail($id)->delete();
        return redirect()->route('dashboard');
    }
}