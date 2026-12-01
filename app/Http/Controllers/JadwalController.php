<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('mataKuliah')
            ->where('user_id', Auth::id())
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $mataKuliahs = MataKuliah::where('user_id', Auth::id())->get();
        return view('jadwal.create', compact('mataKuliahs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'ruangan'        => 'nullable|string|max:50',
        ]);

        // Pastikan mata kuliah benar-benar milik user yang login
        MataKuliah::where('id', $validated['mata_kuliah_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated['user_id'] = Auth::id();
        Jadwal::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal kuliah berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        abort_if($jadwal->user_id !== Auth::id(), 403);
        $mataKuliahs = MataKuliah::where('user_id', Auth::id())->get();

        return view('jadwal.edit', compact('jadwal', 'mataKuliahs'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        abort_if($jadwal->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'ruangan'        => 'nullable|string|max:50',
        ]);

        MataKuliah::where('id', $validated['mata_kuliah_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal kuliah berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        abort_if($jadwal->user_id !== Auth::id(), 403);
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal kuliah berhasil dihapus.');
    }
}