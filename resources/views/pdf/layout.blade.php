<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul_surat', 'Surat Keterangan')</title>

    <style>
        @page{
            size:A4;
            margin:1.5cm 2cm;
        }

        body{
            font-family:"Times New Roman", Times, serif;
            font-size:12pt;
            line-height:1.4;
            color:#000;
        }

        /* =====================================================
                            KOP SURAT
        ====================================================== */

        .table-kop{
            width:100%;
            border-collapse:collapse;
            border-bottom:3px double #000;
            margin-bottom:18px;
        }

        .table-kop td{
            vertical-align:middle;
        }

        .kop-logo{
            width:120px;
            text-align:center;
        }

        .kop-logo img{
            width:95px;
            height:auto;
            display:block;
            margin:0 auto;
        }

        .kop-teks{
            text-align:center;
            line-height:1.15;
        }

        .kop-teks .baris-1{
            font-size:16pt;
            font-weight:bold;
            text-transform:uppercase;
        }

        .kop-teks .baris-2{
            font-size:15pt;
            font-weight:bold;
            text-transform:uppercase;
        }

        .kop-teks .baris-3{
            font-size:18pt;
            font-weight:bold;
            text-transform:uppercase;
        }

        .kop-teks .alamat{
            font-size:10pt;
            margin-top:4px;
        }

        /* =====================================================
                        JUDUL SURAT
        ====================================================== */

        .judul-surat-container{
            text-align:center;
            margin-bottom:20px;
            line-height:1.2;
        }

        .judul-surat{
            font-size:13pt;
            font-weight:bold;
            text-decoration:underline;
            text-transform:uppercase;
        }

        .nomor-surat{
            font-size:11pt;
            margin-top:3px;
        }

        /* =====================================================
                          ISI SURAT
        ====================================================== */

        .content{
            text-align:justify;
            margin-bottom:20px;
        }

        /* =====================================================
                        TANDA TANGAN
        ====================================================== */

        .table-ttd{
            width:100%;
            border-collapse:collapse;
            page-break-inside:avoid;
            margin-top:20px;
        }

        .ttd-kiri,
        .ttd-kanan{
            width:50%;
            text-align:center;
            vertical-align:top;
        }

        .ttd-space{
            height:60px;
        }

        .ttd-nama{
            font-weight:bold;
            text-decoration:underline;
        }

    </style>
</head>

<body>

@php
    $pathLogo = public_path('images/logo_malang.png');

    $imgSrc = '';

    if (file_exists($pathLogo)) {
        $imgSrc = 'data:image/png;base64,' . base64_encode(file_get_contents($pathLogo));
    }
@endphp

<table class="table-kop">
    <tr>

        <td class="kop-logo">
            @if($imgSrc)
                <img src="{{ $imgSrc }}" alt="Logo Kabupaten Malang">
            @endif
        </td>

        <td class="kop-teks">
            <div class="baris-1">
                PEMERINTAH KABUPATEN MALANG
            </div>

            <div class="baris-2">
                KECAMATAN BANTUR
            </div>

            <div class="baris-3">
                DESA REJOYOSO
            </div>

            <div class="alamat">
                Jl. Raya Rejoyoso No. 28 Desa Rejoyoso Kecamatan Bantur 65179
            </div>
        </td>

    </tr>
</table>

<div class="judul-surat-container">
    <div class="judul-surat">
        @yield('judul_surat')
    </div>

    <div class="nomor-surat">
        Reg. No. {{ $surat->nomor_registrasi }}
    </div>
</div>

<div class="content">
    @yield('content')
</div>

<table class="table-ttd">
    <tr>

        <td class="ttd-kiri">
            @yield('tanda_tangan_kiri')
        </td>

        <td class="ttd-kanan">
            Rejoyoso,
            {{ \Carbon\Carbon::parse($surat->tanggal_terbit)->translatedFormat('d-m-Y') }}
            <br>

            Kepala Desa Rejoyoso

            <div class="ttd-space"></div>

            <span class="ttd-nama">
                ABDUL MANAF
            </span>

        </td>

    </tr>
</table>

</body>
</html>