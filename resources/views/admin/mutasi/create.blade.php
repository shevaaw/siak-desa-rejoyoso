@extends('admin.layouts.app')

@section('page-title', 'Catat Mutasi Penduduk')

@section('content')
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
    
    <div class="mb-4">
        <a href="{{ route('mutasi.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Mutasi
        </a>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <div class="mb-4 border-b pb-2">
            <h3 class="text-lg font-medium text-gray-700 text-red-600">Form Pencatatan Mutasi (Keluar/Meninggal)</h3>
            <p class="text-sm text-gray-500">Peringatan: Mencatat mutasi di sini akan otomatis mengubah status penduduk di master data.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mutasi.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="id_penduduk" class="block text-sm font-medium text-gray-700">Pilih Penduduk <span class="text-red-500">*</span></label>
                <select name="id_penduduk" id="id_penduduk" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">-- Cari NIK atau Nama Penduduk --</option>
                    @foreach ($penduduks as $p)
                        <option value="{{ $p->id }}" {{ old('id_penduduk') == $p->id ? 'selected' : '' }}>
                            {{ $p->nik }} - {{ $p->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">Hanya menampilkan penduduk dengan status "Tetap".</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-4">
                <div>
                    <label for="jenis_mutasi" class="block text-sm font-medium text-gray-700">Jenis Mutasi <span class="text-red-500">*</span></label>
                    <select name="jenis_mutasi" id="jenis_mutasi" required onchange="toggleSebabKematian()" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">-- Pilih Jenis Mutasi --</option>
                        <option value="meninggal" {{ old('jenis_mutasi') == 'meninggal' ? 'selected' : '' }}>Meninggal Dunia</option>
                        <option value="pindah_keluar" {{ old('jenis_mutasi') == 'pindah_keluar' ? 'selected' : '' }}>Pindah Keluar Daerah</option>
                    </select>
                </div>

                <div>
                    <label for="tanggal_peristiwa" class="block text-sm font-medium text-gray-700">Tanggal Peristiwa <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_peristiwa" id="tanggal_peristiwa" required value="{{ old('tanggal_peristiwa', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div id="div_sebab_kematian" class="hidden bg-gray-50 p-4 rounded-md border">
                <label for="id_sebab_kematian" class="block text-sm font-medium text-gray-700">Sebab Kematian <span class="text-red-500">*</span></label>
                <select name="id_sebab_kematian" id="id_sebab_kematian" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">-- Pilih Sebab Kematian --</option>
                    @foreach ($sebabKematian as $sebab)
                        <option value="{{ $sebab->id_sebab_kematian }}" {{ old('id_sebab_kematian') == $sebab->id_sebab_kematian ? 'selected' : '' }}>
                            {{ $sebab->nama_sebab }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan Tambahan (Opsional)</label>
                <textarea name="keterangan" id="keterangan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Contoh: Pindah ke alamat... / Meninggal di RS...">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex justify-end pt-4 border-t">
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 font-medium">
                    Simpan Mutasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSebabKematian() {
        const jenisMutasi = document.getElementById('jenis_mutasi').value;
        const divSebab = document.getElementById('div_sebab_kematian');
        const selectSebab = document.getElementById('id_sebab_kematian');

        if (jenisMutasi === 'meninggal') {
            divSebab.classList.remove('hidden');
            selectSebab.required = true;
        } else {
            divSebab.classList.add('hidden');
            selectSebab.required = false;
            selectSebab.value = ''; 
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleSebabKematian();
    });
</script>
@endsection