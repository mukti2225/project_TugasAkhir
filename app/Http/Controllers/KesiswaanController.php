<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Ekstrakulikuler;
use App\Models\Ptn;
use Illuminate\Http\Request;

class KesiswaanController extends Controller
{
    public function alumni(Request $request)
    {
        $currentYear = (int) date('Y');
        $selectedYear = (int) $request->query('tahun', $currentYear);

        $alumni = Alumni::latest()->get();

        // Hanya tampilkan data kelulusan PTN di tahun sekarang secara default
        $ptn = Ptn::where(function($q) use ($selectedYear) {
            $q->where('tahun_lulus', $selectedYear)
              ->orWhere(function($sq) use ($selectedYear) {
                  $sq->whereNull('tahun_lulus')
                     ->whereYear('created_at', $selectedYear);
              });
        })->latest()->get();

        // Daftar tahun yang ada jika pengunjung ingin melihat arsip angkatan
        $availableYears = Ptn::selectRaw('COALESCE(tahun_lulus, YEAR(created_at)) as tahun')
            ->distinct()
            ->pluck('tahun')
            ->filter()
            ->map(fn($y) => (int) $y)
            ->unique()
            ->sortDesc()
            ->values();

        return view('kesiswaan.alumni', compact('alumni', 'ptn', 'currentYear', 'selectedYear', 'availableYears'));
    }

    public function ekstrakulikuler()
    {
        $ekstrakulikuler = Ekstrakulikuler::latest()->get();
        $categories = $ekstrakulikuler->pluck('kategori')->filter()->unique()->values();

        return view('kesiswaan.ekstrakulikuler', compact('ekstrakulikuler', 'categories'));
    }
}
