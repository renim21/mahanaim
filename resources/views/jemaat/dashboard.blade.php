@extends('jemaat.layout')


@section('title','Dashboard')

@section('content')

{{-- HEADER ATAS --}}
<div style="
    background:#2fd3c5;
    color:black;
    text-align:center;
    padding:12px 10px;
    border-radius:8px;
    margin-bottom:6px;
">
    <div style="font-weight:bold;">DISTRIK XX KEPULAUANAN RIAU</div>
    <div style="font-weight:bold;">RESORT MAHANAIM</div>
    <div style="font-weight:bold;">HKBP MAHANAIM-BATAM</div>

    <div style="margin-top:6px; font-size:13px;">
        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
    </div>
</div>

<div style="
    background:#ffffff;
    text-align:center;
    font-weight:bold;
    padding:6px;
    border-radius:6px;
    margin-bottom:15px;
">
    "TAHUN TRANSFORMASI HKBP"
</div>

{{-- ISI DASHBOARD --}}
<div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:20px">

{{-- KOLOM 1 --}}
<div class="card">
    <h3 style="color:#0d47a1">Sesi Ibadah Gereja  Mahanaim</h3>
    <ul>
        <li>Sesi 1 – 06:00 WIB</li>
        <li>Sesi 2 – 08:00 WIB</li>
        <li>Sesi 3 – 10:30 WIB</li>
        <li>Sesi 4 – 17:00 WIB</li>
        <li>Sesi 5 – 19:00 WIB</li>
    </ul>
</div>

{{-- KOLOM 2 --}}
<div class="card">
    <h3 style="color:#0d47a1">Koor Gereja Mahanaim</h3>

    <strong>Koor Naposo</strong>
    <ul>
        <li>Dxaudi</li>
        <li>Judika</li>
        <li>Rogate</li>
        <li>Ekklesia</li>
        <li>Mahanaim</li>
        <li>Solagratia</li>
    </ul>

    <strong>Koor Ina</strong>
    <ul>
        <li>Mahanaim</li>
        <li>Eirene</li>
        <li>Solagratia</li>
        <li>Ester</li>
    </ul>

    <strong>Koor Ama</strong>
    <ul>
        <li>Getsemane</li>
        <li>Metanoia</li>
        <li>Mahanaim</li>
        <li>Invocavit</li>
    </ul>
</div>

{{-- KOLOM 3 --}}
<div class="card">
    <h3 style="color:#0d47a1">Himbauan</h3>
    <p>Mohon menjaga ketertiban selama ibadah berlangsung dan mematikan handphone.</p>
</div>

</div>

@endsection
