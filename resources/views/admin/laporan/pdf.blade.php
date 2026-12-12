<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Rekapitulasi Desa Rejoyoso</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2, .header h3 { margin: 0; }
        .meta-container { width: 100%; margin-bottom: 15px; font-size: 13px; }
        .meta-left { float: left; }
        .meta-right { float: right; text-align: right; }
        .clearfix { clear: both; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        th { background-color: #f5f5f5; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

    <div class="header">
        <h3>PEMERINTAH KABUPATEN MALANG</h3>
        <h2>PEMERINTAH DESA REJOYOSO</h2>
        <p>Kecamatan Bantur, Kabupaten Malang</p>
    </div>

    <div style="text-align: center; margin-bottom: 15px;">
        <h3 style="margin: 0; text-transform: uppercase;">REKAPITULASI LAPORAN {{ $jenisLaporan }}</h3>
    </div>

    <div class="meta-container">
        <div class="meta-left">
            <strong>Periode:</strong><br>
            @if($startDate && $endDate)
                {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
            @else
                Semua Data
            @endif
        </div>
        <div class="meta-right">
            <strong>Tanggal Cetak:</strong><br>
            {{ $tanggalCetak }}
        </div>
        <div class="clearfix"></div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>{{ $namaKolom }}</th>
                <th class="text-right" style="width: 120px;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataLaporan as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['kategori'] }}</td>
                    <td class="text-right">{{ $row['jumlah'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #666; font-style: italic;">
                        Belum ada data laporan untuk periode yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if(count($dataLaporan) > 0)
        <tfoot>
            <tr>
                <td colspan="2" class="text-right"><strong>{{ $labelTotal }}:</strong></td>
                <td class="text-right"><strong>{{ $totalBaris }}</strong></td>
            </tr>
        </tfoot>
        @endif
    </table>

</body>
</html>