<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        // Ambil semua data siswa beserta relasi kelas
        $siswas = Siswa::with('kelas')->get();

        // Tampilkan ke view siswa.index
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        // Ambil semua data kelas untuk pilihan pada form
        $kelas = Kelas::all();

        // Tampilkan form tambah siswa
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        // Simpan data siswa baru
        Siswa::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'kelas_id' => $request->kelas_id,
        ]);

        // Kembali ke halaman daftar siswa
        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        // Ambil relasi kelas dan nilai beserta mata pelajaran
        $siswa->load([
            'kelas',
            'nilais.mapel'
        ]);

        // Tampilkan detail siswa
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        // Ambil semua data kelas untuk pilihan pada form edit
        $kelas = Kelas::all();

        // Tampilkan form edit siswa
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        // Validasi input
        $request->validate([
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        // Perbarui data siswa
        $siswa->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'kelas_id' => $request->kelas_id,
        ]);

        // Kembali ke halaman daftar siswa
        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        // Hapus data siswa
        $siswa->delete();

        // Kembali ke halaman daftar siswa
        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
