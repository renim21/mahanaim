@extends('admin.layout')

@section('content')
<h2>Edit Jemaat</h2>

<form method="POST" action="{{ route('admin.jemaat.update', $jemaat->id) }}">
@csrf
@method('PUT')

<div>
    <label>Nama</label><br>
    <input name="nama" value="{{ $jemaat->nama }}" required>
</div><br>

<div>
    <label>Email</label><br>
    <input name="email" value="{{ $jemaat->email }}" required>
</div><br>

<div>
    <label>No HP</label><br>
    <input name="no_hp" value="{{ $jemaat->no_hp }}" required>
</div><br>

<div>
    <label>Alamat</label><br>
    <textarea name="alamat" required>{{ $jemaat->alamat }}</textarea>
</div><br>

<div>
    <label>Tanggal Lahir</label><br>
    <input type="date" name="tanggal_lahir" value="{{ $jemaat->tanggal_lahir }}">
</div><br>

<div>
    <label>Status Pernikahan</label><br>
    <select name="status_pernikahan">
        <option {{ $jemaat->status_pernikahan=='Belum Menikah'?'selected':'' }}>Belum Menikah</option>
        <option {{ $jemaat->status_pernikahan=='Menikah'?'selected':'' }}>Menikah</option>
    </select>
</div><br>

<div>
    <label>Tanggal Pernikahan</label><br>
    <input type="date" name="tanggal_pernikahan" value="{{ $jemaat->tanggal_pernikahan }}">
</div><br>

{{-- HANYA SAAT EDIT --}}
<div>
    <label>Pindah Ke (jemaat pindah)</label><br>
    <input name="pindah_ke" value="{{ $jemaat->pindah_ke }}" placeholder="Contoh: HKBP Batam">
</div><br>

<button type="submit">Update</button>
</form>
@endsection
