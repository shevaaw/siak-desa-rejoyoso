@extends('admin.layouts.app')

@section('page-title', 'Tambah Data Penduduk')

@section('content')

<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <h3 class="text-lg font-medium text-gray-700 mb-4">
            Tambah Data Penduduk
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

        <form method="POST" action="{{ route('penduduk.store') }}" class="space-y-4">
            @csrf

            <div class="mb-6 p-4 bg-indigo-50 border border-indigo-200 rounded-lg">
                <label class="block text-sm font-semibold text-indigo-800 mb-1">Tujuan Pendaftaran <span class="text-red-500">*</span></label>
                <select name="jenis_pendaftaran" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">-- Pilih Tujuan Pendaftaran --</option>
                    <option value="pendataan_awal" @selected(old('jenis_pendaftaran') == 'pendataan_awal')>Pendataan Awal (Bukan warga baru/mutasi)</option>
                    <option value="lahir" @selected(old('jenis_pendaftaran') == 'lahir')>Kelahiran Baru (Lahir)</option>
                    <option value="pindah_masuk" @selected(old('jenis_pendaftaran') == 'pindah_masuk')>Datang dari Daerah Lain (Pindah Masuk)</option>
                </select>
                <p class="mt-1 text-xs text-indigo-600">Pilih "Kelahiran" atau "Datang dari Daerah Lain" agar pergerakan otomatis tercatat di statistik Dasbor Mutasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Kartu Keluarga</label>
                    <select name="kartu_keluarga_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <option value="">-- Pilih Kartu Keluarga --</option>
                        @foreach ($kartuKeluargas as $kartuKeluarga)
                            <option value="{{ $kartuKeluarga->id }}" @selected(old('kartu_keluarga_id') == $kartuKeluarga->id)>
                                {{ $kartuKeluarga->no_kk }} — {{ $kartuKeluarga->kepala_keluarga_nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">NIK</label>
                    <input type="text" name="nik" maxlength="16" value="{{ old('nik') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-Laki" @selected(old('jenis_kelamin') == 'Laki-Laki')>Laki-Laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin') == 'Perempuan')>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Agama</label>
                    <select name="agama" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <option value="">-- Pilih --</option>
                        @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'] as $item)
                            <option value="{{ $item }}" @selected(old('agama') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Status Perkawinan</label>
                    <select name="status_perkawinan" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <option value="">-- Pilih --</option>
                        @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $item)
                            <option value="{{ $item }}" @selected(old('status_perkawinan') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Pekerjaan</label>
                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Pendidikan Terakhir</label>
                    <select name="pendidikan_terakhir" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <option value="">-- Pilih --</option>
                        @foreach (['Tidak/Belum Sekolah', 'SD', 'SMP', 'SMA', 'D1-D3', 'D4/S1', 'S2', 'S3'] as $item)
                            <option value="{{ $item }}" @selected(old('pendidikan_terakhir') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Golongan Darah</label>
                    <select name="golongan_darah" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @foreach (['A', 'B', 'AB', 'O', 'Tidak Tahu'] as $item)
                            <option value="{{ $item }}" @selected(old('golongan_darah', 'Tidak Tahu') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea name="alamat" rows="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('alamat') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">RT</label>
                    <input type="text" name="rt" maxlength="3" value="{{ old('rt') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">RW</label>
                    <input type="text" name="rw" maxlength="3" value="{{ old('rw') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dusun</label>
                    <input type="text" name="dusun" value="{{ old('dusun') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Status Hubungan Keluarga</label>
                    <select name="status_hubungan_keluarga" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <option value="">-- Pilih --</option>
                        @foreach (['Kepala Keluarga', 'Suami', 'Istri', 'Anak', 'Menantu', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Lainnya'] as $item)
                            <option value="{{ $item }}" @selected(old('status_hubungan_keluarga') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kewarganegaraan</label>
                    <select name="kewarganegaraan" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @foreach (['WNI', 'WNA'] as $item)
                            <option value="{{ $item }}" @selected(old('kewarganegaraan', 'WNI') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Status Penduduk</label>
                    <select name="status_penduduk" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @foreach (['Tetap', 'Pindah', 'Meninggal'] as $item)
                            <option value="{{ $item }}" @selected(old('status_penduduk', 'Tetap') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Ayah</label>
                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Ibu</label>
                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>

            </div>

            <div class="flex justify-end gap-2 pt-4">
                <a href="{{ route('penduduk.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 transition">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection