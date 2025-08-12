<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //search and pagination
        $keyword = $request->query('search');

        $query = Vendor::query();
        
        // Jika user biasa, hanya tampilkan vendor miliknya
        if (auth()->user()->role === 'user') {
            $vendor = Vendor::where('user_id', auth()->id())->first();
            return view('user.vendor.index', compact('vendor'));
        }
        
        $vendors = $query->when($keyword, function ($q) use ($keyword) {
                $q->where(function ($q2) use ($keyword) {
                    $q2->where('nama_perusahaan', 'like', "%{$keyword}%")
                    ->orWhere('bidang', 'like', "%{$keyword}%")
                    ->orWhere('kontak', 'like', "%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%");
                });
            })
            ->with('user') // Load user relationship for performance
            ->latest()
            ->paginate(5)
            ->appends(['search' => $keyword]);

        return view('admin.vendors.index', compact('vendors', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tidak diperlukan karena menggunakan modal di index
        return redirect()->route('admin.vendors.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Jika user biasa, cek apakah sudah punya vendor
        if (auth()->user()->role === 'user') {
            $existingVendor = Vendor::where('user_id', auth()->id())->first();
            if ($existingVendor) {
                return back()->withErrors(['error' => 'Anda sudah memiliki data vendor. Anda hanya dapat mengedit data yang sudah ada.']);
            }
        }

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/',
            'bidang'          => 'required|string|max:100',
            'kontak'          => 'required|string|max:50',
            'alamat'          => 'required|string|max:255',
            'dokumen_legal'   => 'required|file|mimes:pdf|max:2048',
        ], [
            'nama_perusahaan.regex' => 'Nama perusahaan hanya boleh berisi huruf dan spasi.',
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'bidang.required' => 'Bidang usaha wajib diisi.',
            'kontak.required' => 'Kontak wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'dokumen_legal.required' => 'Dokumen legal wajib diupload.',
            'dokumen_legal.file' => 'Dokumen legal harus berupa file.',
            'dokumen_legal.mimes' => 'Dokumen legal harus berupa file PDF.',
            'dokumen_legal.max' => 'Ukuran dokumen legal maksimal 2MB.',
        ]);

        // Set user_id sesuai dengan role user (jika admin, gunakan user_id dari form; jika user biasa, gunakan id sendiri)
        if (auth()->user()->role === 'admin') {
            // Admin bisa memilih user_id mana yang akan terkait dengan vendor
            $validated['user_id'] = $request->user_id ?? auth()->id();
        } else {
            // User biasa hanya bisa membuat vendor untuk dirinya sendiri
            $validated['user_id'] = auth()->id();
        }

        // Handle file upload
        if ($request->hasFile('dokumen_legal')) {
            $file = $request->file('dokumen_legal');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/dokumen_legal', $fileName);
            $validated['dokumen_legal'] = $fileName;
        }

        Vendor::create($validated);

        // Redirect berdasarkan role
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.vendors.index')->with('success', 'Vendor berhasil ditambahkan!');
        } else {
            return redirect()->route('user.vendor.index')->with('success', 'Data vendor berhasil disimpan!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Vendor $vendor)
    {
        // Tidak diperlukan karena menggunakan modal di index
        return redirect()->route('admin.vendors.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vendor $vendor)
    {
        // Tidak diperlukan karena menggunakan modal di index
        return redirect()->route('admin.vendors.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vendor $vendor)
    {
        // Jika user biasa, pastikan hanya bisa edit vendor miliknya sendiri
        if (auth()->user()->role === 'user' && $vendor->user_id !== auth()->id()) {
            return back()->withErrors(['error' => 'Anda tidak memiliki akses untuk mengedit vendor ini.']);
        }

        $rules = [
            'nama_perusahaan' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/',
            'bidang'          => 'required|string|max:100',
            'kontak'          => 'required|string|max:50',
            'alamat'          => 'required|string|max:255',
        ];
        
        // Jika vendor belum memiliki dokumen_legal, maka wajib diisi
        if (!$vendor->dokumen_legal) {
            $rules['dokumen_legal'] = 'required|file|mimes:pdf|max:2048';
        } else {
            $rules['dokumen_legal'] = 'nullable|file|mimes:pdf|max:2048';
        }
        
        $validated = $request->validate($rules, [
            'nama_perusahaan.regex' => 'Nama perusahaan hanya boleh berisi huruf dan spasi.',
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'bidang.required' => 'Bidang usaha wajib diisi.',
            'kontak.required' => 'Kontak wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'dokumen_legal.required' => 'Dokumen legal wajib diupload.',
            'dokumen_legal.file' => 'Dokumen legal harus berupa file.',
            'dokumen_legal.mimes' => 'Dokumen legal harus berupa file PDF.',
            'dokumen_legal.max' => 'Ukuran dokumen legal maksimal 2MB.',
        ]);

        // Handle file upload
        if ($request->hasFile('dokumen_legal')) {
            // Delete old file if exists
            if ($vendor->dokumen_legal) {
                $oldPath = storage_path('app/public/dokumen_legal/' . $vendor->dokumen_legal);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            // Store new file
            $file = $request->file('dokumen_legal');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/dokumen_legal', $fileName);
            $validated['dokumen_legal'] = $fileName;
        }

        $vendor->update($validated);
        
        // Redirect berdasarkan role
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.vendors.index')->with('success', 'Vendor berhasil diperbarui!');
        } else {
            return redirect()->route('user.vendor.index')->with('success', 'Data vendor berhasil diperbarui!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vendor $vendor)
    {
        // Delete dokumen_legal file if exists
        if ($vendor->dokumen_legal) {
            $path = storage_path('app/public/dokumen_legal/' . $vendor->dokumen_legal);
            if (file_exists($path)) {
                unlink($path);
            }
        }
        
        $vendor->delete();
        return redirect()->route('admin.vendors.index')->with('success', 'Vendor berhasil dihapus!');
    }
}