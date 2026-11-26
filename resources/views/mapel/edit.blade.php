@extends('layouts.main')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="container-fluid py-3">

    <h3 class="mb-4">Edit Mata Pelajaran</h3>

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

            <form action="{{ route('mapel.update', $mapel->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="kode_mapel" class="form-label">
                        Kode Mata Pelajaran
                    </label>

                    <input
                        type="text"
                        name="kode_mapel"
                        id="kode_mapel"
                        class="form-control"
                        value="{{ old('kode_mapel', $mapel->kode_mapel) }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="nama_mapel" class="form-label">
                        Nama Mata Pelajaran
                    </label>

                    <input
                        type="text"
                        name="nama_mapel"
                        id="nama_mapel"
                        class="form-control"
                        value="{{ old('nama_mapel', $mapel->nama_mapel) }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="kkm" class="form-label">KKM</label>

                    <input
                        type="number"
                        name="kkm"
                        id="kkm"
                        class="form-control"
                        min="0"
                        max="100"
                        value="{{ old('kkm', $mapel->kkm) }}"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('mapel.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>

</div>
@endsection