{{-- filepath: resources/views/user/projects/apply.blade.php --}}
@extends('layouts.app')

@section('title', 'Apply Project - ' . $project->nama_project)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        {{-- Header --}}
        <div class="mb-8">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('user.projects.index') }}" class="text-gray-600 hover:text-blue-600">
                            Proyek
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-900">Apply Project</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                Apply Project
            </h1>
            <p class="text-gray-600 mt-2">Lengkapi form di bawah untuk mendaftar pada proyek ini</p>
        </div>

        {{-- Project Info Card --}}
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ $project->nama_project }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Jenis Barang</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $project->jenis_barang }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Batas Pengajuan</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $project->batas_pengajuan->format('d M Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1 bg-green-100 text-green-800">
                        {{ ucfirst($project->status) }}
                    </span>
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <p class="mt-1 text-sm text-gray-900">{{ $project->deskripsi }}</p>
            </div>
        </div>

        {{-- Apply Form --}}
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-8">
            <form method="POST" action="{{ route('user.projects.apply.store', $project->id) }}" 
                  id="applyForm" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Document Upload Section --}}
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-file-upload text-blue-600 mr-2"></i>
                        Upload Dokumen Persyaratan
                    </h3>

                    {{-- Proposal PDF --}}
                    <div class="mb-6">
                        <label for="proposal_pdf" class="block text-sm font-medium text-gray-700 mb-2">
                            Proposal PDF <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-file-pdf text-4xl text-gray-400"></i>
                                <div class="flex text-sm text-gray-600">
                                    <label for="proposal_pdf" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Upload proposal</span>
                                        <input id="proposal_pdf" name="proposal_pdf" type="file" class="sr-only" 
                                               accept=".pdf" required onchange="updateFileName(this, 'proposal-file-name')">
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF maksimal 5MB</p>
                                <p id="proposal-file-name" class="text-sm font-medium text-green-600 hidden"></p>
                            </div>
                        </div>
                        @error('proposal_pdf')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Portfolio PDF --}}
                    <div class="mb-6">
                        <label for="portfolio_pdf" class="block text-sm font-medium text-gray-700 mb-2">
                            Portfolio PDF
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-briefcase text-4xl text-gray-400"></i>
                                <div class="flex text-sm text-gray-600">
                                    <label for="portfolio_pdf" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Upload portfolio</span>
                                        <input id="portfolio_pdf" name="portfolio_pdf" type="file" class="sr-only" 
                                               accept=".pdf" onchange="updateFileName(this, 'portfolio-file-name')">
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF maksimal 5MB (Opsional)</p>
                                <p id="portfolio-file-name" class="text-sm font-medium text-green-600 hidden"></p>
                            </div>
                        </div>
                        @error('portfolio_pdf')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Data Pendukung PDF --}}
                    <div class="mb-6">
                        <label for="data_pendukung_pdf" class="block text-sm font-medium text-gray-700 mb-2">
                            Data Pendukung PDF
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-folder-open text-4xl text-gray-400"></i>
                                <div class="flex text-sm text-gray-600">
                                    <label for="data_pendukung_pdf" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Upload data pendukung</span>
                                        <input id="data_pendukung_pdf" name="data_pendukung_pdf" type="file" class="sr-only" 
                                               accept=".pdf" onchange="updateFileName(this, 'data-file-name')">
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF maksimal 5MB (Opsional)</p>
                                <p id="data-file-name" class="text-sm font-medium text-green-600 hidden"></p>
                            </div>
                        </div>
                        @error('data_pendukung_pdf')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Criteria Values Section --}}
                @if(!empty($criterias) && count($criterias) > 0)
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-list-check text-blue-600 mr-2"></i>
                        Nilai Kriteria Penilaian
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($criterias as $criteria)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <label for="criteria_{{ $criteria->id }}" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $criteria->nama_kriteria }}
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center space-x-2">
                                <input type="number" 
                                       id="criteria_{{ $criteria->id }}" 
                                       name="criterias[{{ $criteria->id }}]"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       step="0.01" 
                                       min="0" 
                                       required
                                       placeholder="Masukkan nilai">
                                <div class="text-xs text-gray-500">
                                    <span class="block">Bobot: {{ $criteria->bobot }}</span>
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        {{ $criteria->tipe == 'benefit' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($criteria->tipe) }}
                                    </span>
                                </div>
                            </div>
                            @error('criterias.' . $criteria->id)
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Additional Notes --}}
                <div>
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan Tambahan
                    </label>
                    <textarea id="catatan" 
                              name="catatan" 
                              rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Tambahkan catatan atau informasi tambahan (opsional)"></textarea>
                    @error('catatan')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('user.projects.index') }}" 
                       class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all font-medium"
                            id="submitBtn">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateFileName(input, displayId) {
    const display = document.getElementById(displayId);
    if (input.files && input.files[0]) {
        display.textContent = input.files[0].name;
        display.classList.remove('hidden');
    } else {
        display.classList.add('hidden');
    }
}

document.getElementById('applyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    
    Swal.fire({
        title: 'Konfirmasi Apply',
        text: 'Apakah Anda yakin ingin submit application ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3B82F6',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Submit!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
            submitBtn.disabled = true;
            
            // Submit form
            this.submit();
        }
    });
});

// Drag and drop functionality
['proposal_pdf', 'portfolio_pdf', 'data_pendukung_pdf'].forEach(inputId => {
    const input = document.getElementById(inputId);
    const dropZone = input.closest('.border-dashed');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight(e) {
        dropZone.classList.add('border-blue-400', 'bg-blue-50');
    }
    
    function unhighlight(e) {
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
    }
    
    dropZone.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            input.files = files;
            updateFileName(input, inputId.replace('_', '-') + '-file-name');
        }
    }
});
</script>
@endsection