<?php

namespace App\Http\Controllers;

use App\Models\Apply;
use App\Models\Project;
use App\Models\Kriteria;
use App\Models\Vendor;
use App\Models\ApplyCriteria;
use App\Services\SAWService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplyController extends Controller
{
    protected $sawService;

    public function __construct(SAWService $sawService)
    {
        $this->sawService = $sawService;
    }

    public function show($projectId)
    {
        $project = Project::findOrFail($projectId);
        $criterias = Kriteria::all(); // Ubah ke 'criterias'
        
        // Cek apakah user sudah apply
        $existingApply = Apply::where('project_id', $projectId)
                            ->where('user_id', auth()->id())
                            ->first();
        
        if ($existingApply) {
            return redirect()->route('user.projects.index')
                        ->with('error', 'Anda sudah apply pada project ini');
        }

        // Cek apakah user punya vendor
        $vendor = Vendor::where('user_id', auth()->id())->first();
        if (!$vendor) {
            return redirect()->route('user.vendor.index')
                        ->with('error', 'Silakan lengkapi data vendor terlebih dahulu');
        }

        return view('user.projects.apply', compact('project', 'criterias', 'vendor')); // Ubah ke 'criterias'
    }

    public function store(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);
        $vendor = Vendor::where('user_id', auth()->id())->first();

        if (!$vendor) {
            return back()->with('error', 'Data vendor tidak ditemukan');
        }

        // Validasi
        $request->validate([
            'proposal_pdf' => 'required|file|mimes:pdf|max:5120',
            'portfolio_pdf' => 'nullable|file|mimes:pdf|max:5120',
            'data_pendukung_pdf' => 'nullable|file|mimes:pdf|max:5120',
            'catatan' => 'nullable|string|max:1000', // Tambahkan validasi catatan
        ]);

        // Validasi kriteria - sesuaikan dengan format view
        $criterias = Kriteria::all();
        $kriteriaRules = [];
        foreach ($criterias as $criteria) {
            $kriteriaRules['criterias.' . $criteria->id] = 'required|numeric|min:0'; // Ubah format
        }
        $request->validate($kriteriaRules);

        try {
            // Simpan file
            $proposalPath = $request->file('proposal_pdf')->store('applies/proposals', 'public');
            $portfolioPath = $request->hasFile('portfolio_pdf') ? 
                        $request->file('portfolio_pdf')->store('applies/portfolios', 'public') : null;
            $dataPendukungPath = $request->hasFile('data_pendukung_pdf') ? 
                            $request->file('data_pendukung_pdf')->store('applies/data-pendukung', 'public') : null;

            // Simpan apply
            $apply = Apply::create([
                'user_id' => auth()->id(),
                'vendor_id' => $vendor->id,
                'project_id' => $projectId,
                'status' => 'pending',
                'proposal_pdf' => $proposalPath,
                'portfolio_pdf' => $portfolioPath,
                'data_pendukung_pdf' => $dataPendukungPath,
                'catatan' => $request->catatan, // Tambahkan catatan
            ]);

            // Simpan nilai kriteria - sesuaikan dengan format view
            foreach ($criterias as $criteria) {
                ApplyCriteria::create([
                    'apply_id' => $apply->id,
                    'kriteria_id' => $criteria->id,
                    'nilai' => $request->input('criterias.' . $criteria->id), // Ubah format
                ]);
            }

            // Hitung ulang ranking SAW
            $this->sawService->calculateRanking($projectId);

            return redirect()->route('user.projects.index')
                        ->with('success', 'Berhasil apply project! Menunggu review dari admin.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal apply project: ' . $e->getMessage());
        }
}

    public function adminShow($applyId)
    {
        $apply = Apply::with(['user', 'vendor', 'project', 'applyCriterias.kriteria'])
                     ->findOrFail($applyId);
        
        return view('admin.applies.show', compact('apply'));
    }

    public function updateStatus(Request $request, $applyId)
    {
        $request->validate([
            'status' => 'required|in:pending,review,accepted,rejected',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $apply = Apply::findOrFail($applyId);
        $apply->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Status apply berhasil diupdate');
    }
}