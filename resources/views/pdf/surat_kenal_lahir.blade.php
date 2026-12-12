@extends('pdf.layout')

@section('judul_surat', 'SURAT KELAHIRAN')

@section('content')
<style>
    .table-biodata {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        margin-bottom: 10px;
    }
    .table-biodata td {
        vertical-align: top;
        padding: 3px 0;
    }
    .col-label { width: 25%; }
    .col-separator { width: 3%; text-align: center; }
    .col-data { width: 72%; }
    .indent-text { text-indent: 30px; margin: 8px 0; }
    .nama-highlight {
        text-align: center;
        font-weight: bold;
        font-size: 13pt;
        text-transform: uppercase;
        margin: 8px 0;
    }
</style>

@php
    \Carbon\Carbon::setLocale('id');
    $p = $surat->snapshot_data_penduduk;
    $tanggalLahir = \Carbon\Carbon::parse($surat->suratKenalLahir->tanggal_lahir_dilaporkan);
    
    $alamatLengkap = sprintf(
        'Dusun %s RT %s RW %s Desa Rejoyoso Kecamatan Bantur Kabupaten Malang',
        $p['dusun'] ?? ($p['alamat'] ?? '-'),
        $p['rt'] ?? '000',
        $p['rw'] ?? '000'
    );
@endphp

<div class="indent-text">
    Yang bertanda tangan di bawah ini Kepala Desa Rejoyoso Kecamatan Bantur Kabupaten Malang, menerangkan bahwa pada :
</div>

<table class="table-biodata">
    <tr>
        <td class="col-label">Hari</td>
        <td class="col-separator">:</td>
        <td class="col-data" style="text-transform: uppercase;">{{ $tanggalLahir->translatedFormat('l') }}</td>
    </tr>
    <tr>
        <td class="col-label">Tanggal</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $tanggalLahir->translatedFormat('d-m-Y') }}</td>
    </tr>
    <tr>
        <td class="col-label">Di</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $surat->suratKenalLahir->tempat_lahir_dilaporkan ?? 'Malang' }}</td>
    </tr>
</table>

<div class="indent-text">
    Telah lahir seorang anak {{ $p['jenis_kelamin'] ?? 'Perempuan' }} bernama : 
</div>

<div class="nama-highlight">
    {{ $p['nama_lengkap'] ?? '-' }}
</div>

<div class="indent-text">
    Anak dari seorang ibu bernama :
</div>

<div class="nama-highlight">
    {{ $p['nama_ibu'] ?? '-' }}
</div>

<div class="indent-text">
    Alamat : {{ $alamatLengkap }}
</div>

<div class="indent-text">
    Dengan seorang ayah : 
</div>

<div class="nama-highlight">
    {{ $p['nama_ayah'] ?? '-' }}
</div>

<div class="indent-text" style="margin-top: 10px;">
    Demikian surat keterangan ini dibuat atas dasar yang sebenarnya agar dapat dipergunakan sebagaimana mestinya.
</div>
@endsection