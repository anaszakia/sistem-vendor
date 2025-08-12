@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-8">
    <div class="container mx-auto px-4 max-w-6xl">
        
        {{-- Header --}}
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
                Daftar Proyek Aktif
            </h1>
            <p class="text-slate-600">Temukan dan apply proyek pengadaan yang sesuai dengan bidang Anda</p>
        </div>

        @if($projects->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach($projects as $project)
                    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                        
                        {{-- Project Header --}}
                        <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-6 text-white">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold mb-2">{{ $project->nama_project }}</h3>
                                    <p class="text-blue-100 text-sm">{{ $project->jenis_barang }}</p>
                                </div>
                                <div class="flex flex-col items-end">
                                    <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium mb-2">
                                        Aktif
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Project Body --}}
                        <div class="p-6">
                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Deskripsi</h4>
                                    <p class="text-gray-600 text-sm leading-relaxed">{{ Str::limit($project->deskripsi, 150) }}</p>
                                </div>
                                
                                <div class="flex items-center justify-between text-sm">
                                    <div class="flex items-center text-red-600">
                                        <i class="fas fa-calendar-alt mr-2"></i>
                                        <span>Batas: {{ $project->batas_pengajuan->format('d M Y') }}</span>
                                    </div>
                                    <div class="text-gray-500">
                                        {{ $project->batas_pengajuan->diffForHumans() }}
                                    </div>
                                </div>
                            </div>

                            {{-- Apply Status & Button --}}
                            <div class="mt-6 pt-4 border-t border-gray-100">
                                @php $userApply = $project->applies->where('user_id', auth()->id())->first(); @endphp
                                
                                @if($userApply)
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                            <span class="text-green-700 font-medium text-sm">Sudah Apply</span>
                                        </div>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                            {{ $userApply->status == 'accepted' ? 'bg-green-100 text-green-800' : 
                                               ($userApply->status == 'rejected' ? 'bg-red-100 text-red-800' : 
                                               ($userApply->status == 'review' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                            {{ ucfirst($userApply->status) }}
                                        </span>
                                    </div>
                                @else
                                    @if($project->batas_pengajuan > now())
                                        <a href="{{ route('user.projects.apply', $project->id) }}" 
                                           class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center group">
                                            <i class="fas fa-paper-plane mr-2 group-hover:translate-x-1 transition-transform"></i>
                                            Apply Sekarang
                                        </a>
                                    @else
                                        <div class="w-full bg-gray-300 text-gray-500 py-3 px-4 rounded-lg font-medium flex items-center justify-center cursor-not-allowed">
                                            <i class="fas fa-clock mr-2"></i>
                                            Batas Waktu Habis
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($projects->hasPages())
                <div class="mt-8">
                    {{ $projects->links() }}
                </div>
            @endif

        @else
            {{-- Empty State --}}
            <div class="text-center py-16">
                <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 p-12 max-w-md mx-auto">
                    <i class="fas fa-project-diagram text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Proyek Aktif</h3>
                    <p class="text-gray-600">Saat ini belum ada proyek aktif yang tersedia untuk di-apply.</p>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection