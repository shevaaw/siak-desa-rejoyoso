@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        
        <div class="bg-white shadow-sm rounded-lg p-5 border-t-4 border-gray-800">
            <div class="text-sm text-gray-500">Total Penduduk</div>
            <div class="text-2xl font-semibold text-gray-800">{{ $statistik['total_penduduk'] }}</div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5 border-t-4 border-blue-500">
            <div class="text-sm text-gray-500">Total Laki-laki</div>
            <div class="text-2xl font-semibold text-blue-600">{{ $statistik['total_laki_laki'] }}</div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5 border-t-4 border-pink-500">
            <div class="text-sm text-gray-500">Total Perempuan</div>
            <div class="text-2xl font-semibold text-pink-600">{{ $statistik['total_perempuan'] }}</div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5 border-t-4 border-indigo-500">
            <div class="text-sm text-gray-500">Total Kepala Keluarga</div>
            <div class="text-2xl font-semibold text-indigo-600">{{ $statistik['total_kk'] }}</div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5 border-t-4 border-emerald-500">
            <div class="text-sm text-gray-500">Usia Produktif (15-64)</div>
            <div class="text-2xl font-semibold text-emerald-600">{{ $statistik['usia_produktif'] }}</div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5 border-t-4 border-purple-500">
            <div class="text-sm text-gray-500">Surat Terbit (Bulan Ini)</div>
            <div class="text-2xl font-semibold text-purple-600">{{ $statistik['surat_bulan_ini'] }}</div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5">
            <div class="text-sm text-gray-500">Penduduk Tetap</div>
            <div class="text-2xl font-semibold text-green-600">{{ $statistik['total_tetap'] }}</div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5">
            <div class="text-sm text-gray-500">Penduduk Pindah</div>
            <div class="text-2xl font-semibold text-yellow-600">{{ $statistik['total_pindah'] }}</div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5">
            <div class="text-sm text-gray-500">Penduduk Meninggal</div>
            <div class="text-2xl font-semibold text-red-600">{{ $statistik['total_meninggal'] }}</div>
        </div>

    </div>

    <div class="bg-white shadow-sm rounded-lg p-5 border-l-4 border-indigo-500">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Pergerakan Mutasi (Bulan Ini)</h3>
            <span class="text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded">
                {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div class="p-3 bg-gray-50 rounded">
                <div class="text-sm text-gray-500">Kelahiran</div>
                <div class="text-xl font-bold text-green-500">+{{ $statistik['mutasi_lahir'] ?? 0 }}</div>
            </div>
            <div class="p-3 bg-gray-50 rounded">
                <div class="text-sm text-gray-500">Meninggal</div>
                <div class="text-xl font-bold text-red-500">-{{ $statistik['mutasi_meninggal'] ?? 0 }}</div>
            </div>
            <div class="p-3 bg-gray-50 rounded">
                <div class="text-sm text-gray-500">Pindah Masuk</div>
                <div class="text-xl font-bold text-blue-500">+{{ $statistik['mutasi_masuk'] ?? 0 }}</div>
            </div>
            <div class="p-3 bg-gray-50 rounded">
                <div class="text-sm text-gray-500">Pindah Keluar</div>
                <div class="text-xl font-bold text-yellow-500">-{{ $statistik['mutasi_keluar'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        
        <div class="bg-white shadow-sm rounded-lg p-5">
            <h3 class="text-sm font-medium text-gray-600 mb-3">Perbandingan Jenis Kelamin</h3>
            <canvas id="chartJenisKelamin" height="220"></canvas>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5">
            <h3 class="text-sm font-medium text-gray-600 mb-3">Status Penduduk</h3>
            <canvas id="chartStatusPenduduk" height="220"></canvas>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5">
            <h3 class="text-sm font-medium text-gray-600 mb-3">Sebaran Penduduk Per Dusun</h3>
            <canvas id="chartDusun" height="220"></canvas>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-5">
            <h3 class="text-sm font-medium text-gray-600 mb-3">Tren Mutasi (Tahun {{ \Carbon\Carbon::now()->year }})</h3>
            <canvas id="chartMutasiTahunan" height="220"></canvas>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<script>
    const statistikPenduduk = @json($statistik);
    const dataGrafik = @json($grafik);

    const ctxJenisKelamin = document.getElementById('chartJenisKelamin');
    new Chart(ctxJenisKelamin, {
        type: 'pie',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [statistikPenduduk.total_laki_laki, statistikPenduduk.total_perempuan],
                backgroundColor: ['#2563eb', '#db2777']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    const ctxStatusPenduduk = document.getElementById('chartStatusPenduduk');
    new Chart(ctxStatusPenduduk, {
        type: 'bar',
        data: {
            labels: ['Tetap', 'Pindah', 'Meninggal'],
            datasets: [{
                label: 'Jumlah Penduduk',
                data: [statistikPenduduk.total_tetap, statistikPenduduk.total_pindah, statistikPenduduk.total_meninggal],
                backgroundColor: ['#16a34a', '#ca8a04', '#dc2626']
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            plugins: { legend: { display: false } }
        }
    });

    const ctxDusun = document.getElementById('chartDusun');
    new Chart(ctxDusun, {
        type: 'doughnut',
        data: {
            labels: dataGrafik.dusun_labels.length > 0 ? dataGrafik.dusun_labels : ['Belum Ada Data'],
            datasets: [{
                data: dataGrafik.dusun_data.length > 0 ? dataGrafik.dusun_data : [1],
                backgroundColor: ['#4F46E5', '#10B981', '#3B82F6', '#F59E0B', '#EF4444', '#8B5CF6']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    const ctxMutasi = document.getElementById('chartMutasiTahunan');
    new Chart(ctxMutasi, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                { label: 'Kelahiran', data: dataGrafik.mutasi.lahir, backgroundColor: '#16a34a' },
                { label: 'Masuk', data: dataGrafik.mutasi.pindah_masuk, backgroundColor: '#2563eb' },
                { label: 'Meninggal', data: dataGrafik.mutasi.meninggal, backgroundColor: '#dc2626' },
                { label: 'Keluar', data: dataGrafik.mutasi.pindah_keluar, backgroundColor: '#ca8a04' }
            ]
        },
        options: {
            responsive: true,
            scales: {
                x: { stacked: true },
                y: { stacked: true, beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
</script>

@endsection