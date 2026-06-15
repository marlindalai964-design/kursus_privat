<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

use App\Models\Siswa;
use App\Models\Pengajar;
use App\Models\Kelas;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'siswa' => Siswa::all(),
            'pengajar' => Pengajar::all(),
            'kelas' => Kelas::all(),
            'transaksi' => Transaksi::all(),
        ]);
    }

    // ================= SISWA =================
    public function storeSiswa(Request $request)
    {
        $exists = Siswa::where('nama', $request->nama)
            ->where('kelas', $request->kelas)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Siswa sudah ada!');
        }

        Siswa::create($request->all());

        return back()->with('success', 'Siswa berhasil ditambahkan');
    }

    public function deleteSiswa($id)
    {
        Siswa::findOrFail($id)->delete();
        return back();
    }

    // ================= PENGAJAR =================
    public function storePengajar(Request $request)
    {
        $exists = Pengajar::where('nama', $request->nama)
            ->where('mata_pelajaran', $request->mata_pelajaran)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Pengajar sudah ada!');
        }

        Pengajar::create($request->all());

        return back()->with('success', 'Pengajar berhasil ditambahkan');
    }

    public function deletePengajar($id)
    {
        Pengajar::findOrFail($id)->delete();
        return back();
    }

    // ================= KELAS =================
    public function storeKelas(Request $request)
    {
        $exists = Kelas::where('nama_kelas', $request->nama_kelas)
            ->where('pengajar', $request->pengajar)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kelas sudah ada!');
        }

        Kelas::create($request->all());

        return back()->with('success', 'Kelas berhasil ditambahkan');
    }

    public function deleteKelas($id)
    {
        Kelas::findOrFail($id)->delete();
        return back();
    }

  // ================= TRANSAKSI =================
    public function storeTransaksi(Request $request)
    {
        // Validasi input form terlebih dahulu
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'nominal' => 'required|numeric',
        ]);

        // Simpan data yang sudah tervalidasi ke database
        Transaksi::create([
            'nama_siswa' => $validated['nama_siswa'],
            'nominal' => $validated['nominal'],
            'status' => 'Belum Bayar'
        ]);

        return back()->with('success', 'Transaksi berhasil dicatat');
    }

    public function deleteTransaksi($id)
    {
        Transaksi::findOrFail($id)->delete();
        
        return back()->with('success', 'Transaksi berhasil dihapus');
    }
}