<?php

namespace App\Http\Controllers;

use App\Models\Pengajar;
use Illuminate\Http\Request;

class PengajarController extends Controller
{
    public function index()
    {
        $pengajars = Pengajar::all();
        return view('pengajar.index', compact('pengajars'));
    }

    public function create()
    {
        return view('pengajar.create');
    }

    public function store(Request $request)
    {
        Pengajar::create($request->all());

        return redirect()->route('pengajar.index');
    }

    public function edit($id)
    {
        $pengajar = Pengajar::findOrFail($id);

        return view('pengajar.edit', compact('pengajar'));
    }

    public function update(Request $request, $id)
    {
        $pengajar = Pengajar::findOrFail($id);

        $pengajar->update($request->all());

        return redirect()->route('pengajar.index');
    }

    public function destroy($id)
    {
        Pengajar::findOrFail($id)->delete();

        return redirect()->route('pengajar.index');
    }
}