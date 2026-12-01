@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h3>
    <p class="text-muted">Ringkasan akademik Anda di UnivTime.</p>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Mata Kuliah</h6>
                <h2 class="fw-bold text-primary">{{ $totalMk }}</h2>
                <a href="{{ route('mata-kuliah.index') }}" class="btn btn-sm btn-outline-primary mt-2">Kelola Mata Kuliah</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Jadwal Kuliah</h6>
                <h2 class="fw-bold text-success">{{ $totalJadwal }}</h2>
                @if(Route::has('jadwal.index'))
                    <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-outline-success mt-2">Lihat Jadwal</a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Tugas Belum Selesai</h6>
                <h2 class="fw-bold text-danger">{{ $tugasBelumSelesai }}</h2>
                @if(Route::has('tugas.index'))
                    <a href="{{ route('tugas.index') }}" class="btn btn-sm btn-outline-danger mt-2">Lihat Tugas</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection