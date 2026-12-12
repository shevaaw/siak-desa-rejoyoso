@extends('admin.layouts.app')

@section('page-title', 'Detail Surat Terbit')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    
    <div class="mb-4 flex justify-between items-center">
        <a href="{{ route('surat.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Riwayat Surat
        </a>

        @if($surat->file_pdf_path)
            <a href="{{ asset('storage/' . $surat->file_pdf_path) }}" target="_blank" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 transition">
                Buka PDF Penuh
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-indigo-500">
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">Informasi Surat</h3>
                
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="block text-gray-500">Nomor Registrasi</span>
                        <span class="font-semibold text-gray-900">{{ $surat->nomor_registrasi }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500">Jenis Surat</span>
                        <span class="font-semibold text-gray-900">{{ $surat->snapshot_nama_jenis_surat }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500">Tanggal Terbit</span>
                        <span class="font-semibold text-gray-900">{{ $surat->tanggal_terbit->format('d-m-Y') }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500">Status</span>
                        @if($surat->status_surat === 'terbit')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                                Terbit
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 mt-1">
                                Dibatalkan
                            </span>
                        @endif
                    </div>
                    <div>
                        <span class="block text-gray-500">Penandatangan</span>
                        <span class="font-semibold text-gray-900">{{ $surat->snapshot_nama_penandatangan }} ({{ $surat->snapshot_jabatan_penandatangan }})</span>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">Data Pemohon (Saat Terbit)</h3>
                
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="block text-gray-500">NIK</span>
                        <span class="font-semibold text-gray-900">{{ $surat->snapshot_data_penduduk['nik'] ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500">Nama Lengkap</span>
                        <span class="font-semibold text-gray-900">{{ $surat->snapshot_data_penduduk['nama_lengkap'] ?? ($surat->snapshot_data_penduduk['nama'] ?? '-') }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500">Tempat, Tanggal Lahir</span>
                        <span class="font-semibold text-gray-900">
                            {{ $surat->snapshot_data_penduduk['tempat_lahir'] ?? '-' }}, 
                            {{ isset($surat->snapshot_data_penduduk['tanggal_lahir']) ? \Carbon\Carbon::parse($surat->snapshot_data_penduduk['tanggal_lahir'])->format('d-m-Y') : '-' }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-gray-500">Alamat</span>
                        <span class="font-semibold text-gray-900">{{ $surat->snapshot_data_penduduk['alamat'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="lg:col-span-2">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg h-full border border-gray-200" style="min-height: 75vh;">
                <div class="bg-gray-50 border-b border-gray-200 px-4 py-3 flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Pratinjau Dokumen</span>
                </div>
                
                <div class="w-full h-full pb-10">
                    @if($surat->file_pdf_path && $surat->file_pdf_path !== 'pending')
                        <iframe 
                            src="{{ asset('storage/' . $surat->file_pdf_path) }}#toolbar=0" 
                            class="w-full h-full"
                            style="min-height: 70vh;"
                            title="Pratinjau PDF">
                        </iframe>
                    @else
                        <div class="flex items-center justify-center h-full text-gray-500 pt-20">
                            File PDF belum tersedia atau gagal dimuat.
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection