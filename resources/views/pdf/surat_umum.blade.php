@extends('pdf.layout')

@section('judul_surat', 'SURAT KETERANGAN DOMISILI')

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
    Yang bertanda tangan di bawah ini Kepala Desa Rejoyoso Kecamatan Bantur Kabupaten Malang, menerangkan kepada penduduk :
</div>

<table class="table-biodata">
    <tr>
        <td class="col-label">N a m a</td>
        <td class="col-separator">:</td>
        <td class="col-data"><strong>{{ $p['nama_lengkap'] ?? ($p['nama'] ?? '-') }}</strong></td>
    </tr>
    <tr>
        <td class="col-label">Jenis Kelamin</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $p['jenis_kelamin'] ?? '-' }}</td>
    </tr>
    <tr>
        <td class="col-label">Tempat tgl lahir</td>
        <td class="col-separator">:</td>
        <td class="col-data">
            {{ $p['tempat_lahir'] ?? '-' }}, 
            {{ isset($p['tanggal_lahir']) ? \Carbon\Carbon::parse($p['tanggal_lahir'])->translatedFormat('d-m-Y') : '-' }}
        </td>
    </tr>
    <tr>
        <td class="col-label">Kebangsaan</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $p['kewarganegaraan'] ?? 'Indonesia' }}</td>
    </tr>
    <tr>
        <td class="col-label">Agama</td>
        <td class="col-separator">:</td>
        <td class="col-data">{{ $p['agama'] ?? '-' }}</td>
    </tr>
    <tr>
        <td class="col-label">Status</td>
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
    Bahwa Orang tersebut diatas Benar-Benar penduduk Desa Rejoyoso Kecamatan Bantur Kabupaten Malang dan orang tersebut Berdomisili di : {{ $alamatLengkap }}.
</div>

<div class="indent-text" style="margin-top: 10px;">
    Demikian keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.
</div>
@endsection