@extends('admin.layouts.app')

@section('page-title', 'Detail Kartu Keluarga')

@section('content')

<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <h3 class="text-lg font-medium text-gray-700 mb-4">
            Detail Kartu Keluarga
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <div class="text-sm font-medium text-gray-500">No. KK</div>
                <div class="text-sm text-gray-800">{{ $kartuKeluarga->no_kk }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Nama Kepala Keluarga</div>
                <div class="text-sm text-gray-800">{{ $kartuKeluarga->kepala_keluarga_nama }}</div>
            </div>

            <div class="md:col-span-2">
                <div class="text-sm font-medium text-gray-500">Alamat</div>
                <div class="text-sm text-gray-800">{{ $kartuKeluarga->alamat }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">RT</div>
                <div class="text-sm text-gray-800">{{ $kartuKeluarga->rt }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">RW</div>
                <div class="text-sm text-gray-800">{{ $kartuKeluarga->rw }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Dusun</div>
                <div class="text-sm text-gray-800">{{ $kartuKeluarga->dusun ?? '-' }}</div>
            </div>

        </div>

        <div class="mt-6">
            <a href="{{ route('kartu-keluarga.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded">
                Kembali
            </a>
        </div>

    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <h3 class="text-lg font-medium text-gray-700 mb-4">
            Daftar Anggota Keluarga
        </h3>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">NIK</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Nama Lengkap</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Jenis Kelamin</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Status Hubungan Keluarga</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Status Penduduk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($kartuKeluarga->penduduks as $anggota)
                        <tr>
                            <td class="px-4 py-2">{{ $anggota->nik }}</td>
                            <td class="px-4 py-2">{{ $anggota->nama_lengkap }}</td>
                            <td class="px-4 py-2">{{ $anggota->jenis_kelamin }}</td>
                            <td class="px-4 py-2">{{ $anggota->status_hubungan_keluarga }}</td>
                            <td class="px-4 py-2">{{ $anggota->status_penduduk }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Belum ada anggota keluarga yang tertaut pada Kartu Keluarga ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection