@extends('layouts.app')

@section('title', 'Manajemen Proyek')

@section('content')
<div x-data="{ 
    openCreate: false,
    editModals: {},
    detailModals: {},
    closeCreate() { 
        this.openCreate = false; 
    },
    openEdit(projectId) { 
        document.body.style.overflow = 'hidden';
        this.editModals[projectId] = true; 
    },
    closeEdit(projectId) {
        this.editModals[projectId] = false;
        document.body.style.overflow = 'auto';
    },
    openDetail(projectId) { 
        document.body.style.overflow = 'hidden';
        this.detailModals[projectId] = true; 
    },
    closeDetail(projectId) {
        this.detailModals[projectId] = false;
        document.body.style.overflow = 'auto';
    }
}" class="space-y-6">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Proyek</h1>
                <p class="text-gray-600 mt-1">Kelola proyek pengadaan barang dan jasa</p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3">
                <form method="GET" action="{{ route('admin.projects.index') }}" class="flex gap-2">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $keyword }}"
                        placeholder="Cari proyek..."
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                
                <button 
                    @click="openCreate = true"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium flex items-center gap-2"
                >
                    <i class="fas fa-plus text-sm"></i>
                    Tambah Proyek
                </button>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jenis Barang</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Batas Pengajuan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Apply</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($projects as $project)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $project->nama_project }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-600">{{ $project->jenis_barang }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-600">{{ $project->batas_pengajuan->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $project->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $project->applies_count }} vendor</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button @click="openDetail({{ $project->id }})" 
                                        class="text-blue-600 hover:text-blue-900 transition-colors">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button @click="openEdit({{ $project->id }})" 
                                        class="text-green-600 hover:text-green-900 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="{{ route('admin.projects.applies', $project->id) }}" 
                                   class="text-purple-600 hover:text-purple-900 transition-colors">
                                    <i class="fas fa-users"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.projects.destroy', $project->id) }}" 
                                      class="inline-block"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 transition-colors">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL DETAIL --}}
                        <div x-show="detailModals[{{ $project->id }}]" 
                             x-cloak
                             class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
                            <div @click.away="closeDetail({{ $project->id }})"
                                 class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                                
                                {{-- Header --}}
                                <div class="px-6 py-4 border-b border-gray-200">
                                    <h2 class="text-lg font-semibold text-gray-900">Detail Proyek</h2>
                                    <button @click="closeDetail({{ $project->id }})" 
                                            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                {{-- Body --}}
                                <div class="px-6 py-6">
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Nama Proyek</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $project->nama_project }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Jenis Barang</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $project->jenis_barang }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $project->deskripsi }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Batas Pengajuan</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $project->batas_pengajuan->format('d M Y') }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Status</label>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1
                                                {{ $project->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($project->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Footer --}}
                                <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                                    <button @click="closeDetail({{ $project->id }})" 
                                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- MODAL EDIT --}}
                        <div x-show="editModals[{{ $project->id }}]" 
                             x-cloak
                             class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
                            <div @click.away="closeEdit({{ $project->id }})"
                                 class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
                                
                                {{-- Header --}}
                                <div class="px-6 py-4 border-b border-gray-200">
                                    <h2 class="text-lg font-semibold text-gray-900">Edit Proyek</h2>
                                    <button @click="closeEdit({{ $project->id }})" 
                                            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                {{-- Body --}}
                                <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                                    <form method="POST" action="{{ route('admin.projects.update', $project->id) }}" class="space-y-4">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Proyek</label>
                                            <input type="text" name="nama_project" value="{{ $project->nama_project }}" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Barang</label>
                                            <input type="text" name="jenis_barang" value="{{ $project->jenis_barang }}" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                                            <textarea name="deskripsi" required rows="3"
                                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $project->deskripsi }}</textarea>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Batas Pengajuan</label>
                                            <input type="date" name="batas_pengajuan" value="{{ $project->batas_pengajuan->format('Y-m-d') }}" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                            <select name="status" required
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="aktif" {{ $project->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="tidak aktif" {{ $project->status == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                            </select>
                                        </div>

                                        <div class="flex justify-end space-x-3 pt-4">
                                            <button type="button" @click="closeEdit({{ $project->id }})"
                                                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                                Batal
                                            </button>
                                            <button type="submit"
                                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-4"></i>
                                <p>Belum ada proyek yang ditambahkan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if($projects->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $projects->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL CREATE --}}
    <div x-show="openCreate" 
         x-cloak
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="openCreate = false"
             class="bg-white rounded-xl shadow-xl w-full max-w-lg">

            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Tambah Proyek</h2>
                <p class="text-sm text-gray-500 mt-1">Tambah proyek pengadaan baru</p>
                <button @click="openCreate = false" 
                        class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                <form method="POST" action="{{ route('admin.projects.store') }}" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Proyek</label>
                        <input type="text" name="nama_project" value="{{ old('nama_project') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Barang</label>
                        <input type="text" name="jenis_barang" value="{{ old('jenis_barang') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" required rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Batas Pengajuan</label>
                        <input type="date" name="batas_pengajuan" value="{{ old('batas_pengajuan') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="aktif">Aktif</option>
                            <option value="tidak aktif">Tidak Aktif</option>
                        </select>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" @click="openCreate = false"
                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
[x-cloak] { display: none !important; }
</style>
@endsection