<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function semua(Request $request)
    {
        $query = Penilaian::with('kelas');

        if ($request->dari && $request->sampai) {
            $query->whereBetween('tanggal_penilaian', [
                $request->dari,
                $request->sampai
            ]);
        }

        $data = $query->orderBy('tanggal_penilaian','desc')->get();

        // Ranking
        $ranking = Penilaian::select(
                'kelas_id',
                DB::raw('AVG(skor_total) as rata_rata')
            )
            ->groupBy('kelas_id')
            ->orderByDesc('rata_rata')
            ->with('kelas')
            ->get();

        $pdf = Pdf::loadView('laporan.semua', [
            'data' => $data,
            'ranking' => $ranking,
            'dari' => $request->dari,
            'sampai' => $request->sampai
        ])->setPaper('A4','portrait');

        return $pdf->download('Laporan_Semua_Kelas.pdf');
    }

    public function perKelas(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $query = Penilaian::where('kelas_id',$id);

        if ($request->dari && $request->sampai) {
            $query->whereBetween('tanggal_penilaian', [
                $request->dari,
                $request->sampai
            ]);
        }

        $data = $query->orderBy('tanggal_penilaian','desc')->get();

        $rata = $data->avg('skor_total');

        $pdf = Pdf::loadView('laporan.perkelas', [
            'data' => $data,
            'kelas' => $kelas,
            'rata' => $rata,
            'dari' => $request->dari,
            'sampai' => $request->sampai
        ])->setPaper('A4','portrait');

        return $pdf->download('Laporan_'.$kelas->nama_kelas.'.pdf');
    }
}
