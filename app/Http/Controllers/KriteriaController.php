<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    // Display a listing of the resource.
    public function index()
    {
        $kriterias = Kriteria::all();
        return view('admin.kriterias.index', compact('kriterias'));
    }

    // Show the form for creating a new resource.
    public function create()
    {
        return view('admin.kriterias.create');
    }

    // Store a newly created resource in storage.
    public function store(Request $request)
    {
        $activeProjectsWithApplies = Project::where('status', 'aktif')
            ->whereHas('applies')
            ->exists();

        if ($activeProjectsWithApplies) {
            return back()->withErrors([
                'error' => 'Tidak dapat menambah kriteria. Ada proyek aktif dengan vendor yang sudah apply.'
            ]);
        }

        // Validasi total bobot
        $totalBobot = Kriteria::sum('bobot') + $request->bobot;
        if ($totalBobot > 1.0) {
            return back()->withErrors([
                'bobot' => 'Total bobot semua kriteria tidak boleh melebihi 1.0. Saat ini: ' . $totalBobot
            ]);
        }

        Kriteria::create($request->all());
        return redirect()->route('admin.kriterias.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    // Display the specified resource.
    public function show(Kriteria $kriteria)
    {
        return view('admin.kriterias.show', compact('kriteria'));
    }

    // Show the form for editing the specified resource.
    public function edit(Kriteria $kriteria)
    {
        return view('admin.kriterias.edit', compact('kriteria'));
    }

    // Update the specified resource in storage.
    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric',
            'tipe' => 'required|string|max:255',
        ]);

        $kriteria->update($request->all());
        return redirect()->route('admin.kriterias.index')->with('success', 'Kriteria updated successfully.');
    }

    // Remove the specified resource from storage.
    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        return redirect()->route('admin.kriterias.index')->with('success', 'Kriteria deleted successfully.');
    }
}
