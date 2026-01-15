@extends('admin.layout')

@section('title', 'Tambah Jadwal Ibadah')

@section('content')



<form method="POST" action="{{ route('admin.jadwal-ibadah.store') }}">
@csrf

<label>Nama Ibadah</label><br>
<input type="text" name="nama_ibadah" required><br><br>

<label>Tanggal</label><br>
<input type="date" name="tanggal" required><br><br>

<label>Tempat</label><br>
<input type="text" name="tempat" required><br><br>

<label>Keterangan</label><br>
<textarea name="keterangan"></textarea><br><br>

<hr>

<h3>Pilih Sesi Ibadah</h3>

@php
$listSesi = ['06:00', '08:00', '10:30', '17:00', '19:00'];
@endphp

@foreach($listSesi as $jam)
    <label style="display:block;margin-bottom:6px">
        <input type="checkbox" name="sesi[]" value="{{ $jam }}">
        {{ $jam }}
    </label>
@endforeach

<br>
<button type="submit">Simpan Jadwal & Sesi</button>

</form>

@endsection
