<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Bukti Pencatatan Mutasi</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; line-height: 1.5; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2, .header h3, .header p { margin: 0; }
        .title { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 20px; font-size: 16px; }
        table { w-full; border-collapse: collapse; margin-bottom: 20px; width: 100%; }
        table th, table td { padding: 8px; text-align: left; vertical-align: top; }
        .footer { text-align: right; margin-top: 50px; padding-right: 50px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>PEMERINTAH KABUPATEN MALANG</h2>
        <h3>KECAMATAN BANTUR</h3>
        <h2>DESA REJOYOSO</h2>
        <p>Jl. Raya Rejoyoso No. 1, Kode Pos: 65179</p>
    </div>

    <div class="title">
        SURAT BUKTI PENCATATAN MUTASI PENDUDUK
    </div>

    <p>Telah dicatat dalam register Administrasi Desa Rejoyoso, perubahan data kependudukan dengan rincian sebagai berikut:</p>

    <table>
        <tr>
            <td width="30%"><strong>Nama Lengkap</strong></td>
            <td width="2%">:</td>
            <td>{{ $mutasi->penduduk->nama_lengkap ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Nomor Induk Kependudukan</strong></td>
            <td>:</td>
            <td>{{ $mutasi->penduduk->nik ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Nomor Kartu Keluarga</strong></td>
            <td>:</td>
            <td>{{ $mutasi->penduduk->kartuKeluarga->no_kk ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Jenis Mutasi</strong></td>
            <td>:</td>
            <td><strong style="text-transform: uppercase;">{{ str_replace('_', ' ', $mutasi->jenis_mutasi) }}</strong></td>
        </tr>
        <tr>
            <td><strong>Tanggal Peristiwa</strong></td>
            <td>:</td>
            <td>{{ $mutasi->tanggal_peristiwa ? $mutasi->tanggal_peristiwa->format('d F Y') : '-' }}</td>
        </tr>
        @if($sebabKematian)
        <tr>
            <td><strong>Sebab Kematian</strong></td>
            <td>:</td>
            <td>{{ $sebabKematian->nama_sebab }}</td>
        </tr>
        @endif
        <tr>
            <td><strong>Keterangan</strong></td>
            <td>:</td>
            <td>{{ $mutasi->keterangan ?? '-' }}</td>
        </tr>
    </table>

    <p>Surat bukti pencatatan ini diterbitkan oleh sistem SIAK Desa Rejoyoso pada tanggal {{ now()->format('d F Y') }} untuk dipergunakan sebagaimana mestinya.</p>

    <div class="footer">
        <p>Rejoyoso, {{ now()->format('d F Y') }}</p>
        <br><br><br>
        <p><strong>Operator SIAK</strong></p>
    </div>

</body>
</html>