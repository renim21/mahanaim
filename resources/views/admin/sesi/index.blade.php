@extends('admin.layout')

@section('title', 'Sesi Ibadah')

@section('content')

<a href="{{ route('admin.jadwal-ibadah.index') }}">← </a>

@if(session('success'))
    <div style="margin:12px 0; padding:10px; background:#dcfce7; color:#166534; border-left:5px solid #22c55e;">
        {{ session('success') }}
    </div>
@endif

<div style="margin:15px 0; padding:10px; background:#eef6ff; border-left:5px solid #2563eb;">
    <strong>{{ $labelIbadah }}</strong><br>
    <span>Sesi: {{ $jamSesi ?: 'Belum ada sesi dipilih' }}</span>
</div>

<form method="POST" action="{{ route('admin.sesi.store', $jadwal->id) }}">
@csrf

<h3>Pilih Sesi:</h3>

@foreach($listSesi as $sesi)
@php [$nama, $jam] = explode('|', $sesi); @endphp

<label style="display:block;margin-bottom:6px">
    <input type="checkbox" name="sesi[]" value="{{ $sesi }}"
        {{ in_array($nama.'|'.$jam, $sesiTerpilih) ? 'checked' : '' }}>
    {{ $nama }} — {{ $jam }}
</label>
@endforeach

<button class="logout-btn" style="background:#2563eb;margin-top:15px">
    Simpan Sesi
</button>

</form>

@endsection
