<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function index()
    {
        $tugasList = Tugas::with('mataKuliah')
            ->where('user_id', Auth::id())
            ->orderBy('status', 'asc')
            ->orderBy('deadline', 'asc')
            ->get();

        return view('tugas.index', compact('tugasList'));
    }

    public function create()
    {
        $mataKuliahs = MataKuliah::where('user_id', Auth::id())->get();
        return view('tugas.create', compact('mataKuliahs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'judul_tugas'    => 'required|string|max:150',
            'deskripsi'      => 'nullable|string',
            'deadline'       => 'required|date',
            'status'         => 'required|in:Belum Selesai,Selesai',
        ]);

        MataKuliah::where('id', $validated['mata_kuliah_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated['user_id'] = Auth::id();
        Tugas::create($validated);

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Tugas $tugas)
    {
        abort_if($tugas->user_id !== Auth::id(), 403);
        $mataKuliahs = MataKuliah::where('user_id', Auth::id())->get();

        return view('tugas.edit', compact('tugas', 'mataKuliahs'));
    }

    public function update(Request $request, Tugas $tugas)
    {
        abort_if($tugas->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'judul_tugas'    => 'required|string|max:150',
            'deskripsi'      => 'nullable|string',
            'deadline'       => 'required|date',
            'status'         => 'required|in:Belum Selesai,Selesai',
        ]);

        MataKuliah::where('id', $validated['mata_kuliah_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $tugas->update($validated);

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Tugas $tugas)
    {
        abort_if($tugas->user_id !== Auth::id(), 403);
        $tugas->delete();

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }
}