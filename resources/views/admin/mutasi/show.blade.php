@extends('admin.layouts.app')

@section('page-title', 'Detail Mutasi Penduduk')

@section('content')
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
    <div class="mb-4">
        <a href="{{ route('mutasi.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Riwayat Mutasi
        </a>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-indigo-500">
        <div class="p-6">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-3 mb-4">Informasi Penduduk</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6 mb-8">
                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase">Nama Lengkap</span>
                    <span class="block text-sm font-semibold text-gray-900 mt-1">{{ $mutasi->penduduk->nama_lengkap ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase">NIK</span>
                    <span class="block text-sm font-semibold text-gray-900 mt-1">{{ $mutasi->penduduk->nik ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase">Kartu Keluarga</span>
                    <span class="block text-sm font-semibold text-gray-900 mt-1">
                        {{ $mutasi->penduduk->kartuKeluarga->no_kk ?? '-' }} 
                        <span class="text-gray-500 font-normal">({{ $mutasi->penduduk->kartuKeluarga->kepala_keluarga_nama ?? '-' }})</span>
                    </span>
                </div>
                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase">Status Saat Ini di Master Data</span>
                    <span class="block text-sm font-semibold text-gray-900 mt-1">{{ $mutasi->penduduk->status_penduduk ?? '-' }}</span>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-800 border-b pb-3 mb-4">Detail Peristiwa Mutasi</h3>
            
            <div class="bg-gray-50 rounded-lg p-5 border">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6">
                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase">Jenis Mutasi</span>
                        <div class="mt-1">
                            @if($mutasi->jenis_mutasi === 'lahir')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded bg-green-100 text-green-800">Kelahiran Baru</span>
                            @elseif($mutasi->jenis_mutasi === 'pindah_masuk')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded bg-blue-100 text-blue-800">Pindah Masuk</span>
                            @elseif($mutasi->jenis_mutasi === 'meninggal')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded bg-red-100 text-red-800">Meninggal Dunia</span>
                            @elseif($mutasi->jenis_mutasi === 'pindah_keluar')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded bg-yellow-100 text-yellow-800">Pindah Keluar</span>
                            @else
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded bg-gray-200 text-gray-800">{{ $mutasi->jenis_mutasi }}</span>
                            @endif
                        </div>
                    </div>
                    
                    @if($mutasi->jenis_mutasi === 'meninggal')
                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase">Sebab Kematian</span>
                        <span class="block text-sm font-semibold text-gray-900 mt-1">{{ $sebabKematian->nama_sebab ?? '-' }}</span>
                    </div>
                    @endif

                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase">Tanggal Peristiwa</span>
                        <span class="block text-sm font-semibold text-gray-900 mt-1">{{ $mutasi->tanggal_peristiwa ? $mutasi->tanggal_peristiwa->format('d F Y') : '-' }}</span>
                    </div>

                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase">Tanggal Dicatat di Sistem</span>
                        <span class="block text-sm font-semibold text-gray-900 mt-1">{{ $mutasi->tanggal_dicatat ? $mutasi->tanggal_dicatat->format('d F Y') : '-' }}</span>
                    </div>

                    <div class="md:col-span-2 mt-2">
                        <span class="block text-xs font-medium text-gray-500 uppercase">Keterangan Tambahan</span>
                        <div class="mt-1 p-3 bg-white border rounded-md text-sm text-gray-700">
                            {{ $mutasi->keterangan ?? 'Tidak ada keterangan khusus yang ditambahkan saat pencatatan.' }}
                        </div>
                    </div>
                    
                    <div class="md:col-span-2 mt-4 pt-4 border-t flex justify-between items-center">
                        <div>
                            <span class="block text-[10px] font-medium text-gray-400 uppercase">Petugas Pencatat</span>
                            <span class="block text-sm font-semibold text-gray-600 mt-0.5">Sistem SIAK Rejoyoso (Otomatis/Sistem)</span>
                        </div>
                        
                        <a href="{{ route('mutasi.export.pdf', $mutasi->id_mutasi) }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm font-medium flex items-center gap-2 shadow-sm transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Bukti (PDF)
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection