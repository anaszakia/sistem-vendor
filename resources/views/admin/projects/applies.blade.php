@extends('layouts.app')

@section('title', 'Vendor Apply - ' . $project->nama_project)

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('admin.projects.index') }}" class="text-gray-600 hover:text-blue-600">
                                Proyek
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <span class="text-gray-900">{{ $project->nama_project }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-bold text-gray-900">Vendor Apply</h1>
                <p class="text-gray-600 mt-1">{{ $project->applies->count() }} vendor telah apply pada proyek ini</p>
            </div>
            
            <div class="flex gap-3">
                <form method="POST" action="{{ route('admin.projects.recalculate', $project->id) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium flex items-center gap-2">
                        <i class="fas fa-calculator text-sm"></i>
                        Hitung Ulang Ranking
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Project Info --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Proyek</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1
                    {{ $project->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <p class="mt-1 text-sm text-gray-900">{{ $project->deskripsi }}</p>
        </div>
    </div>

    {{-- Vendor Apply List with Ranking --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Ranking Vendor (Metode SAW)</h2>
        </div>
        
        @if($project->applies->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ranking</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vendor</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Perusahaan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Skor SAW</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Apply Date</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($project->applies as $apply)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @if($apply->ranking)
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full text-sm font-bold
                                                {{ $apply->ranking == 1 ? 'bg-yellow-100 text-yellow-800' : 
                                                   ($apply->ranking == 2 ? 'bg-gray-100 text-gray-800' : 
                                                   ($apply->ranking == 3 ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800')) }}">
                                                {{ $apply->ranking }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $apply->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $apply->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $apply->vendor->nama_perusahaan }}</div>
                                    <div class="text-sm text-gray-500">{{ $apply->vendor->bidang }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($apply->skor_saw)
                                        <div class="text-sm font-medium text-gray-900">{{ number_format($apply->skor_saw, 4) }}</div>
                                    @else
                                        <span class="text-gray-400">Belum dihitung</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $apply->status == 'accepted' ? 'bg-green-100 text-green-800' : 
                                           ($apply->status == 'rejected' ? 'bg-red-100 text-red-800' : 
                                           ($apply->status == 'review' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                        {{ ucfirst($apply->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $apply->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="{{ route('admin.applies.show', $apply->id) }}" 
                                       class="text-blue-600 hover:text-blue-900 transition-colors">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-users text-4xl mb-4"></i>
                <p>Belum ada vendor yang apply pada proyek ini</p>
            </div>
        @endif
    </div>

</div>
@endsection