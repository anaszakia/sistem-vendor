@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
                Data Vendor Saya
            </h1>
            <p class="text-slate-600">Kelola informasi vendor Anda dengan mudah</p>
        </div>

        @if($vendor)
            <!-- Display Vendor Data -->
            <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-8 mb-8 hover:shadow-2xl transition-all duration-300">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800">Informasi Vendor</h2>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="group">
                            <label class="text-sm font-medium text-slate-500 uppercase tracking-wide">Nama Perusahaan</label>
                            <p class="text-lg font-semibold text-slate-800 mt-1 group-hover:text-blue-600 transition-colors">
                                {{ $vendor->nama_perusahaan }}
                            </p>
                        </div>
                        <div class="group">
                            <label class="text-sm font-medium text-slate-500 uppercase tracking-wide">Bidang Usaha</label>
                            <p class="text-lg text-slate-700 mt-1 group-hover:text-blue-600 transition-colors">
                                {{ $vendor->bidang }}
                            </p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="group">
                            <label class="text-sm font-medium text-slate-500 uppercase tracking-wide">Kontak</label>
                            <p class="text-lg text-slate-700 mt-1 group-hover:text-blue-600 transition-colors">
                                {{ $vendor->kontak }}
                            </p>
                        </div>
                        <div class="group">
                            <label class="text-sm font-medium text-slate-500 uppercase tracking-wide">Alamat</label>
                            <p class="text-lg text-slate-700 mt-1 group-hover:text-blue-600 transition-colors">
                                {{ $vendor->alamat }}
                            </p>
                        </div>
                    </div>
                </div>
                
                @if($vendor->dokumen_legal)
                <div class="mt-6 pt-6 border-t border-slate-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-500 uppercase tracking-wide">Dokumen Legal</label>
                            <a href="{{ asset('storage/dokumen_legal/' . $vendor->dokumen_legal) }}" 
                               target="_blank" 
                               class="block text-blue-600 hover:text-blue-800 font-medium hover:underline transition-colors">
                                Lihat Dokumen PDF
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Edit Vendor Form -->
            <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-8 hover:shadow-2xl transition-all duration-300">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-blue-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800">Edit Data Vendor</h2>
                </div>
                
                <form action="{{ route('user.vendor.update', $vendor->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="editVendorForm">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="nama_perusahaan" class="block text-sm font-semibold text-slate-700">Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan" id="nama_perusahaan" 
                                   value="{{ old('nama_perusahaan', $vendor->nama_perusahaan) }}" 
                                   class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all duration-200" 
                                   placeholder="Masukkan nama perusahaan" required>
                        </div>

                        <div class="space-y-2">
                            <label for="bidang" class="block text-sm font-semibold text-slate-700">Bidang Usaha</label>
                            <input type="text" name="bidang" id="bidang" 
                                   value="{{ old('bidang', $vendor->bidang) }}" 
                                   class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all duration-200" 
                                   placeholder="Masukkan bidang usaha" required>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="kontak" class="block text-sm font-semibold text-slate-700">Kontak</label>
                        <input type="text" name="kontak" id="kontak" 
                               value="{{ old('kontak', $vendor->kontak) }}" 
                               class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all duration-200" 
                               placeholder="Email atau nomor telepon" required>
                    </div>

                    <div class="space-y-2">
                        <label for="alamat" class="block text-sm font-semibold text-slate-700">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="4" 
                                  class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all duration-200 resize-none" 
                                  placeholder="Alamat lengkap perusahaan" required>{{ old('alamat', $vendor->alamat) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="dokumen_legal" class="block text-sm font-semibold text-slate-700">Dokumen Legal (PDF)</label>
                        <div class="relative">
                            <input type="file" name="dokumen_legal" id="dokumen_legal" accept=".pdf" 
                                   class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all duration-200">
                        </div>
                        <p class="text-sm text-slate-500">Biarkan kosong jika tidak ingin mengubah dokumen</p>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full lg:w-auto bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold px-8 py-4 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Update Data Vendor
                        </button>
                    </div>
                </form>
            </div>
        @else
            <!-- Create Vendor Form -->
            <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-8 hover:shadow-2xl transition-all duration-300">
                <!-- Info Banner -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200/50 rounded-xl p-4 mb-8">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-blue-800 font-medium">
                            Anda dapat menginputkan data vendor sekali saja. Setelah tersimpan, Anda hanya dapat mengedit data tersebut.
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800">Tambah Data Vendor Baru</h2>
                </div>
                
                <form action="{{ route('user.vendor.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="createVendorForm">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="nama_perusahaan" class="block text-sm font-semibold text-slate-700">Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan" id="nama_perusahaan" 
                                   value="{{ old('nama_perusahaan') }}" 
                                   class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10 transition-all duration-200" 
                                   placeholder="Masukkan nama perusahaan" required>
                        </div>

                        <div class="space-y-2">
                            <label for="bidang" class="block text-sm font-semibold text-slate-700">Bidang Usaha</label>
                            <input type="text" name="bidang" id="bidang" 
                                   value="{{ old('bidang') }}" 
                                   class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10 transition-all duration-200" 
                                   placeholder="Masukkan bidang usaha" required>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="kontak" class="block text-sm font-semibold text-slate-700">Kontak</label>
                        <input type="text" name="kontak" id="kontak" 
                               value="{{ old('kontak') }}" 
                               class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10 transition-all duration-200" 
                               placeholder="Email atau nomor telepon" required>
                    </div>

                    <div class="space-y-2">
                        <label for="alamat" class="block text-sm font-semibold text-slate-700">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="4" 
                                  class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10 transition-all duration-200 resize-none" 
                                  placeholder="Alamat lengkap perusahaan" required>{{ old('alamat') }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="dokumen_legal" class="block text-sm font-semibold text-slate-700">
                            Dokumen Legal (PDF) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="file" name="dokumen_legal" id="dokumen_legal" accept=".pdf" 
                                   class="w-full bg-white/50 border-2 border-slate-200 rounded-xl px-4 py-3 text-slate-800 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-50 file:text-green-700 hover:file:bg-green-100 focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10 transition-all duration-200" required>
                        </div>
                        <p class="text-sm text-slate-500">Upload dokumen legal dalam format PDF, maksimal 2MB</p>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full lg:w-auto bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold px-8 py-4 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            Simpan Data Vendor
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Handle success messages
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            toast: true,
            position: 'top-end'
        });
    @endif

    // Handle validation errors
    @if($errors->any())
        let errorMessages = '';
        @foreach($errors->all() as $error)
            errorMessages += '{{ $error }}\n';
        @endforeach
        
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan!',
            text: errorMessages,
            confirmButtonText: 'OK'
        });
    @endif

    // Form submission with loading state
    @if($vendor)
        document.getElementById('editVendorForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Memperbarui Data...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Submit form after showing loading
            setTimeout(() => {
                this.submit();
            }, 500);
        });
    @else
        document.getElementById('createVendorForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Menyimpan Data...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Submit form after showing loading
            setTimeout(() => {
                this.submit();
            }, 500);
        });
    @endif

    // File validation
    const fileInput = document.getElementById('dokumen_legal');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Check file size (2MB = 2 * 1024 * 1024 bytes)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar!',
                        text: 'Ukuran file maksimal adalah 2MB',
                        confirmButtonText: 'OK'
                    });
                    this.value = '';
                    return;
                }
                
                // Check file type
                if (file.type !== 'application/pdf') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Format File Tidak Valid!',
                        text: 'Hanya file PDF yang diizinkan',
                        confirmButtonText: 'OK'
                    });
                    this.value = '';
                    return;
                }
            }
        });
    }
</script>
@endpush
@endsection