@extends('admin.layouts.app')

@section('page-title', 'Detail Data Penduduk')

@section('content')

<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <h3 class="text-lg font-medium text-gray-700 mb-4">
            Detail Data Penduduk
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <div class="text-sm font-medium text-gray-500">No. KK</div>
                <div class="text-sm text-gray-800">{{ $penduduk->kartuKeluarga->no_kk ?? '-' }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Nama Kepala Keluarga</div>
                <div class="text-sm text-gray-800">{{ $penduduk->kartuKeluarga->kepala_keluarga_nama ?? '-' }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">NIK</div>
                <div class="text-sm text-gray-800">{{ $penduduk->nik }}</div>
            </div>

            <div class="md:col-span-2">
                <div class="text-sm font-medium text-gray-500">Nama Lengkap</div>
                <div class="text-sm text-gray-800">{{ $penduduk->nama_lengkap }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Jenis Kelamin</div>
                <div class="text-sm text-gray-800">{{ $penduduk->jenis_kelamin }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Tempat Lahir</div>
                <div class="text-sm text-gray-800">{{ $penduduk->tempat_lahir }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Tanggal Lahir</div>
                <div class="text-sm text-gray-800">{{ optional($penduduk->tanggal_lahir)->format('d/m/Y') }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Agama</div>
                <div class="text-sm text-gray-800">{{ $penduduk->agama }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Status Perkawinan</div>
                <div class="text-sm text-gray-800">{{ $penduduk->status_perkawinan }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Pekerjaan</div>
                <div class="text-sm text-gray-800">{{ $penduduk->pekerjaan ?? '-' }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Pendidikan Terakhir</div>
                <div class="text-sm text-gray-800">{{ $penduduk->pendidikan_terakhir ?? '-' }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Golongan Darah</div>
                <div class="text-sm text-gray-800">{{ $penduduk->golongan_darah }}</div>
            </div>

            <div class="md:col-span-2">
                <div class="text-sm font-medium text-gray-500">Alamat</div>
                <div class="text-sm text-gray-800">{{ $penduduk->alamat }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Dusun</div>
                <div class="text-sm text-gray-800">{{ $penduduk->dusun ?? '-' }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">RT</div>
                <div class="text-sm text-gray-800">{{ $penduduk->rt }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">RW</div>
                <div class="text-sm text-gray-800">{{ $penduduk->rw }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Status Hubungan Keluarga</div>
                <div class="text-sm text-gray-800">{{ $penduduk->status_hubungan_keluarga }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Kewarganegaraan</div>
                <div class="text-sm text-gray-800">{{ $penduduk->kewarganegaraan }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Status Penduduk</div>
                <div class="text-sm text-gray-800">{{ $penduduk->status_penduduk }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Nama Ayah</div>
                <div class="text-sm text-gray-800">{{ $penduduk->nama_ayah ?? '-' }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Nama Ibu</div>
                <div class="text-sm text-gray-800">{{ $penduduk->nama_ibu ?? '-' }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Dibuat Pada</div>
                <div class="text-sm text-gray-800">{{ optional($penduduk->created_at)->format('d/m/Y H:i') }}</div>
            </div>

            <div>
                <div class="text-sm font-medium text-gray-500">Diperbarui Pada</div>
                <div class="text-sm text-gray-800">{{ optional($penduduk->updated_at)->format('d/m/Y H:i') }}</div>
            </div>

        </div>

        <div class="mt-6">
            <a href="{{ route('penduduk.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded">
                Kembali
            </a>
        </div>

    </div>
</div>

@endsection