<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Mengambil data kelas dengan rata-rata skor_total dari relasi penilaians
        $rankings = \App\Models\Kelas::withAvg('penilaians', 'skor_total')
            ->orderBy('penilaians_avg_skor_total', 'desc')
            ->take(3)
            ->get();

        return view('welcome', compact('rankings'));
    }
}
