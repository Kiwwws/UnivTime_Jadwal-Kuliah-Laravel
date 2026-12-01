@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Daftar Tugas Kuliah</h3>
        <a href="{{ route('tugas.create') }}" class="btn btn-primary">+ Tambah Tugas</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Judul Tugas</th>
                        <th>Mata Kuliah</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tugasList as $tugas)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $tugas->judul_tugas }}</div>
                                @if ($tugas->deskripsi)
                                    <small class="text-muted">{{ Str::limit($tugas->deskripsi, 60) }}</small>
                                @endif
                            </td>
                            <td>{{ $tugas->mataKuliah->nama_mk }}</td>
                            <td>{{ $tugas->deadline->format('d M Y, H:i') }}</td>
                            <td>
                                @if ($tugas->status === 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Selesai</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('tugas.edit', $tugas->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('tugas.destroy', $tugas->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada tugas yang dicatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection