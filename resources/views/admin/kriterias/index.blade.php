@extends('layouts.app')

@section('title', 'Manajemen Kriteria')

@section('content')
{{-- ===================================================================== --}}
{{--  Semuanya dibungkus satu komponen Alpine dengan state yang konsisten    --}}
{{-- ===================================================================== --}}
<div x-data="{ 
    openCreate: false,
    editModals: {},
    detailModals: {},
    closeCreate() { 
        document.body.style.overflow = '';
        this.openCreate = false; 
    },
    openEdit(kriteriaId) { 
        document.body.style.overflow = 'hidden';
        this.editModals[kriteriaId] = true; 
    },
    closeEdit(kriteriaId) { 
        document.body.style.overflow = '';
        this.editModals[kriteriaId] = false; 
    },
    openDetail(kriteriaId) { 
        document.body.style.overflow = 'hidden';
        this.detailModals[kriteriaId] = true; 
    },
    closeDetail(kriteriaId) { 
        document.body.style.overflow = '';
        this.detailModals[kriteriaId] = false; 
    }
}" class="space-y-6">

    {{-- =============================== HEADER =========================== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    @if(auth()->user()->role === 'admin')
                    Manajemen Kriteria
                    @else
                    Daftar Kriteria
                    @endif
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    @if(auth()->user()->role === 'admin')
                    Kelola data kriteria yang tersedia
                    @else
                    Informasi kriteria yang tersedia
                    @endif
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                {{-- Form pencarian --}}
                <form method="GET" action="{{ route('admin.kriterias.index') }}" class="flex gap-2">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') ?? '' }}"
                               placeholder="Cari nama kriteria..."
                               class="border-gray-300 rounded-lg px-4 py-2.5 text-sm w-64 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <button type="submit"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2.5 rounded-lg transition-colors font-medium">
                        Cari
                    </button>
                </form>

                {{-- Tombol Tambah (hanya untuk admin) --}}
                @if(auth()->user()->role === 'admin')
                <button @click="openCreate = true; document.body.style.overflow = 'hidden';"
                        class="bg-blue-600 text-white px-4 py-2.5 rounded-lg hover:bg-blue-700 transition-colors font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Kriteria
                </button>
                @endif
            </div>
        </div>
    </div>

    {{-- =============================== TABEL =========================== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Kriteria</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Bobot</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @forelse($kriterias as $k)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $k->nama_kriteria }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ $k->bobot }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $k->tipe === 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($k->tipe) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            {{-- Tombol Detail --}}
                            <button
                                @click="openDetail({{ $k->id }})"
                                title="Detail"
                                class="inline-flex items-center p-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>

                            {{-- Tombol Edit (hanya admin) --}}
                            @if(auth()->user()->role === 'admin')
                            <button
                                @click="openEdit({{ $k->id }})"
                                title="Edit"
                                class="inline-flex items-center p-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.kriterias.destroy', $k) }}" method="POST"
                                  class="inline delete-form">
                                @csrf @method('DELETE')
                                <button type="button"
                                        title="Hapus"
                                        onclick="confirmDelete(this.closest('form'), '{{ $k->nama_kriteria }}')"
                                        class="inline-flex items-center p-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-lg font-medium">Tidak ada data Kriteria</p>
                                <p class="text-sm">Belum ada kriteria yang tersedia dalam sistem</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ============================ PAGINATION ========================== --}}
    @if(isset($kriterias) && method_exists($kriterias, 'links'))
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        {{ $kriterias->links() }}
    </div>
    @endif

    {{-- ========================= MODAL CREATE =========================== --}}
    @if(auth()->user()->role === 'admin')
    <div
        x-show="openCreate"
        x-cloak
        x-transition:enter="backdrop-transition"
        x-transition:enter-start="backdrop-enter-start"
        x-transition:enter-end="backdrop-enter-end"
        x-transition:leave="backdrop-transition"
        x-transition:leave-start="backdrop-leave-start"
        x-transition:leave-end="backdrop-leave-end"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="closeCreate()"
             x-transition:enter="modal-transition"
             x-transition:enter-start="modal-enter-start"
             x-transition:enter-end="modal-enter-end"
             x-transition:leave="modal-transition"
             x-transition:leave-start="modal-leave-start"
             x-transition:leave-end="modal-leave-end"
             class="bg-white rounded-xl shadow-xl w-full max-w-2xl">

            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Tambah Kriteria</h2>
                    <p class="text-sm text-gray-500 mt-1">Buat kriteria baru</p>
                </div>
                <button @click="closeCreate()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                <form method="POST" action="{{ route('admin.kriterias.store') }}" id="kriteriaCreateForm" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kriteria *</label>
                            <input type="text" name="nama_kriteria" value="{{ old('nama_kriteria') }}"
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Masukkan nama kriteria" required>
                            @error('nama_kriteria')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bobot *</label>
                            <input type="number" step="0.01" min="0" max="1" name="bobot" value="{{ old('bobot') }}"
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Contoh: 0.25" required>
                            @error('bobot')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe *</label>
                        <select name="tipe"
                                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                required>
                            <option value="" disabled selected>Pilih Tipe</option>
                            <option value="benefit" {{ old('tipe') == 'benefit' ? 'selected' : '' }}>Benefit (Semakin tinggi semakin baik)</option>
                            <option value="cost" {{ old('tipe') == 'cost' ? 'selected' : '' }}>Cost (Semakin rendah semakin baik)</option>
                        </select>
                        @error('tipe')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button type="button" @click="closeCreate()"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                    Batal
                </button>
                <button type="submit" form="kriteriaCreateForm"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    Simpan
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- ========================= MODAL DETAIL =========================== --}}
    @foreach($kriterias as $k)
    <div
        x-show="detailModals[{{ $k->id }}]"
        x-cloak
        x-transition:enter="backdrop-transition"
        x-transition:enter-start="backdrop-enter-start"
        x-transition:enter-end="backdrop-enter-end"
        x-transition:leave="backdrop-transition"
        x-transition:leave-start="backdrop-leave-start"
        x-transition:leave-end="backdrop-leave-end"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="closeDetail({{ $k->id }})"
             x-transition:enter="modal-transition"
             x-transition:enter-start="modal-enter-start"
             x-transition:enter-end="modal-enter-end"
             x-transition:leave="modal-transition"
             x-transition:leave-start="modal-leave-start"
             x-transition:leave-end="modal-leave-end"
             class="bg-white rounded-xl shadow-xl w-full max-w-2xl">
            
            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Detail Kriteria</h2>
                    <p class="text-sm text-gray-500 mt-1">Informasi lengkap kriteria</p>
                </div>
                <button @click="closeDetail({{ $k->id }})" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-6">
                <div class="space-y-6">
                    {{-- Kriteria Header --}}
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-blue-600 rounded-full mx-auto flex items-center justify-center text-white text-xl font-bold">
                            {{ strtoupper(substr($k->nama_kriteria, 0, 2)) }}
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-gray-900">{{ $k->nama_kriteria }}</h3>
                        <p class="text-sm text-gray-500">Bobot: {{ $k->bobot }}</p>
                    </div>

                    {{-- Informasi Detail --}}
                    <div class="grid grid-cols-1 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <dt class="text-sm font-medium text-gray-500 mb-2">Tipe</dt>
                            <dd class="text-sm text-gray-900 leading-relaxed">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $k->tipe === 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($k->tipe) }}
                                </span>
                                <span class="ml-2 text-gray-600">
                                    {{ $k->tipe === 'benefit' ? '(Semakin tinggi semakin baik)' : '(Semakin rendah semakin baik)' }}
                                </span>
                            </dd>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <dt class="text-sm font-medium text-gray-500">Kriteria ID</dt>
                                <dd class="mt-1 text-sm font-mono text-gray-900">#{{ str_pad($k->id, 4, '0', STR_PAD_LEFT) }}</dd>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <dt class="text-sm font-medium text-gray-500">Bobot</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $k->bobot }}</dd>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <dt class="text-sm font-medium text-gray-500">Dibuat</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $k->created_at ? $k->created_at->format('d M Y') : '-' }}
                                </dd>
                                <dd class="text-xs text-gray-500">
                                    {{ $k->created_at ? $k->created_at->format('H:i') : '' }}
                                </dd>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <dt class="text-sm font-medium text-gray-500">Terakhir Update</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $k->updated_at ? $k->updated_at->format('d M Y') : '-' }}
                                </dd>
                                <dd class="text-xs text-gray-500">
                                    {{ $k->updated_at ? $k->updated_at->format('H:i') : '' }}
                                </dd>
                            </div>
                        </div>

                        {{-- Status Kriteria --}}
                        <div class="bg-gray-50 rounded-lg p-4">
                            <dt class="text-sm font-medium text-gray-500 mb-2">Status Kriteria</dt>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                    <span class="text-sm text-gray-700">Kriteria Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                <button type="button" @click="closeDetail({{ $k->id }})"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ============= MODAL EDIT ============= --}}
    @if(auth()->user()->role === 'admin')
    <div
        x-show="editModals[{{ $k->id }}]"
        x-cloak
        x-transition:enter="backdrop-transition"
        x-transition:enter-start="backdrop-enter-start"
        x-transition:enter-end="backdrop-enter-end"
        x-transition:leave="backdrop-transition"
        x-transition:leave-start="backdrop-leave-start"
        x-transition:leave-end="backdrop-leave-end"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="closeEdit({{ $k->id }})"
             x-transition:enter="modal-transition"
             x-transition:enter-start="modal-enter-start"
             x-transition:enter-end="modal-enter-end"
             x-transition:leave="modal-transition"
             x-transition:leave-start="modal-leave-start"
             x-transition:leave-end="modal-leave-end"
             class="bg-white rounded-xl shadow-xl w-full max-w-2xl">
            
            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Edit Kriteria</h2>
                    <p class="text-sm text-gray-500 mt-1">Ubah informasi kriteria</p>
                </div>
                <button @click="closeEdit({{ $k->id }})" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                <form method="POST" action="{{ route('admin.kriterias.update', $k) }}" id="kriteriaEditForm{{ $k->id }}" class="space-y-4">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kriteria *</label>
                            <input type="text" name="nama_kriteria" value="{{ $k->nama_kriteria }}"
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bobot *</label>
                            <input type="number" step="0.01" min="0" max="1" name="bobot" value="{{ $k->bobot }}"
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe *</label>
                        <select name="tipe"
                                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                required>
                            <option value="" disabled>Pilih Tipe</option>
                            <option value="benefit" {{ $k->tipe === 'benefit' ? 'selected' : '' }}>Benefit (Semakin tinggi semakin baik)</option>
                            <option value="cost" {{ $k->tipe === 'cost' ? 'selected' : '' }}>Cost (Semakin rendah semakin baik)</option>
                        </select>
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button type="button" @click="closeEdit({{ $k->id }})"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                    Batal
                </button>
                <button type="submit" form="kriteriaEditForm{{ $k->id }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    Simpan
                </button>
            </div>
        </div>
    </div>
    @endif
    @endforeach
</div>

{{-- ===================== CSS TRANSITIONS ========================= --}}
<style>
[x-cloak] { display: none !important; }

.backdrop-transition { transition: opacity 300ms ease-in-out; }
.backdrop-enter-start { opacity: 0; }
.backdrop-enter-end { opacity: 1; }
.backdrop-leave-start { opacity: 1; }
.backdrop-leave-end { opacity: 0; }

.modal-transition { transition: all 300ms ease-in-out; }
.modal-enter-start { opacity: 0; transform: scale(0.95) translateY(-10px); }
.modal-enter-end { opacity: 1; transform: scale(1) translateY(0); }
.modal-leave-start { opacity: 1; transform: scale(1) translateY(0); }
.modal-leave-end { opacity: 0; transform: scale(0.95) translateY(-10px); }
</style>

{{-- ===================== JAVASCRIPT ========================= --}}
<script>
function confirmDelete(form, kriteriaName) {
    if (confirm(`Apakah Anda yakin ingin menghapus kriteria "${kriteriaName}"?\n\nData yang terhapus tidak dapat dikembalikan.`)) {
        form.submit();
    }
}

// Auto close modal on successful form submission
document.addEventListener('DOMContentLoaded', function() {
    // Close all modals when page loads (useful after redirect)
    document.body.style.overflow = '';
    
    // Handle form validation errors - keep modal open if there are errors
    @if ($errors->any())
        @if (old('_method') === 'PUT')
            // If editing, find which kriteria was being edited and reopen that modal
            const kriteriaId = {{ old('kriteria_id', 0) }};
            if (kriteriaId) {
                Alpine.store('editModals')[kriteriaId] = true;
                document.body.style.overflow = 'hidden';
            }
        @else
            // If creating, reopen create modal
            Alpine.store('openCreate', true);
            document.body.style.overflow = 'hidden';
        @endif
    @endif
});

// Prevent form double submission
document.addEventListener('submit', function(e) {
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Menyimpan...';
        
        setTimeout(function() {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Simpan';
            }
        }, 3000);
    }
});
</script>

@endsection