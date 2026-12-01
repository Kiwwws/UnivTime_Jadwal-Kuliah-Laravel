@extends('layouts.app')
@section('title', 'Tambah Mata Kuliah')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Mata Kuliah Baru</div>
            <div class="card-body">
                <form action="{{ route('mata-kuliah.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kode Mata Kuliah</label>
                        <input type="text" name="kode_mk" value="{{ old('kode_mk') }}" placeholder="Contoh: IF101" class="form-control @error('kode_mk') is-invalid @enderror" required>
                        @error('kode_mk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk" value="{{ old('nama_mk') }}" placeholder="Contoh: Aplikasi Teknologi Online" class="form-control @error('nama_mk') is-invalid @enderror" required>
                        @error('nama_mk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dosen Pengampu</label>
                        <input type="text" name="dosen" value="{{ old('dosen') }}" class="form-control @error('dosen') is-invalid @enderror" required>
                        @error('dosen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah SKS</label>
                        <input type="number" name="sks" value="{{ old('sks', 3) }}" min="1" max="6" class="form-control @error('sks') is-invalid @enderror" required>
                        @error('sks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('mata-kuliah.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection