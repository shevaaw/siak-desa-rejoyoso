@extends('admin.layouts.app')

@section('page-title', 'Pilih Jenis Surat')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    
    <div class="mb-4">
        <a href="{{ route('surat.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Riwayat Surat
        </a>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-700 mb-6 border-b pb-3">
            Pilih Jenis Surat yang Akan Dibuat
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <a href="{{ route('surat.form', 'umum') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-indigo-50 transition border-l-4 border-l-indigo-500">
                <h5 class="mb-2 text-lg font-bold text-gray-900">Surat Keterangan Domisili (Umum)</h5>
                <p class="text-sm text-gray-600">Penerbitan surat keterangan domisili / umum untuk warga desa.</p>
            </a>

            <a href="{{ route('surat.form', 'usaha') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-emerald-50 transition border-l-4 border-l-emerald-500">
                <h5 class="mb-2 text-lg font-bold text-gray-900">Surat Keterangan Usaha</h5>
                <p class="text-sm text-gray-600">Penerbitan surat keterangan kepemilikan usaha yang berdomisili di desa.</p>
            </a>

            <a href="{{ route('surat.form', 'kehilangan') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-amber-50 transition border-l-4 border-l-amber-500">
                <h5 class="mb-2 text-lg font-bold text-gray-900">Surat Keterangan Kehilangan</h5>
                <p class="text-sm text-gray-600">Penerbitan surat pengantar kehilangan dokumen identitas.</p>
            </a>

            <a href="{{ route('surat.form', 'kenal-lahir') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-rose-50 transition border-l-4 border-l-rose-500">
                <h5 class="mb-2 text-lg font-bold text-gray-900">Surat Kenal Lahir</h5>
                <p class="text-sm text-gray-600">Penerbitan surat pengantar atau keterangan kelahiran anak.</p>
            </a>

            <a href="{{ route('surat.form', 'kematian') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-slate-50 transition border-l-4 border-l-slate-500">
                <h5 class="mb-2 text-lg font-bold text-gray-900">Surat Keterangan Kematian</h5>
                <p class="text-sm text-gray-600">Penerbitan surat keterangan kematian untuk warga desa.</p>
            </a>

            <a href="{{ route('surat.form', 'biodata') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-sky-50 transition border-l-4 border-l-sky-500">
                <h5 class="mb-2 text-lg font-bold text-gray-900">Formulir Biodata Penduduk</h5>
                <p class="text-sm text-gray-600">Pencetakan formulir isian data pribadi penduduk (format kotak-kotak Dukcapil).</p>
            </a>
            
        </div>
    </div>
</div>
@endsection