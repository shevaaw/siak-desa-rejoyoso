@extends('pdf.layout')

@section('judul_surat', 'SURAT KETERANGAN USAHA')

@section('content')
<style>
    .table-biodata {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        margin-bottom: 12px;
    }
    .table-biodata td {
        vertical-align: top;
        padding: 3px 0;
    }
    .col-label { width: 25%; }
    .col-separator { width: 3%; text-align: center; }
    .col-data { width: 72%; }
    .indent-text { text-indent: 30px; margin: 8px 0; }
</style>

@php
    \Carbon\Carbon::setLocale('id');
    $p = $surat->snapshot_data_penduduk;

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
        <td class="col-data"><strong>{{ $p['nama_lengkap'] ?? '-' }}</strong></td>
    </tr>
    <tr>
        <td class="col-label">NIK</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $p['nik'] ?? '-' }}</td>
    </tr>
    <tr>
        <td class="col-label">Tempat, Tgl Lahir</td>
        <td class="col-separator">:</td>
        <td class="col-data">
            {{ $p['tempat_lahir'] ?? '-' }}, 
            {{ isset($p['tanggal_lahir']) ? \Carbon\Carbon::parse($p['tanggal_lahir'])->translatedFormat('d-m-Y') : '-' }}
        </td>
    </tr>
    <tr>
        <td class="col-label">Agama</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $p['agama'] ?? '-' }}</td>
    </tr>
    <tr>
        <td class="col-label">Status Kawin</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $p['status_perkawinan'] ?? '-' }}</td>
    </tr>
    <tr>
        <td class="col-label">Pekerjaan</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $p['pekerjaan'] ?? '-' }}</td>
    </tr>
    <tr>
        <td class="col-label">Alamat</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $alamatLengkap }}</td>
    </tr>
</table>

<div class="indent-text">
    Bahwa nama orang tersebut di atas benar-benar penduduk Desa Rejoyoso Kecamatan Bantur Kabupaten Malang. Berdasarkan pengamatan kami bahwa nama tersebut diatas adalah benar-benar memiliki usaha :
</div>

<table class="table-biodata" style="margin-top: 8px;">
    <tr>
        <td class="col-label">Jenis Usaha</td>
        <td class="col-separator">:</td>
        <td class="col-data"><strong>{{ $surat->dataUsaha->jenis_usaha ?? '-' }}</strong></td>
    </tr>
    <tr>
        <td class="col-label">Alamat Usaha</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $surat->dataUsaha->alamat_usaha ?? $alamatLengkap }}</td>
    </tr>
</table>

<div class="indent-text" style="margin-top: 10px;">
    Demikian keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.
</div>
@endsection