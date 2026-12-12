@extends('admin.layouts.app')

@section('page-title', 'Riwayat Surat Menyurat')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-medium text-gray-700">
                Riwayat Surat Menyurat
            </h3>

            <a href="{{ route('surat.create') }}"
                class="inline-block px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                    + Buat Surat Baru
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">No</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Nomor Registrasi</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Jenis Surat</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Nama Pemohon</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Tanggal Terbit</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Status</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($suratTerbits as $index => $surat)
                        <tr>
                            <td class="px-4 py-2">{{ $suratTerbits->firstItem() + $index }}</td>
                            <td class="px-4 py-2 font-medium text-gray-900">{{ $surat->nomor_registrasi }}</td>
                            <td class="px-4 py-2">{{ $surat->snapshot_nama_jenis_surat }}</td>
                            <td class="px-4 py-2">{{ $surat->snapshot_data_penduduk['nama'] ?? '-' }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($surat->tanggal_terbit)->format('d-m-Y') }}</td>
                            <td class="px-4 py-2">
                                @if($surat->status_surat === 'terbit')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Terbit
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('surat.show', $surat->id_surat) }}" class="text-indigo-600 hover:underline">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                Belum ada riwayat surat menyurat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $suratTerbits->links() }}
        </div>

    </div>
</div>
@endsection