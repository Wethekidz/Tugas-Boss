@extends('layouts.main')

@section('title', 'Edit Data Kelas')

@section('content')
<div class="container-fluid py-3">

    <h3 class="mb-4">Edit Data Kelas</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input kamu:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('kelas.update', ['kelas' => $kelas->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_kelas" class="form-label">Nama Kelas</label>
                    <input
                        type="text"
                        name="nama_kelas"
                        id="nama_kelas"
                        class="form-control"
                        value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="tingkat" class="form-label">Tingkat</label>
                    <input
                        type="text"
                        name="tingkat"
                        id="tingkat"
                        class="form-control"
                        value="{{ old('tingkat', $kelas->tingkat) }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input
                        type="text"
                        name="jurusan"
                        id="jurusan"
                        class="form-control"
                        value="{{ old('jurusan', $kelas->jurusan) }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                    <input
                        type="text"
                        name="tahun_ajaran"
                        id="tahun_ajaran"
                        class="form-control"
                        value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>

</div>
@endsection