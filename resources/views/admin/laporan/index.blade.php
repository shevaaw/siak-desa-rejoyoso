<x-app-layout>
    @section('page-title', 'Laporan Rekapitulasi Desa')

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <x-input-label for="start_date" :value="__('Tanggal Awal')" />
                        <x-text-input id="start_date" class="block mt-1 w-full" type="date" name="start_date" value="{{ $startDate }}" />
                    </div>
                    <div>
                        <x-input-label for="end_date" :value="__('Tanggal Akhir')" />
                        <x-text-input id="end_date" class="block mt-1 w-full" type="date" name="end_date" value="{{ $endDate }}" />
                    </div>
                    <div>
                        <x-input-label for="jenis_laporan" :value="__('Jenis Laporan')" />
                        <select id="jenis_laporan" name="jenis_laporan" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="kependudukan" {{ $jenisLaporan == 'kependudukan' ? 'selected' : '' }}>Kependudukan</option>
                            <option value="mutasi" {{ $jenisLaporan == 'mutasi' ? 'selected' : '' }}>Mutasi</option>
                            <option value="surat" {{ $jenisLaporan == 'surat' ? 'selected' : '' }}>Surat</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 justify-end">
                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                            {{ __('Tampilkan') }}
                        </x-primary-button>

                        <a href="{{ route('laporan.export.excel', ['start_date' => $startDate, 'end_date' => $endDate, 'jenis_laporan' => $jenisLaporan]) }}" class="inline-flex items-center px-3 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700">
                            Excel
                        </a>

                        <a href="{{ route('laporan.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate, 'jenis_laporan' => $jenisLaporan]) }}" class="inline-flex items-center px-3 py-2 bg-rose-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-rose-700">
                            PDF
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabel Hasil Rekapitulasi Dinamis -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 uppercase">Rekapitulasi Laporan {{ $jenisLaporan }}</h3>
                            <p class="text-sm text-gray-600 mt-1">
                                Periode: 
                                @if($startDate && $endDate)
                                    {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
                                @else
                                    Semua Data (Tanpa Batas Tanggal)
                                @endif
                            </p>
                        </div>
                        <div class="text-sm text-gray-500 mt-2 md:mt-0">
                            Tanggal Cetak: <span class="font-medium text-gray-700">{{ $tanggalCetak }}</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-50">
                                <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <th class="px-6 py-3 border-r w-16">No</th>
                                    <th class="px-6 py-3 border-r">{{ $namaKolom }}</th>
                                    <th class="px-6 py-3 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-sm">
                                @forelse($dataLaporan as $index => $row)
                                    <tr>
                                        <td class="px-6 py-4 border-r">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 border-r font-medium text-gray-800">{{ $row['kategori'] }}</td>
                                        <td class="px-6 py-4 text-right font-semibold">{{ $row['jumlah'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500 italic">
                                            Belum ada data laporan untuk periode yang dipilih.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(count($dataLaporan) > 0)
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td colspan="2" class="px-6 py-3 text-right border-r">{{ $labelTotal }}:</td>
                                    <td class="px-6 py-3 text-right text-indigo-600">{{ $totalBaris }}</td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>