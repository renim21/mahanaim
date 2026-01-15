@extends('jemaat.layout')

@section('title','Booking Kursi')

@section('content')

<h2>Booking Kursi Ibadah</h2>

<h2>Jadwal Ibadah</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>Nama Ibadah</th>
        <th>Tanggal</th>
        <th>Waktu</th>
        <th>Aksi</th>
    </tr>

    @foreach($sesi as $item)
    <tr>
        <td>{{ $item->jadwal->nama_ibadah ?? '-' }}</td>
        <td>{{ $item->jadwal->tanggal ?? '-' }}</td>
        <td>{{ $item->waktu }}</td>
        <td>
            <a href="{{ route('jemaat.booking', $item->id) }}">
                Pilih Kursi
            </a>
        </td>
    </tr>
    @endforeach
</table>

@endsection
