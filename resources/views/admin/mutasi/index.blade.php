@extends('admin.layouts.app')

@section('page-title', 'Riwayat Mutasi Penduduk')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-4 bg-gray-50 border-b">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Filter Pencarian Mutasi</h3>
            <form action="{{ route('mutasi.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div class="md:col-span-1">
                    <label class="block text-xs text-gray-500 mb-1">Cari NIK/Nama</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci..." class="w-full py-2 px-3 border rounded focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div class="md:col-span-1">
                    <label class="block text-xs text-gray-500 mb-1">Jenis Mutasi</label>
                    <select name="jenis_mutasi" class="w-full py-2 px-3 border rounded focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Semua Jenis</option>
                        <option value="lahir" {{ request('jenis_mutasi') == 'lahir' ? 'selected' : '' }}>Kelahiran Baru</option>
                        <option value="pindah_masuk" {{ request('jenis_mutasi') == 'pindah_masuk' ? 'selected' : '' }}>Pindah Masuk</option>
                        <option value="meninggal" {{ request('jenis_mutasi') == 'meninggal' ? 'selected' : '' }}>Meninggal Dunia</option>
                        <option value="pindah_keluar" {{ request('jenis_mutasi') == 'pindah_keluar' ? 'selected' : '' }}>Pindah Keluar</option>
                    </select>
                </div>
                <div class="md:col-span-1">
                    <label class="block text-xs text-gray-500 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full py-2 px-3 border rounded focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div class="md:col-span-1">
                    <label class="block text-xs text-gray-500 mb-1">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full py-2 px-3 border rounded focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div class="md:col-span-1 flex gap-2">
                    <button type="submit" class="w-full py-2 px-4 bg-gray-800 text-white rounded hover:bg-gray-900 text-sm font-medium transition">Terapkan</button>
                    <a href="{{ route('mutasi.index') }}" class="py-2 px-4 bg-white border text-gray-700 rounded hover:bg-gray-50 text-sm font-medium transition">Reset</a>
                </div>
            </form>
        </div>
        
        <div class="p-4 bg-white flex justify-between items-center border-b">
            <h2 class="font-semibold text-lg text-gray-800">Daftar Mutasi</h2>
            <div class="flex gap-2">
                <a href="{{ route('mutasi.export.excel', request()->all()) }}" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition flex items-center gap-2 text-sm font-medium shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export Excel
                </a>
                <a href="{{ route('mutasi.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition flex items-center gap-2 text-sm font-medium shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Catat Mutasi Keluar
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penduduk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Mutasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($mutasis as $index => $mutasi)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $mutasis->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">{{ $mutasi->penduduk->nama_lengkap ?? '-' }}</div>
                                <div class="text-xs text-gray-500">NIK: {{ $mutasi->penduduk->nik ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($mutasi->jenis_mutasi === 'lahir')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded bg-green-100 text-green-800">Kelahiran Baru</span>
                                @elseif($mutasi->jenis_mutasi === 'pindah_masuk')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded bg-blue-100 text-blue-800">Pindah Masuk</span>
                                @elseif($mutasi->jenis_mutasi === 'meninggal')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded bg-red-100 text-red-800">Meninggal Dunia</span>
                                @elseif($mutasi->jenis_mutasi === 'pindah_keluar')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded bg-yellow-100 text-yellow-800">Pindah Keluar</span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded bg-gray-100 text-gray-800">{{ $mutasi->jenis_mutasi }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $mutasi->tanggal_peristiwa ? $mutasi->tanggal_peristiwa->format('d M Y') : '-' }}</div>
                                <div class="text-xs text-gray-500">Dicatat: {{ $mutasi->tanggal_dicatat ? $mutasi->tanggal_dicatat->format('d M Y') : '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('mutasi.show', $mutasi->id_mutasi) }}" class="text-indigo-600 hover:text-indigo-900 flex items-center justify-end gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Data mutasi tidak ditemukan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t">
            {{ $mutasis->links() }}
        </div>
    </div>
</div>
@endsection