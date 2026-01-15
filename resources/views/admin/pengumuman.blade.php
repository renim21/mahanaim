@extends('admin.layout')

@section('content')
<h2>Kelola Pengumuman</h2>

@if(session('success'))
    <div style="background:#dcfce7;padding:10px;border-radius:6px;margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

<form action="{{ url('/admin/pengumuman') }}" method="POST">
@csrf

<div style="margin-bottom:10px;">
    <input type="text" name="judul" placeholder="Judul Pengumuman" required
           style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;">
</div>

<div style="margin-bottom:10px;">
    <textarea name="isi" rows="5" placeholder="Isi pengumuman" required
              style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;"></textarea>
</div>

<button type="submit" style="background:#2563eb;color:white;padding:8px 14px;border-radius:6px;">
    Simpan Pengumuman
</button>
</form>

<hr style="margin:20px 0">

<h3>Daftar Pengumuman</h3>

@forelse($manual ?? [] as $p)
    <div style="background:white;padding:10px;border-radius:6px;margin-bottom:8px;box-shadow:0 2px 4px rgba(0,0,0,.1)">
        <strong>{{ $p->judul }}</strong>
        <div style="font-size:13px;color:#555">{{ $p->created_at->format('d M Y') }}</div>
    </div>
@empty
    <p style="color:#888">Belum ada pengumuman.</p>
@endforelse

@endsection
