@extends('admin.layouts.app')

@section('page-title', 'Edit Kartu Keluarga')

@section('content')

<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <h3 class="text-lg font-medium text-gray-700 mb-4">
            Edit Data Kartu Keluarga
        </h3>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-sm text-red-700">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('kartu-keluarga.update', $kartuKeluarga) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700">No. KK</label>
                    <input type="text" name="no_kk" maxlength="16" value="{{ old('no_kk', $kartuKeluarga->no_kk) }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Kepala Keluarga</label>
                    <input type="text" name="kepala_keluarga_nama" value="{{ old('kepala_keluarga_nama', $kartuKeluarga->kepala_keluarga_nama) }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea name="alamat" rows="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('alamat', $kartuKeluarga->alamat) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">RT</label>
                    <input type="text" name="rt" maxlength="3" value="{{ old('rt', $kartuKeluarga->rt) }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">RW</label>
                    <input type="text" name="rw" maxlength="3" value="{{ old('rw', $kartuKeluarga->rw) }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dusun</label>
                    <input type="text" name="dusun" value="{{ old('dusun', $kartuKeluarga->dusun) }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

            </div>

            <div class="flex justify-end gap-2 pt-4">
                <a href="{{ route('kartu-keluarga.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection