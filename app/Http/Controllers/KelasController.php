<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        // Ambil semua data kelas beserta jumlah siswa
        $kelas = Kelas::withCount('siswas')->get();

        // Kirim data ke view kelas.index
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        // Tampilkan form tambah kelas
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_kelas' => 'required',
            'tingkat' => 'required',
            'jurusan' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        // Simpan data kelas
        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'jurusan' => $request->jurusan,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()
            ->route('kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        // Tampilkan form edit
        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        // Validasi input
        $request->validate([
            'nama_kelas' => 'required',
            'tingkat' => 'required',
            'jurusan' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        // Update data kelas
        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'jurusan' => $request->jurusan,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()
            ->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        // Hapus data kelas
        $kelas->delete();

        return redirect()
            ->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}