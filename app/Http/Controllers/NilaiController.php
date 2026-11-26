<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        // Ambil semua nilai beserta relasi siswa dan mapel
        $nilais = Nilai::with(['siswa', 'mapel'])->get();

        return view('nilai.index', compact('nilais'));
    }

   
public function create()
{
    // Ambil data siswa dan mata pelajaran untuk form
    $siswa = Siswa::all();
    $mapel = Mapel::all();

    return view('nilai.create', compact('siswa', 'mapel'));
}


    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        // Hitung nilai akhir
        $nilai_akhir =
            ($request->nilai_tugas * 0.3) +
            ($request->nilai_uts * 0.3) +
            ($request->nilai_uas * 0.4);

        // Tentukan keterangan kelulusan
        $keterangan = $nilai_akhir >= 75
            ? 'Lulus'
            : 'Tidak Lulus';

        // Simpan data nilai
        Nilai::create([
            'siswa_id' => $request->siswa_id,
            'mapel_id' => $request->mapel_id,
            'nilai_tugas' => $request->nilai_tugas,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'nilai_akhir' => $nilai_akhir,
            'keterangan' => $keterangan,
        ]);

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil ditambahkan.');
    }

    public function show(Nilai $nilai)
    {
        // Ambil relasi siswa dan mata pelajaran
        $nilai->load(['siswa', 'mapel']);

        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        // Ambil data siswa dan mata pelajaran untuk form edit
        $siswas = Siswa::all();
        $mapels = Mapel::all();

        return view(
            'nilai.edit',
            compact('nilai', 'siswas', 'mapels')
        );
    }

    public function update(Request $request, Nilai $nilai)
    {
        // Validasi input
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        // Hitung ulang nilai akhir
        $nilai_akhir =
            ($request->nilai_tugas * 0.3) +
            ($request->nilai_uts * 0.3) +
            ($request->nilai_uas * 0.4);

        // Tentukan ulang keterangan kelulusan
        $keterangan = $nilai_akhir >= 75
            ? 'Lulus'
            : 'Tidak Lulus';

        // Perbarui data nilai
        $nilai->update([
            'siswa_id' => $request->siswa_id,
            'mapel_id' => $request->mapel_id,
            'nilai_tugas' => $request->nilai_tugas,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'nilai_akhir' => $nilai_akhir,
            'keterangan' => $keterangan,
        ]);

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        // Hapus data nilai
        $nilai->delete();

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil dihapus.');
    }
}