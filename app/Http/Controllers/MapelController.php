<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
    {
        // Ambil semua data mata pelajaran
        $mapels = Mapel::all();

        // Tampilkan ke view mapel.index
        return view('mapel.index', compact('mapels'));
    }

    public function create()
    {
        // Tampilkan form tambah mata pelajaran
        return view('mapel.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'kode_mapel' => 'required|unique:mapels,kode_mapel',
            'nama_mapel' => 'required',
            'kkm' => 'required|numeric|min:0|max:100',
        ]);

        // Simpan data mata pelajaran
        Mapel::create([
            'kode_mapel' => $request->kode_mapel,
            'nama_mapel' => $request->nama_mapel,
            'kkm' => $request->kkm,
        ]);

        // Kembali ke halaman daftar mata pelajaran
        return redirect()
            ->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Mapel $mapel)
    {
        // Tampilkan form edit mata pelajaran
        return view('mapel.edit', compact('mapel'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        // Validasi input
        $request->validate([
            'kode_mapel' => 'required|unique:mapels,kode_mapel,' . $mapel->id,
            'nama_mapel' => 'required',
            'kkm' => 'required|numeric|min:0|max:100',
        ]);

        // Perbarui data mata pelajaran
        $mapel->update([
            'kode_mapel' => $request->kode_mapel,
            'nama_mapel' => $request->nama_mapel,
            'kkm' => $request->kkm,
        ]);

        // Kembali ke halaman daftar mata pelajaran
        return redirect()
            ->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Mapel $mapel)
    {
        // Hapus data mata pelajaran
        $mapel->delete();

        // Kembali ke halaman daftar mata pelajaran
        return redirect()
            ->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}
