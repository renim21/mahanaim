@extends('layouts.app')

@section('content')
<div style="display:flex; min-height:100vh;">

    <!-- SIDEBAR -->
    <div style="width:220px; background:#0b4b8a; color:white; padding:20px;">
        <h3>MENU ADMIN</h3>
        <a href="/admin" style="color:white; display:block; margin:10px 0;">Dashboard</a>
        <a href="/admin/jemaat" style="color:white; display:block; margin:10px 0;">Data Jemaat</a>
        <a href="/admin/jadwal-ibadah" style="color:white; display:block; margin:10px 0;">Kelola Jadwal Ibadah</a>
        <a href="/admin/sesi" style="color:white; display:block; margin:10px 0;">Kelola Sesi & Kursi</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button style="margin-top:20px; width:100%;">Logout</button>
        </form>
    </div>

    <!-- KONTEN -->
    <div style="flex:1; padding:30px;">
        <h2>Data Jemaat</h2>

        <button onclick="bukaModal()">+ Tambah Jemaat</button>

        <table border="1" cellpadding="8" cellspacing="0" style="margin-top:15px; width:100%;">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach($jemaats as $j)
            <tr>
                <td>{{ $j->nama }}</td>
                <td>{{ $j->email }}</td>
                <td>{{ $j->status }}</td>
                <td>Edit</td>
            </tr>
            @endforeach
        </table>
    </div>
</div>

<!-- MODAL -->
<div id="modalTambahJemaat" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,.5);">
    <div style="background:white; width:300px; margin:100px auto; padding:20px;">
        <h3>Tambah Jemaat</h3>
        <form action="/admin/jemaat/store" method="POST">
            @csrf
            <input type="text" name="nama" placeholder="Nama" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <select name="status">
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select><br><br>
            <button type="submit">Simpan</button>
            <button type="button" onclick="tutupModal()">Batal</button>
        </form>
    </div>
</div>

<script>
function bukaMod
