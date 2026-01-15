@extends('admin.layout')

@section('content')
<h2>Tambah Jemaat</h2>

<form method="POST" action="{{ route('admin.jemaat.store') }}">
@csrf

<div>
    <label>Nama</label><br>
    <input name="nama" placeholder="Nama" required>
</div><br>

<div>
    <label>Jenis Kelamin</label><br>
    <select name="jenis_kelamin" required>
        <option value="">Jenis Kelamin</option>
        <option>Laki-laki</option>
        <option>Perempuan</option>
    </select>
</div><br>

<div>
    <label>Email</label><br>
    <input name="email" placeholder="Email" required>
</div><br>

<div>
    <label>No HP</label><br>
    <input name="no_hp" placeholder="No HP" required>
</div><br>

<div>
    <label>Alamat</label><br>
    <textarea name="alamat" placeholder="Alamat" required></textarea>
</div><br>

<div>
    <label>Tanggal Lahir</label><br>
    <input type="date" name="tanggal_lahir">
</div><br>

<div>
    <label>Status Pernikahan</label><br>
    <select name="status_pernikahan">
        <option>Belum Menikah</option>
        <option>Menikah</option>
    </select>
</div><br>

<div>
    <label>Tanggal Pernikahan</label><br>
    <input type="date" name="tanggal_pernikahan">
</div><br>

{{-- HANYA SAAT TAMBAH --}}
<div>
    <label>Pindah Dari (jemaat baru)</label><br>
    <input name="pindah_dari" placeholder="Contoh: HKBP Medan">
</div><br>

<button type="submit">Simpan</button>
</form>
@endsection
