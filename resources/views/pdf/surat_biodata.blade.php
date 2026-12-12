<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $surat->snapshot_nama_jenis_surat ?? 'Formulir Biodata' }} - {{ $surat->nomor_registrasi }}</title>
    <style>
        @page {
            size: A4;
            margin: 1.5cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }

        .perhatian-box {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 5px 0;
            margin-bottom: 10px;
        }

        .layout-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .layout-table td {
            vertical-align: middle;
            padding: 3px 0;
        }
        .col-label { width: 25%; }
        .col-titik { width: 2%; text-align: center; }
        .col-data { width: 73%; }

        .char-boxes {
            border-collapse: collapse;
        }
        .char-boxes td {
            border: 1px solid #000;
            width: 15px; 
            height: 18px;
            text-align: center;
            vertical-align: middle;
            font-size: 10pt;
            font-weight: bold;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .signature-table td {
            vertical-align: top;
        }
        
        .box-foto-jempol {
            border-collapse: collapse;
        }
        .box-foto-jempol td {
            border: 1px solid #000;
            text-align: center;
            vertical-align: middle;
            height: 100px;
        }
        .box-title {
            border: 1px solid #000;
            text-align: center;
            font-size: 8pt;
            padding: 2px;
        }

        .tabel-kop-surat {
            width: 100%;
            border-bottom: 3px double #000;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }
        .tabel-kop-surat td { 
            vertical-align: middle; 
        }
        .kop-logo {
            width: 15%;
            text-align: left;
        }
        .kop-logo img {
            width: 75px; 
            height: auto;
        }
        .kop-teks {
            width: 85%;
            text-align: center;
            line-height: 1.25;
            padding-right: 15%; 
        }
        .kop-teks .baris-1, .kop-teks .baris-2 {
            font-size: 11pt;
            text-transform: uppercase;
            font-weight: bold;
        }
        .kop-teks .baris-3 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    @php
        \Carbon\Carbon::setLocale('id');
        $p = $surat->snapshot_data_penduduk;
        $w = $surat->wilayahAdministratif;
        
        $pathLogo = public_path('images/logo_malang.png');
        $imgSrc = file_exists($pathLogo) ? 'data:image/png;base64,' . base64_encode(file_get_contents($pathLogo)) : '';

        $noKK = $p['no_kk'] ?? '';
        $nik = $p['nik'] ?? '';
        $arrayKK = str_split(str_pad($noKK, 16, " ", STR_PAD_RIGHT));
        $arrayNIK = str_split(str_pad($nik, 16, " ", STR_PAD_RIGHT));

        $rt = str_pad(substr(ltrim($p['rt'] ?? '0', '0'), -2), 2, "0", STR_PAD_LEFT);
        $rw = str_pad(substr(ltrim($p['rw'] ?? '0', '0'), -2), 2, "0", STR_PAD_LEFT);
        $arrayRT = str_split($rt);
        $arrayRW = str_split($rw);
        
        $kodePos = $w->pengaturanDesa->kode_pos ?? '65179';
        $arrayKodePos = str_split(str_pad(substr($kodePos, 0, 5), 5, " ", STR_PAD_RIGHT));
    @endphp

    <table class="tabel-kop-surat">
        <tr>
            <td class="kop-logo">
                @if($imgSrc)
                    <img src="{{ $imgSrc }}" alt="Logo Kabupaten Malang">
                @endif
            </td>
            <td class="kop-teks">
                <div class="baris-1">PEMERINTAH KABUPATEN MALANG</div>
                <div class="baris-2">KECAMATAN BANTUR</div>
                <div class="baris-3">DESA REJOYOSO</div>
            </td>
        </tr>
    </table>

    <div class="perhatian-box">
        <strong>Perhatian:</strong><br>
        - Harap diisi dengan huruf cetak dan menggunakan tinta hitam<br>
        - Untuk kolom pilihan, harap memberi tanda (X) pada kotak pilihan<br>
        - Setelah formulir ini diisi dan ditanda tangani, harap diserahkan kembali ke kantor desa
    </div>

    <table class="layout-table">
        <tr>
            <td class="col-label">PEMERINTAH PROVINSI</td>
            <td class="col-titik">:</td>
            <td class="col-data">
                <table class="char-boxes" style="display: inline-table; margin-right: 15px;">
                    <tr><td>3</td><td>5</td></tr>
                </table>
                <table class="char-boxes" style="display: inline-table;">
                    <tr><td style="width: 130px; text-align: left; padding-left: 5px;">JAWA TIMUR</td></tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="col-label">PEMERINTAH KABUPATEN/KOTA</td>
            <td class="col-titik">:</td>
            <td class="col-data">
                <table class="char-boxes" style="display: inline-table; margin-right: 15px;">
                    <tr><td>0</td><td>7</td></tr>
                </table>
                <table class="char-boxes" style="display: inline-table;">
                    <tr><td style="width: 130px; text-align: left; padding-left: 5px;">MALANG</td></tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="col-label">KECAMATAN</td>
            <td class="col-titik">:</td>
            <td class="col-data">
                <table class="char-boxes" style="display: inline-table; margin-right: 15px;">
                    <tr><td>0</td><td>3</td></tr>
                </table>
                <table class="char-boxes" style="display: inline-table;">
                    <tr><td style="width: 130px; text-align: left; padding-left: 5px;">BANTUR</td></tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="col-label">KELURAHAN / DESA</td>
            <td class="col-titik">:</td>
            <td class="col-data">
                <table class="char-boxes" style="display: inline-table; margin-right: 15px;">
                    <tr><td>2</td><td>0</td><td>0</td><td>9</td></tr>
                </table>
                <table class="char-boxes" style="display: inline-table;">
                    <tr><td style="width: 130px; text-align: left; padding-left: 5px;">REJOYOSO</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <hr style="border: 0; border-top: 1px solid #000; margin: 8px 0;">

    <table class="layout-table">
        <tr>
            <td class="col-label">Nama lengkap</td>
            <td class="col-titik">:</td>
            <td class="col-data" style="text-transform: uppercase;">
                <strong>{{ $p['nama_lengkap'] ?? '-' }}</strong>
            </td>
        </tr>
        <tr>
            <td class="col-label">Nomor KK</td>
            <td class="col-titik">:</td>
            <td class="col-data">
                <table class="char-boxes">
                    <tr>
                        @foreach($arrayKK as $angka)
                            <td>{{ trim($angka) !== '' ? $angka : '&nbsp;' }}</td>
                        @endforeach
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="col-label">NIK</td>
            <td class="col-titik">:</td>
            <td class="col-data">
                <table class="char-boxes">
                    <tr>
                        @foreach($arrayNIK as $angka)
                            <td>{{ trim($angka) !== '' ? $angka : '&nbsp;' }}</td>
                        @endforeach
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="col-label">Alamat</td>
            <td class="col-titik">:</td>
            <td class="col-data" style="text-transform: uppercase;">{{ $p['dusun'] ?? ($p['alamat'] ?? '-') }}</td>
        </tr>
    </table>

    <table class="layout-table" style="margin-left: 25%;">
        <tr>
            <td style="width: 20px;">RT</td>
            <td>
                <table class="char-boxes">
                    <tr>
                        @foreach($arrayRT as $angka)
                            <td>{{ $angka }}</td>
                        @endforeach
                    </tr>
                </table>
            </td>
            <td style="width: 25px; padding-left: 10px;">RW</td>
            <td>
                <table class="char-boxes">
                    <tr>
                        @foreach($arrayRW as $angka)
                            <td>{{ $angka }}</td>
                        @endforeach
                    </tr>
                </table>
            </td>
            <td style="padding-left: 20px;">
                <table class="char-boxes">
                    <tr>
                        @foreach($arrayKodePos as $angka)
                            <td>{{ trim($angka) !== '' ? $angka : '&nbsp;' }}</td>
                        @endforeach
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <hr style="border: 0; border-top: 1px solid #000; margin: 10px 0;">

    <table class="signature-table">
        <tr>
            <td style="width: 45%;">
                <table class="box-foto-jempol" style="width: 85%;">
                    <tr>
                        <td class="box-title" style="width: 40%;">Cap Jempol</td>
                        <td class="box-title" style="width: 60%;">Spesimen Tanda Tangan</td>
                    </tr>
                    <tr>
                        <td rowspan="2" style="height: 90px;">(3x4)</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="box-title" style="border-top: none; font-size: 7pt;">Ket. Cap Jempol / Tanda tangan</td>
                    </tr>
                </table>
            </td>

            <td style="width: 55%; text-align: center; font-size: 9pt;">
                <div>Rejoyoso, {{ \Carbon\Carbon::parse($surat->tanggal_terbit)->translatedFormat('d-m-Y') }}</div>
                <div style="margin-top: 3px;">Yang bersangkutan</div>
                <div style="font-weight: bold; text-decoration: underline; text-transform: uppercase; margin-top: 35px;">{{ $p['nama_lengkap'] ?? '-' }}</div>

                <div style="margin-top: 10px;">Mengetahui,</div>
                <div>Kepala Desa Rejoyoso</div>
                <div style="font-weight: bold; text-decoration: underline; margin-top: 40px;">ABDUL MANAF</div>
            </td>
        </tr>
    </table>

</body>
</html>