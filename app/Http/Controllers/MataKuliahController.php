<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MataKuliahController extends Controller
{
    public function index()
    {
        $mataKuliahs = Auth::user()->mataKuliahs()->latest()->get();
        return view('mata_kuliah.index', compact('mataKuliahs'));
    }

    public function create()
    {
        return view('mata_kuliah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk' => ['required', 'string', 'max:15'],
            'nama_mk' => ['required', 'string', 'max:100'],
            'dosen' => ['required', 'string', 'max:100'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $validated['user_id'] = Auth::id();
        MataKuliah::create($validated);

        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah)
    {
        if ($mataKuliah->user_id !== Auth::id()) {
            abort(403);
        }

        return view('mata_kuliah.edit', compact('mataKuliah'));
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        if ($mataKuliah->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'kode_mk' => ['required', 'string', 'max:15'],
            'nama_mk' => ['required', 'string', 'max:100'],
            'dosen' => ['required', 'string', 'max:100'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $mataKuliah->update($validated);

        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        if ($mataKuliah->user_id !== Auth::id()) {
            abort(403);
        }

        $mataKuliah->delete();

        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}