<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalMk = $user->mataKuliahs()->count();
        $totalJadwal = class_exists(\App\Models\Jadwal::class) ? $user->jadwals()->count() : 0;
        $tugasBelumSelesai = class_exists(\App\Models\Tugas::class)
            ? $user->tugas()->where('status', 'Belum Selesai')->count()
            : 0;

        return view('dashboard', compact('totalMk', 'totalJadwal', 'tugasBelumSelesai'));
    }
}