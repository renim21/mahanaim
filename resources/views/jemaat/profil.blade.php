@extends('jemaat.layout')

@section('title','Profil Jemaat')

@section('content')

<h2>Profil Jemaat</h2>

<hr>

<p><b>Nama:</b> {{ auth()->user()->name }}</p>
<p><b>Email:</b> {{ auth()->user()->email }}</p>

@if($jemaat)
    <p><b>Status Keanggotaan:</b> <span style="color:green">Terdaftar</span></p>

    <table border="1" cellpadding="6" width="100%">
        <tr><td>No Anggota</td><td>{{ $jemaat->no_anggota }}</td></tr>
        <tr><td>Wijk</td><td>{{ $jemaat->wijk }}</td></tr>
        <tr><td>Keluarga</td><td>{{ $jemaat->keluarga }}</td></tr>
        <tr><td>Status Pernikahan</td><td>{{ $jemaat->status_pernikahan }}</td></tr>
        <tr><td>Alamat</td><td>{{ $jemaat->alamat }}</td></tr>
        <tr><td>No HP</td><td>{{ $jemaat->no_hp }}</td></tr>
    </table>
@else
    <p style="color:red"><b>Status Keanggotaan: Belum Terdaftar</b></p>
    <p>Silakan hubungi sekretariat gereja untuk proses pendaftaran.</p>
@endif

@endsection
