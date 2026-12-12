@extends('pdf.layout')

@section('judul_surat', 'SURAT KETERANGAN KEMATIAN')

@section('content')
<style>
    .table-biodata {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        margin-bottom: 15px;
    }
    .table-biodata td {
        vertical-align: top;
        padding: 3px 0;
    }
    .col-label { width: 25%; }
    .col-separator { width: 3%; text-align: center; }
    .col-data { width: 72%; }
    .indent-text { text-indent: 30px; }
</style>

@php
    \Carbon\Carbon::setLocale('id');
    $p = $surat->snapshot_data_penduduk;
    
    $tanggalKematian = \Carbon\Carbon::parse($surat->dataKematian->tanggal_kematian);
    $tanggalLahir = isset($p['tanggal_lahir']) ? \Carbon\Carbon::parse($p['tanggal_lahir']) : null;
    
    $umur = '-';
    if ($tanggalLahir) {
        $umur = $tanggalLahir->diffInYears($tanggalKematian) . ' Thn';
    }

    $alamatLengkap = sprintf(
        'Dusun %s RT %s RW %s Desa Rejoyoso Kecamatan Bantur Kabupaten Malang',
        $p['dusun'] ?? ($p['alamat'] ?? '-'),
        $p['rt'] ?? '000',
        $p['rw'] ?? '000'
    );
@endphp

<div class="indent-text">
    Yang bertanda tangan di bawah ini Kepala Desa Rejoyoso Kecamatan Bantur Kabupaten Malang, menerangkan bahwa :
</div>

<table class="table-biodata">
    <tr>
        <td class="col-label">Nama</td>
        <td class="col-separator">:</td>
        <td class="col-data"><strong>{{ strtoupper($p['nama_lengkap'] ?? '-') }}</strong></td>
    </tr>
    <tr>
        <td class="col-label">Kelamin</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $p['jenis_kelamin'] ?? '-' }}</td>
    </tr>
    <tr>
        <td class="col-label">Umur</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $umur }}</td>
    </tr>
    <tr>
        <td class="col-label">Alamat</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $alamatLengkap }}</td>
    </tr>
</table>

<div style="margin-top: 15px; margin-bottom: 5px;">
    Telah meninggal dunia pada :
</div>

<table class="table-biodata">
    <tr>
        <td class="col-label">Hari</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $tanggalKematian->translatedFormat('l') }}</td>
    </tr>
    <tr>
        <td class="col-label">Tanggal</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $tanggalKematian->translatedFormat('d-m-Y') }}</td>
    </tr>
    <tr>
        <td class="col-label">Dikarenakan</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $surat->dataKematian->penyebab_kematian ?? 'Sakit' }}</td>
    </tr>
</table>

<div class="indent-text" style="margin-top: 15px;">
    Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.
</div>
@endsection