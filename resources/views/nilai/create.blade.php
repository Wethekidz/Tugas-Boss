
@extends('layouts.main')

@section('title', 'Input Nilai Siswa')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Input Nilai Siswa</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('nilai.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="siswa_id" class="form-label">
                        Pilih Siswa
                    </label>
                    <select name="siswa_id" id="siswa_id"
                        class="form-select" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswa as $item)
    <option value="{{ $item->id }}"
        {{ old('siswa_id') == $item->id ? 'selected' : '' }}>
        {{ $item->nama }}
    </option>
@endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="mapel_id" class="form-label">
                        Mata Pelajaran
                    </label>
                    <select name="mapel_id" id="mapel_id"
                        class="form-select" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach ($mapel as $item)
                            <option value="{{ $item->id }}"
                               {{ old('mapel_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="nilai_tugas" class="form-label">
                        Nilai Tugas (30%)
                    </label>
                    <input type="number" name="nilai_tugas"
                        id="nilai_tugas" class="form-control"
                        min="0" max="100" step="0.01"
                        value="{{ old('nilai_tugas') }}" required>
                </div>

                <div class="mb-3">
                    <label for="nilai_uts" class="form-label">
                        Nilai UTS (30%)
                    </label>
                    <input type="number" name="nilai_uts"
                        id="nilai_uts" class="form-control"
                        min="0" max="100" step="0.01"
                        value="{{ old('nilai_uts') }}" required>
                </div>

                <div class="mb-3">
                    <label for="nilai_uas" class="form-label">
                        Nilai UAS (40%)
                    </label>
                    <input type="number" name="nilai_uas"
                        id="nilai_uas" class="form-control"
                        min="0" max="100" step="0.01"
                        value="{{ old('nilai_uas') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Nilai
                </button>

                <a href="{{ route('nilai.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
