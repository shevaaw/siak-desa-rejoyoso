@extends('pdf.layout')

@section('judul_surat', 'SURAT PENGANTAR KEHILANGAN')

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
        'Dusun %s RT %s RW %s Desa Rejoyoso Kec Bantur Kab Malang',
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
        <td class="col-label">N a m a</td>
        <td class="col-separator">:</td>
        <td class="col-data"><strong>{{ $p['nama_lengkap'] ?? '-' }}</strong></td>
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
    Atas nama tersebut diatas datang ke Balai Desa Rejoyoso untuk menerangkan bahwa telah kehilangan :
</div>

@php
    $dokumenHilang = $surat->dataKehilangan->referensiJenisDokumenHilang->nama_dokumen ?? 'KTP';
    $tanggalHilang = \Carbon\Carbon::parse($surat->dataKehilangan->tanggal_kehilangan);
@endphp

<div style="margin-top: 8px; margin-bottom: 8px; text-indent: 30px;">
    <strong>{{ $dokumenHilang }} An {{ $p['nama_lengkap'] ?? '-' }}</strong><br>
    <span style="padding-left: 30px;">NIK KTP : {{ $surat->dataKehilangan->nik_dokumen ?? ($p['nik'] ?? '-') }}</span>
</div>

<div class="indent-text">
    Telah hilang pada hari <strong>{{ $tanggalHilang->translatedFormat('l') }}</strong> 
    Tanggal <strong>{{ $tanggalHilang->translatedFormat('d-m-Y') }}</strong> 
    Di {{ $surat->dataKehilangan->lokasi_kehilangan ?? 'Perjalanan' }}, sampai surat ini dikeluarkan identitas tersebut belum ditemukan.
</div>

<div class="indent-text" style="margin-top: 10px;">
    Demikian keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.
</div>
@endsection

@section('tanda_tangan_kiri')
    PEMOHON
    
    <div class="ttd-space"></div>
    
    <span class="ttd-nama">{{ $p['nama_lengkap'] ?? '-' }}</span>
@endsection