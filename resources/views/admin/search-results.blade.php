@extends('admin.layouts.app')

@section('page-title', 'Hasil Pencarian Global')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-700 mb-4">
            Hasil Pencarian untuk: <span class="text-indigo-600 font-bold">"{{ $keyword }}"</span>
        </h3>

        <div class="mb-6">
            <h4 class="text-md font-semibold text-gray-800 border-b pb-2 mb-3">Data Penduduk ({{ count($penduduks) }})</h4>
            @if(count($penduduks) > 0)
                <div class="space-y-2">
                    @foreach($penduduks as $p)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded border hover:bg-gray-100 transition">
                            <div>
                                <div class="font-medium text-gray-900">{{ $p->nama_lengkap }} (NIK: {{ $p->nik }})</div>
                                <div class="text-xs text-gray-500">Dusun: {{ $p->dusun ?? '-' }} | RT/RW: {{ $p->rt }}/{{ $p->rw }} | Status: {{ $p->status_penduduk }}</div>
                            </div>
                            <a href="{{ route('penduduk.show', $p) }}" class="px-3 py-1 bg-indigo-600 text-white text-xs rounded hover:bg-indigo-700">Detail</a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">Tidak ada data penduduk yang cocok.</p>
            @endif
        </div>

        <div>
            <h4 class="text-md font-semibold text-gray-800 border-b pb-2 mb-3">Data Kartu Keluarga ({{ count($kartuKeluargas) }})</h4>
            @if(count($kartuKeluargas) > 0)
                <div class="space-y-2">
                    @foreach($kartuKeluargas as $kk)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded border hover:bg-gray-100 transition">
                            <div>
                                <div class="font-medium text-gray-900">No. KK: {{ $kk->no_kk }}</div>
                                <div class="text-xs text-gray-500">Kepala Keluarga: {{ $kk->kepala_keluarga_nama }} | Dusun: {{ $kk->dusun ?? '-' }}</div>
                            </div>
                            <a href="{{ route('kartu-keluarga.show', $kk) }}" class="px-3 py-1 bg-indigo-600 text-white text-xs rounded hover:bg-indigo-700">Detail</a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">Tidak ada data Kartu Keluarga yang cocok.</p>
            @endif
        </div>

    </div>
</div>
@endsection