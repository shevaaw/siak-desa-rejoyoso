@extends('admin.layouts.app')

@section('page-title', 'Data Penduduk')

@section('content')

<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
    
    @if (session('success'))
        <div class="p-4 bg-green-50 border border-green-200 rounded text-sm text-green-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 bg-red-50 border border-red-200 rounded text-sm text-red-700 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
        <h3 class="text-md font-bold mb-3 text-gray-800">Import Data Penduduk dari Excel</h3>
        
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('penduduk.template.excel') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 text-white text-xs font-semibold rounded uppercase hover:bg-gray-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Download Template Excel
            </a>
        </div>

        <form action="{{ route('penduduk.import.excel') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-start sm:items-end gap-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih File Excel (.xlsx / .xls)</label>
                <input type="file" name="file_excel" id="file_excel" required class="block text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
            </div>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded hover:bg-emerald-700 transition shadow-sm">
                Upload & Import
            </button>
        </form>

        @if(session('error_rows'))
            <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded text-sm text-red-700 shadow-sm">
                <strong>Catatan Validasi Baris Gagal:</strong>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    @foreach(session('error_rows') as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-3">
            <h3 class="text-lg font-medium text-gray-700">
                Daftar Penduduk Desa Rejoyoso
            </h3>

            <div class="flex items-center gap-2">
                <a href="{{ route('penduduk.export.excel', request()->all()) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white text-sm font-medium rounded hover:bg-green-700 transition shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export Excel
                </a>

                <a href="{{ route('penduduk.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700 transition shadow-sm">
                    + Tambah Data
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('penduduk.index') }}" class="mb-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Cari (NIK / Nama Lengkap)</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Masukkan NIK atau nama..."
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dusun</label>
                    <select name="dusun" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Semua Dusun --</option>
                        @foreach ($dusunOptions as $item)
                            <option value="{{ $item }}" @selected(request('dusun') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Status Penduduk</label>
                    <select name="status_penduduk" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Semua Status --</option>
                        @foreach ($statusOptions as $item)
                            <option value="{{ $item }}" @selected(request('status_penduduk') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="mt-3 flex gap-2">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 transition">
                    Cari
                </button>
                <a href="{{ route('penduduk.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300 transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">NIK</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Nama Lengkap</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">No. KK</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Jenis Kelamin</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Dusun</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">RT/RW</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($penduduks as $penduduk)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $penduduk->nik }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $penduduk->nama_lengkap }}</td>
                            <td class="px-4 py-3">{{ $penduduk->kartuKeluarga->no_kk ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $penduduk->jenis_kelamin }}</td>
                            <td class="px-4 py-3">{{ $penduduk->dusun ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $penduduk->rt }}/{{ $penduduk->rw }}</td>
                            <td class="px-4 py-3">
                                @if($penduduk->status_penduduk == 'Tetap')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ $penduduk->status_penduduk }}</span>
                                @elseif($penduduk->status_penduduk == 'Pindah')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ $penduduk->status_penduduk }}</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ $penduduk->status_penduduk }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('penduduk.show', $penduduk) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                        Detail
                                    </a>

                                    <a href="{{ route('penduduk.edit', $penduduk) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                        Edit
                                    </a>

                                    <form method="POST"
                                        action="{{ route('penduduk.destroy', $penduduk) }}"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data penduduk ini?');"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                Tidak ada data penduduk yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $penduduks->links() }}
        </div>

    </div>
</div>

@endsection