@extends('admin.layouts.app')

@section('page-title', 'Buat Surat Kenal Lahir')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    
    <div class="mb-4">
        <a href="{{ route('surat.create') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Pilihan Surat
        </a>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-700 mb-4 border-b pb-2">
            Form Surat Kenal Lahir
        </h3>

        <div id="alert-container" class="hidden mb-4 p-4 rounded text-sm"></div>

        <form id="formSuratKenalLahir" class="space-y-4" onsubmit="submitForm(event)">
            
            <input type="hidden" name="id_jenis_surat" value="{{ $jenisSurat->id_jenis_surat }}">
            <input type="hidden" name="id_wilayah" value="{{ $wilayah->id_wilayah }}">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Pilih Data Anak <span class="text-red-500">*</span></label>
                    <p class="text-xs text-gray-500 mb-1">Catatan: Pastikan data anak sudah terdaftar di master kependudukan sebelum membuat surat ini.</p>
                    <select name="id_penduduk" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Cari NIK atau Nama Anak --</option>
                        @foreach ($penduduks as $penduduk)
                            <option value="{{ $penduduk->id }}">{{ $penduduk->nik }} — {{ $penduduk->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tempat Lahir Dilaporkan <span class="text-red-500">*</span></label>
                    <input type="text" name="tempat_lahir_dilaporkan" required maxlength="100" placeholder="Contoh: Rumah Sakit Daerah / Rumah Bidan"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Lahir Dilaporkan <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir_dilaporkan" required 
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Nama Saksi (Opsional)</label>
                    <input type="text" name="nama_saksi" maxlength="100" placeholder="Nama saksi persalinan (jika ada)"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Keterangan Tambahan (Opsional)</label>
                    <textarea name="keterangan_tambahan" rows="2" placeholder="Informasi tambahan jika diperlukan..."
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Pelaporan <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_pelaporan" required value="{{ date('Y-m-d') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Terbit Surat <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_terbit" required value="{{ date('Y-m-d') }}"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

            </div>

            <div class="flex justify-end gap-2 pt-4 border-t mt-6">
                <a href="{{ route('surat.create') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300 transition">
                    Batal
                </a>
                <button type="submit" id="btnSubmit" class="flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <span>Simpan Data Kenal Lahir</span>
                    <svg id="spinner" class="hidden animate-spin ml-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    async function submitForm(event) {
        event.preventDefault();

        const form = document.getElementById('formSuratKenalLahir');
        const btnSubmit = document.getElementById('btnSubmit');
        const spinner = document.getElementById('spinner');
        const alertContainer = document.getElementById('alert-container');

        alertContainer.classList.add('hidden');
        btnSubmit.disabled = true;
        spinner.classList.remove('hidden');

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch('/api/surat-terbit/kenal-lahir', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok) {
                alertContainer.className = 'mb-4 p-4 bg-green-50 border border-green-200 rounded text-sm text-green-700';
                alertContainer.innerHTML = 'Data Surat Kenal Lahir berhasil disimpan. (Render PDF akan dilanjutkan pada tahap berikutnya)';
                alertContainer.classList.remove('hidden');
                
                if (result.data && result.data.file_pdf_path) {
                    window.open(`/storage/${result.data.file_pdf_path}`, '_blank');
                }
                setTimeout(() => {
                    window.location.href = "{{ route('surat.index') }}";
                }, 2000);

            } else {
                let errorMessages = '';
                if (result.errors) {
                    errorMessages = '<ul class="list-disc list-inside">';
                    for (const field in result.errors) {
                        errorMessages += `<li>${result.errors[field][0]}</li>`;
                    }
                    errorMessages += '</ul>';
                } else {
                    errorMessages = result.message || 'Terjadi kesalahan pada server.';
                }

                alertContainer.className = 'mb-4 p-4 bg-red-50 border border-red-200 rounded text-sm text-red-700';
                alertContainer.innerHTML = errorMessages;
                alertContainer.classList.remove('hidden');
            }
        } catch (error) {
            alertContainer.className = 'mb-4 p-4 bg-red-50 border border-red-200 rounded text-sm text-red-700';
            alertContainer.innerHTML = 'Gagal terhubung ke server. Periksa koneksi Anda.';
            alertContainer.classList.remove('hidden');
        } finally {
            btnSubmit.disabled = false;
            spinner.classList.add('hidden');
        }
    }
</script>
@endsection