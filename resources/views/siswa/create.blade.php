@extends('layouts.main')

@section('title', 'Tambah Data Siswa')

@section('content')
<div class="container-fluid py-3">

    <h3 class="mb-4">Tambah Data Siswa</h3>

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

            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nis" class="form-label">NIS</label>
                    <input
                        type="text"
                        name="nis"
                        id="nis"
                        class="form-control"
                        value="{{ old('nis') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        name="nama"
                        id="nama"
                        class="form-control"
                        value="{{ old('nama') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label">
                        Jenis Kelamin
                    </label>

                    <select
                        name="jenis_kelamin"
                        id="jenis_kelamin"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option
                            value="Laki-Laki"
                            {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}
                        >
                            Laki-laki
                        </option>
                        <option
                            value="Perempuan"
                            {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}
                        >
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea
                        name="alamat"
                        id="alamat"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('alamat') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label">No. HP</label>
                    <input
                        type="text"
                        name="no_hp"
                        id="no_hp"
                        class="form-control"
                        value="{{ old('no_hp') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="kelas_id" class="form-label">Kelas</label>

                    <select
                        name="kelas_id"
                        id="kelas_id"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Kelas --</option>

                        @foreach ($kelas as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ old('kelas_id') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection