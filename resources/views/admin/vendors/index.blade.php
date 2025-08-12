@extends('layouts.app')

@section('title', 'Manajemen Vendor')

@section('content')
{{-- ===================================================================== --}}
{{--  Semuanya dibungkus satu komponen Alpine dengan state openCreate       --}}
{{-- ===================================================================== --}}
<div x-data="{ 
    openCreate: false,
    editModals: {},
    detailModals: {},
    closeCreate() { 
        this.openCreate = false; 
    },
    openEdit(vendorId) { 
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
        this.editModals[vendorId] = true; 
    },
    closeEdit(vendorId) { 
        document.body.style.overflow = ''; // Restore scrolling
        this.editModals[vendorId] = false; 
    },
    openDetail(vendorId) { 
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
        this.detailModals[vendorId] = true; 
    },
    closeDetail(vendorId) { 
        document.body.style.overflow = ''; // Restore scrolling
        this.detailModals[vendorId] = false; 
    }
}" class="space-y-6">

    {{-- =============================== HEADER =========================== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    @if(auth()->user()->role === 'admin')
                    Manajemen Vendor
                    @else
                    Daftar Vendor
                    @endif
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    @if(auth()->user()->role === 'admin')
                    Kelola data vendor dan perusahaan
                    @else
                    Informasi vendor dan perusahaan
                    @endif
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                {{-- Form pencarian --}}
                <form method="GET" action="{{ route('admin.vendors.index') }}" class="flex gap-2">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') ?? '' }}"
                               placeholder="Cari perusahaan, bidang, kontak..."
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
                <button @click="openCreate = true"
                        class="bg-blue-600 text-white px-4 py-2.5 rounded-lg hover:bg-blue-700 transition-colors font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Vendor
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
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Perusahaan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Bidang</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kontak</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alamat</th>
                    @if(auth()->user()->role === 'admin')
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pemilik</th>
                    @endif
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @forelse($vendors as $vendor)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $vendor->nama_perusahaan }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ $vendor->bidang }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ $vendor->kontak }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ Str::limit($vendor->alamat, 30) }}</div>
                        </td>
                        @if(auth()->user()->role === 'admin')
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($vendor->user)
                            <div class="text-sm text-gray-600">
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                    {{ $vendor->user->name }}
                                </span>
                            </div>
                            @else
                            <div class="text-sm text-gray-400">-</div>
                            @endif
                        </td>
                        @endif
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            {{-- Tombol Detail --}}
                            <button
                                @click="openDetail({{ $vendor->id }})"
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
                                @click="openEdit({{ $vendor->id }})"
                                title="Edit"
                                class="inline-flex items-center p-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.vendors.destroy', $vendor) }}" method="POST"
                                  class="inline delete-form">
                                @csrf @method('DELETE')
                                <button type="button"
                                        title="Hapus"
                                        onclick="confirmDelete(this.closest('form'), '{{ $vendor->nama_perusahaan }}')"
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

                  {{-- MODAL DETAIL (per vendor) --}}
                    <div
                        x-show="detailModals[{{ $vendor->id }}]"
                        x-cloak
                        x-transition:enter="backdrop-transition"
                        x-transition:enter-start="backdrop-enter-start"
                        x-transition:enter-end="backdrop-enter-end"
                        x-transition:leave="backdrop-transition"
                        x-transition:leave-start="backdrop-leave-start"
                        x-transition:leave-end="backdrop-leave-end"
                        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
                        <div @click.away="closeDetail({{ $vendor->id }})"
                             x-transition:enter="modal-transition"
                             x-transition:enter-start="modal-enter-start"
                             x-transition:enter-end="modal-enter-end"
                             x-transition:leave="modal-transition"
                             x-transition:leave-start="modal-leave-start"
                             x-transition:leave-end="modal-leave-end"
                             class="bg-white rounded-xl shadow-xl w-full max-w-lg">
                            
                            {{-- Header --}}
                            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900">Detail Vendor</h2>
                                    <p class="text-sm text-gray-500 mt-1">Informasi lengkap vendor</p>
                                </div>
                                <button @click="closeDetail({{ $vendor->id }})" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            {{-- Body --}}
                            <div class="px-6 py-6">
                                <div class="space-y-6">
                                    {{-- Avatar dan Nama Perusahaan --}}
                                    <div class="text-center">
                                        <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-blue-600 rounded-full mx-auto flex items-center justify-center text-white text-2xl font-bold">
                                            {{ strtoupper(substr($vendor->nama_perusahaan, 0, 1)) }}
                                        </div>
                                        <h3 class="mt-4 text-xl font-semibold text-gray-900">{{ $vendor->nama_perusahaan }}</h3>
                                        <p class="text-sm text-gray-500">{{ $vendor->bidang }}</p>
                                        
                                        @if(auth()->user()->role === 'admin' && $vendor->user)
                                        <div class="mt-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            {{ $vendor->user->name }}
                                        </div>
                                        @endif
                                    </div>

                                    {{-- Informasi Detail --}}
                                    <div class="grid grid-cols-1 gap-4">
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <dt class="text-sm font-medium text-gray-500">Bidang Usaha</dt>
                                                    <dd class="mt-1">
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 border-green-200">
                                                            {{ $vendor->bidang }}
                                                        </span>
                                                    </dd>
                                                </div>
                                                <div class="text-right">
                                                    <dt class="text-sm font-medium text-gray-500">Vendor ID</dt>
                                                    <dd class="mt-1 text-sm font-mono text-gray-900">#{{ str_pad($vendor->id, 4, '0', STR_PAD_LEFT) }}</dd>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <dt class="text-sm font-medium text-gray-500 mb-2">Informasi Kontak</dt>
                                            <dd class="text-sm text-gray-900">{{ $vendor->kontak }}</dd>
                                        </div>

                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <dt class="text-sm font-medium text-gray-500 mb-2">Alamat</dt>
                                            <dd class="text-sm text-gray-900">{{ $vendor->alamat }}</dd>
                                        </div>

                                        @if($vendor->dokumen_legal)
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <dt class="text-sm font-medium text-gray-500 mb-2">Dokumen Legal</dt>
                                            <dd class="text-sm text-gray-900">
                                                <a href="{{ asset('storage/dokumen_legal/'.$vendor->dokumen_legal) }}" 
                                                   class="text-blue-600 hover:text-blue-800 flex items-center" 
                                                   target="_blank">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                              d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                    </svg>
                                                    Lihat Dokumen PDF
                                                </a>
                                            </dd>
                                        </div>
                                        @endif

                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="bg-gray-50 rounded-lg p-4">
                                                <dt class="text-sm font-medium text-gray-500">Terdaftar</dt>
                                                <dd class="mt-1 text-sm text-gray-900">
                                                    {{ $vendor->created_at ? $vendor->created_at->format('d M Y') : '-' }}
                                                </dd>
                                                <dd class="text-xs text-gray-500">
                                                    {{ $vendor->created_at ? $vendor->created_at->format('H:i') : '' }}
                                                </dd>
                                            </div>
                                            <div class="bg-gray-50 rounded-lg p-4">
                                                <dt class="text-sm font-medium text-gray-500">Terakhir Update</dt>
                                                <dd class="mt-1 text-sm text-gray-900">
                                                    {{ $vendor->updated_at ? $vendor->updated_at->format('d M Y') : '-' }}
                                                </dd>
                                                <dd class="text-xs text-gray-500">
                                                    {{ $vendor->updated_at ? $vendor->updated_at->format('H:i') : '' }}
                                                </dd>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Footer --}}
                            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                                <button type="button" @click="closeDetail({{ $vendor->id }})"
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- ============= MODAL EDIT (per vendor) ============= --}}
                    @if(auth()->user()->role === 'admin')
                    <div
                        x-show="editModals[{{ $vendor->id }}]"
                        x-cloak
                        x-transition:enter="backdrop-transition"
                        x-transition:enter-start="modal-enter-start"
                        x-transition:enter-end="modal-enter-end"
                        x-transition:leave="modal-transition"
                        x-transition:leave-start="modal-leave-start"
                        x-transition:leave-end="modal-leave-end"
                        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
                        <div @click.away="closeEdit({{ $vendor->id }})"
                             x-transition:enter="modal-transition"
                             x-transition:enter-start="modal-enter-start"
                             x-transition:enter-end="modal-enter-end"
                             x-transition:leave="modal-transition"
                             x-transition:leave-start="modal-leave-start"
                             x-transition:leave-end="modal-leave-end"
                             class="bg-white rounded-xl shadow-xl w-full max-w-lg">
                            
                            {{-- Header --}}
                            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900">Edit Vendor</h2>
                                    <p class="text-sm text-gray-500 mt-1">Ubah informasi vendor</p>
                                </div>
                                <button @click="closeEdit({{ $vendor->id }})" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            {{-- Body --}}
                            <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                                <form method="POST"
                                      action="{{ route('admin.vendors.update', $vendor) }}"
                                      class="space-y-4" enctype="multipart/form-data">
                                    @csrf @method('PUT')
                                    
                                    @if(auth()->user()->role === 'admin')
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih User</label>
                                        @php
                                            $users = \App\Models\User::where('role', 'user')->where('status', 'aktif')->get();
                                        @endphp
                                        
                                        @if($users->count() > 0)
                                        <select name="user_id" class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}" {{ $vendor->user_id == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} ({{ $user->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="text-xs text-gray-500 mt-1">Pilih user yang akan dihubungkan dengan vendor ini</p>
                                        @else
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                                            <p class="text-sm text-yellow-700">Tidak ada user aktif yang tersedia. Silakan aktifkan minimal satu user terlebih dahulu.</p>
                                        </div>
                                        <input type="hidden" name="user_id" value="{{ $vendor->user_id ?? auth()->id() }}">
                                        @endif
                                    </div>
                                    @endif

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan</label>
                                            <input type="text" name="nama_perusahaan" value="{{ $vendor->nama_perusahaan }}"
                                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                                   required>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Bidang</label>
                                            <input type="text" name="bidang" value="{{ $vendor->bidang }}"
                                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                                   required>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Kontak</label>
                                            <input type="text" name="kontak" value="{{ $vendor->kontak }}"
                                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                                   required>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Dokumen Legal <small class="text-gray-500">(Wajib)</small></label>
                                            <input type="file" name="dokumen_legal" accept="application/pdf"
                                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                                   {{ $vendor->dokumen_legal ? '' : 'required' }}>
                                            @if($vendor->dokumen_legal)
                                                <p class="text-xs text-gray-500 mt-1">File saat ini: {{ $vendor->dokumen_legal }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                                        <textarea name="alamat" rows="3"
                                                  class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                                  required>{{ $vendor->alamat }}</textarea>
                                    </div>

                                    <div class="flex justify-end space-x-3 pt-4">
                                        <button type="button" @click="closeEdit({{ $vendor->id }})"
                                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                                            Batal
                                        </button>
                                        <button type="submit"
                                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                            Simpan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m11 0a2 2 0 01-2 2H7a2 2 0 01-2-2m14 0V9a2 2 0 00-2-2M9 7h6m0 0V4a2 2 0 011 1v1M9 7H7a2 2 0 00-2 2v1"/>
                                </svg>
                                <p class="text-lg font-medium">Tidak ada data vendor</p>
                                <p class="text-sm">Belum ada vendor yang terdaftar dalam sistem</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ============================ PAGINATION ========================== --}}
    @if(isset($vendors) && method_exists($vendors, 'links'))
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        {{ $vendors->links() }}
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
        <div @click.away="openCreate=false"
             x-transition:enter="modal-transition"
             x-transition:enter-start="modal-enter-start"
             x-transition:enter-end="modal-enter-end"
             x-transition:leave="modal-transition"
             x-transition:leave-start="modal-leave-start"
             x-transition:leave-end="modal-leave-end"
             class="bg-white rounded-xl shadow-xl w-full max-w-lg">

            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Tambah Vendor</h2>
                <p class="text-sm text-gray-500 mt-1">Tambah vendor baru ke sistem</p>
            </div>

            {{-- Body --}}
            <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                <form method="POST" action="{{ route('admin.vendors.store') }}" id="vendorCreateForm" class="space-y-4" enctype="multipart/form-data">
                    @csrf

                    @if(auth()->user()->role === 'admin')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih User</label>
                        @php
                            $users = \App\Models\User::where('role', 'user')->where('status', 'aktif')->get();
                        @endphp
                        
                        @if($users->count() > 0)
                        <select name="user_id" class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Pilih user yang akan dihubungkan dengan vendor ini</p>
                        @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                            <p class="text-sm text-yellow-700">Tidak ada user aktif yang tersedia. Silakan aktifkan minimal satu user terlebih dahulu.</p>
                        </div>
                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                        @endif
                    </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}"
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Masukkan nama perusahaan" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bidang</label>
                            <input type="text" name="bidang" value="{{ old('bidang') }}"
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Masukkan bidang usaha" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kontak</label>
                            <input type="text" name="kontak" value="{{ old('kontak') }}"
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Masukkan nomor kontak" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Dokumen Legal <small class="text-gray-500">(Wajib)</small></label>
                            <input type="file" name="dokumen_legal" accept="application/pdf"
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                        <textarea name="alamat" rows="3" required
                                  class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                  placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button type="button" @click="closeCreate()"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                    Batal
                </button>
                <button type="submit" form="vendorCreateForm"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    Simpan
                </button>
            </div>
        </div>
    </div>
    @endif
    {{-- ===================== END MODAL CREATE ========================= --}}
</div>

{{-- JavaScript untuk konfirmasi delete --}}
<script>
function confirmDelete(form, itemName) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: `Vendor "${itemName}" akan dihapus permanent!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}

// CSS untuk transisi modal
document.addEventListener('DOMContentLoaded', function() {
    const style = document.createElement('style');
    style.textContent = `
        .backdrop-transition { transition: opacity 300ms ease; }
        .backdrop-enter-start { opacity: 0; }
        .backdrop-enter-end { opacity: 1; }
        .backdrop-leave-start { opacity: 1; }
        .backdrop-leave-end { opacity: 0; }
        
        .modal-transition { transition: all 300ms ease; }
        .modal-enter-start { opacity: 0; transform: scale(0.95) translateY(-20px); }
        .modal-enter-end { opacity: 1; transform: scale(1) translateY(0); }
        .modal-leave-start { opacity: 1; transform: scale(1) translateY(0); }
        .modal-leave-end { opacity: 0; transform: scale(0.95) translateY(-20px); }
    `;
    document.head.appendChild(style);
});
</script>
@endsection
