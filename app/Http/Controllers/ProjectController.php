<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Apply;
use App\Services\SAWService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $sawService;

    public function __construct(SAWService $sawService)
    {
        $this->sawService = $sawService;
    }

    // Method untuk admin
    public function index(Request $request)
    {
        $keyword = $request->get('search');
        
        $projects = Project::when($keyword, function ($query) use ($keyword) {
                        $query->where('nama_project', 'like', "%{$keyword}%")
                              ->orWhere('jenis_barang', 'like', "%{$keyword}%")
                              ->orWhere('deskripsi', 'like', "%{$keyword}%");
                    })
                    ->withCount('applies')
                    ->latest()
                    ->paginate(10);

        return view('admin.projects.index', compact('projects', 'keyword'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_project' => 'required|string|max:255',
            'jenis_barang' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'batas_pengajuan' => 'required|date|after:today',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        Project::create($request->all());

        return redirect()->route('admin.projects.index')
                        ->with('success', 'Project berhasil ditambahkan');
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'nama_project' => 'required|string|max:255',
            'jenis_barang' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'batas_pengajuan' => 'required|date',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        $project->update($request->all());

        return redirect()->route('admin.projects.index')
                        ->with('success', 'Project berhasil diupdate');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')
                        ->with('success', 'Project berhasil dihapus');
    }

    public function showApplies($projectId)
    {
        $project = Project::with(['applies' => function($query) {
                              $query->with(['user', 'vendor', 'applyCriterias.kriteria'])
                                    ->orderBy('ranking', 'asc');
                          }])
                          ->findOrFail($projectId);

        return view('admin.projects.applies', compact('project'));
    }

    // Method untuk user
    public function userIndex()
    {
        $projects = Project::active()
                          ->where('batas_pengajuan', '>', now())
                          ->with(['applies' => function($query) {
                              $query->where('user_id', auth()->id());
                          }])
                          ->latest()
                          ->paginate(10);

        return view('user.projects.index', compact('projects'));
    }

    public function recalculateRanking($projectId)
    {
        $this->sawService->calculateRanking($projectId);
        
        return back()->with('success', 'Ranking berhasil dihitung ulang');
    }
}