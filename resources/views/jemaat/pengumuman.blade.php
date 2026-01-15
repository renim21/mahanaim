@extends('jemaat.layout')

@section('title','Pengumuman')

@section('content')

<h2 style="margin-bottom:15px;">Pengumuman Jemaat</h2>
<h3>Ulang Tahun</h3>
@if($ulangTahun->count())
<table class="tbl">
    <tr>
        <th>No</th><th>Nama</th><th>Jenis Kelamin</th><th>Tanggal Lahir</th><th>Umur</th>
    </tr>
    @foreach($ulangTahun as $i => $j)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $j->nama }}</td>
        <td>{{ $j->jenis_kelamin }}</td>
        <td>{{ \Carbon\Carbon::parse($j->tanggal_lahir)->format('d-m-Y') }}</td>
        <td>{{ \Carbon\Carbon::parse($j->tanggal_lahir)->age }} tahun</td>
    </tr>
    @endforeach
</table>
@else
<p>Tidak ada ulang tahun minggu ini.</p>
@endif
<br>
<h3>Ulang Tahun Pernikahan</h3>
@if($ulangTahunPernikahan->count())
<table class="tbl">
    <tr>
        <th>No</th><th>Nama</th><th>Tanggal Pernikahan</th><th>Usia Pernikahan</th>
    </tr>
    @foreach($ulangTahunPernikahan as $i => $j)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $j->nama }}</td>
        <td>{{ \Carbon\Carbon::parse($j->tanggal_pernikahan)->format('d-m-Y') }}</td>
        <td>{{ \Carbon\Carbon::parse($j->tanggal_pernikahan)->age }} tahun</td>
    </tr>
    @endforeach
</table>
@else
<p>Tidak ada ulang tahun pernikahan minggu ini.</p>
@endif
<br>
<h3>Daftar Anggota Jemaat Baru</h3>
@if($jemaatBaru->count())
<table class="tbl">
    <tr>
        <th>No</th><th>Nama</th><th>Alamat</th><th>Pindah Dari</th>
    </tr>
    @foreach($jemaatBaru as $i => $j)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $j->nama }}</td>
        <td>{{ $j->alamat }}</td>
        <td>{{ $j->pindah_dari }}</td>
    </tr>
    @endforeach
</table>
@else
<p>Tidak ada jemaat baru minggu ini.</p>
@endif
<br>
<h3>Daftar Anggota Jemaat Pindah</h3>
@if($jemaatPindah->count())
<table class="tbl">
    <tr>
        <th>No</th><th>Nama</th><th>Alamat</th><th>Pindah Ke</th>
    </tr>
    @foreach($jemaatPindah as $i => $j)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $j->nama }}</td>
        <td>{{ $j->alamat }}</td>
        <td>{{ $j->pindah_ke }}</td>
    </tr>
    @endforeach
</table>
@else
<p>Tidak ada jemaat pindah minggu ini.</p>
@endif
<br>
@if($manual->count())
@foreach($manual as $m)
<div class="box">
    <strong>{{ $m->judul }}</strong><br>
    {{ $m->isi }}
</div>
@endforeach
@else
<p>Tidak ada pengumuman.</p>
@endif
<style>
.tbl{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:8px;
}
.tbl th, .tbl td{
    border:1px solid #ccc;
    padding:8px;
}
.tbl th{ background:#e5e7eb; }
.box{
    background:white;
    padding:12px;
    border-radius:8px;
    margin-bottom:10px;
}
</style>

@endsection
