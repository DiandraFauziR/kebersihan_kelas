<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ranking
        $ranking = Penilaian::select(
                'kelas_id',
                DB::raw('AVG(skor_total) as rata_rata')
            )
            ->groupBy('kelas_id')
            ->with('kelas')
            ->orderByDesc('rata_rata')
            ->get();

        $top3 = $ranking->take(3);
        $jumlahKelas = Kelas::count();

        // 🔥 Perkembangan per kelas (per hari)
        $perkembangan = Penilaian::select(
            'kelas_id',
            DB::raw('DATE(tanggal_penilaian) as tanggal'),
            DB::raw('AVG(skor_total) as rata_rata')
        )
        ->groupBy(
            'kelas_id',
            DB::raw('DATE(tanggal_penilaian)')
        )
        ->orderBy(DB::raw('DATE(tanggal_penilaian)'), 'ASC')
        ->with('kelas')
        ->get()
        ->groupBy('kelas.nama_kelas');

        $grafikBarTanggal = Penilaian::select(
            DB::raw('DATE(tanggal_penilaian) as tanggal'),
            DB::raw('AVG(skor_total) as rata_rata')
        )
        ->groupBy(DB::raw('DATE(tanggal_penilaian)'))
        ->orderBy('tanggal', 'ASC')
        ->get();

        return view('dashboard', compact(
            'ranking',
            'top3',
            'jumlahKelas',
            'perkembangan',
            'grafikBarTanggal'
        ));
    }
}
