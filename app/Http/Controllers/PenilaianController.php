<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\DetailPenilaian;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $penilaians = Penilaian::with('kelas')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('kelas', function ($q) use ($search) {
                    $q->where('nama_kelas', 'like', "%{$search}%");
                })
                ->orWhere('tanggal_penilaian', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5)
            ->withQueryString(); // supaya pagination tetap bawa search

        return view('penilaian.index', compact('penilaians', 'search'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $kriteria = Kriteria::all();

        return view('penilaian.create', compact('kelas', 'kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'tanggal_penilaian' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $total = 0;

        // Upload foto kalau ada
        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')
                            ->store('foto_penilaian', 'public');
        }

        // Buat penilaian utama
        $penilaian = Penilaian::create([
            'user_id' => Auth::id(),
            'kelas_id' => $request->kelas_id,
            'tanggal_penilaian' => $request->tanggal_penilaian, // ← sekarang bisa pilih
            'skor_total' => 0,
            'catatan' => $request->catatan,
            'foto' => $path
        ]);

        // Simpan detail per kriteria
        foreach ($request->skor as $kriteria_id => $nilai) {

            $kriteria = Kriteria::find($kriteria_id);

            DetailPenilaian::create([
                'penilaian_id' => $penilaian->id,
                'kriteria_id' => $kriteria_id,
                'skor' => $nilai
            ]);

            $total += ($nilai * $kriteria->bobot) / 100;
        }

        // Update total skor
        $penilaian->update([
            'skor_total' => $total
        ]);

        return redirect()->route('penilaian.index')
                        ->with('success', 'Penilaian berhasil disimpan');
    }


    public function show(Penilaian $penilaian)
    {
        $penilaian->load('kelas', 'details.kriteria');

        return view('penilaian.show', compact('penilaian'));
    }

}
