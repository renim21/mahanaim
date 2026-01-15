@extends('jemaat.layout')

@section('title','Jadwal Ibadah')

@section('content')

<h2>Jadwal Ibadah</h2>


<table border="1" width="100%" cellpadding="6">
<tr style="background:#e3f2fd">
    <th>Nama Ibadah</th>
    <th>Tanggal</th>
    <th>Tempat</th>
    <th>Keterangan</th>
    <th>Sesi Ibadah</th>
</tr>

@foreach($jadwal as $item)
<tr>
    <td>{{ $item->nama_ibadah }}</td>
    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
    <td>{{ $item->tempat }}</td>
    <td>{{ $item->keterangan }}</td>
    <td>
        @foreach($item->sesi as $s)
            <div>• {{ $s->nama_sesi }} — {{ substr($s->jam_mulai,0,5) }} WIB</div>
        @endforeach
    </td>
</tr>
@endforeach
</table>

@endsection
