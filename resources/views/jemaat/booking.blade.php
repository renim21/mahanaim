@extends('jemaat.layout')

@section('title','Booking Kursi')

@section('content')

<h2 style="margin-bottom:15px;">Booking Kursi - {{ $sesi->nama_sesi }}</h2>

<form action="{{ route('jemaat.booking.store') }}" method="POST">
@csrf
<input type="hidden" name="sesi_ibadah_id" value="{{ $sesi->id }}">

<div style="text-align:center;background:#0f172a;color:white;padding:12px;border-radius:8px;margin-bottom:20px;font-weight:bold;">
    ALTAR
</div>

@foreach($kursis as $blok => $daftar)

<div style="margin-bottom:30px;">

    <div style="font-weight:bold;margin-bottom:8px;">
        {{ $blok }}1–100
    </div>

    <div style="display:grid;grid-template-columns:repeat(10,1fr);gap:8px;">
        @foreach($daftar as $kursi)
            <label style="
                padding:10px;
                border-radius:6px;
                text-align:center;
                cursor:pointer;
                font-size:12px;
                background:{{ $kursi->status == 'available' ? '#22c55e' : '#ef4444' }};
                color:white;
            ">
                <input type="checkbox"
                       name="kursi_id[]"
                       value="{{ $kursi->id }}"
                       style="display:none"
                       {{ $kursi->status != 'available' ? 'disabled' : '' }}>
                {{ $kursi->kode_kursi }}
            </label>
        @endforeach
    </div>

</div>

@endforeach

<div style="margin-top:20px;">
    <button type="submit" style="padding:10px 25px;background:#0ea5e9;border:none;color:white;border-radius:8px;">
        Booking Sekarang
    </button>
</div>

</form>

@endsection
