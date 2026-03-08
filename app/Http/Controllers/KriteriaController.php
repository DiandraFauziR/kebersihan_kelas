<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kriteria::query();

        if ($request->search) {
            $query->where('nama_kriteria', 'like', '%'.$request->search.'%')
                ->orWhere('bobot', 'like', '%'.$request->search.'%');
        }

        $kriteria = $query->latest()->paginate(5);
        return view('kriteria.index', compact('kriteria'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kriteria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'bobot' => 'required|numeric|min:0'
        ]);

        // Hitung total bobot lama
        $totalBobot = Kriteria::sum('bobot');

        // Total baru setelah ditambah
        $totalBaru = $totalBobot + $request->bobot;

        if ($totalBaru > 100) {
            return back()
                ->withErrors(['bobot' => 'Total bobot tidak boleh lebih dari 100'])
                ->withInput();
        }

        Kriteria::create($request->all());

        return redirect()->route('kriteria.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('kriteria.edit', compact('kriteria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'bobot' => 'required|numeric|min:0'
        ]);

        $kriteria = Kriteria::findOrFail($id);

        // Total semua bobot kecuali yang sedang diedit
        $totalBobot = Kriteria::where('id', '!=', $id)->sum('bobot');

        $totalBaru = $totalBobot + $request->bobot;

        if ($totalBaru > 100) {
            return back()
                ->withErrors(['bobot' => 'Total bobot tidak boleh lebih dari 100'])
                ->withInput();
        }

        $kriteria->update($request->all());

        return redirect()->route('kriteria.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->route('kriteria.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}
