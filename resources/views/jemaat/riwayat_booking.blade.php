@extends('jemaat.layout')

@section('title','Riwayat Booking')

@section('content')

<h2>Riwayat Booking Kursi</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>No</th>
    <th>Kode Booking</th>
    <th>Sesi</th>
    <th>Kursi</th>
    <th>Status</th>
</tr>

@forelse($bookings as $no => $b)
<tr>
    <td>{{ $no + 1 }}</td>
    <td>{{ $b->kode_booking }}</td>
    <td>{{ $b->sesiIbadah->nama_sesi }}</td>
    <td>{{ $b->kursi->kode_kursi }}</td>
    <td>{{ ucfirst($b->status) }}</td>
</tr>
@empty
<tr>
    <td colspan="5" style="text-align:center;">Belum ada booking</td>
</tr>
@endforelse

</table>

@endsection
