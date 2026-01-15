@extends('admin.layout')

@section('title', 'Jadwal Ibadah')

@section('content')

<div style="margin-bottom:15px; text-align:right;">
    <a href="{{ route('admin.jadwal-ibadah.create') }}"
       style="background:#2563eb; color:white; padding:8px 14px; border-radius:6px; text-decoration:none;">
        + Tambah Jadwal
    </a>
</div>

<table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse;">
    <tr style="background:#e5e7eb; font-weight:bold;">
        <th>Nama Ibadah</th>
        <th>Tanggal</th>
        <th>Tempat</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>

    @foreach($jadwal as $item)
    <tr>
        <td>{{ $item->nama_ibadah }}</td>
        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
        <td>{{ $item->tempat }}</td>

        <td>
            @if($item->sesi->count())
                @foreach($item->sesi as $s)
                    {{ $s->nama_sesi }} ({{ $s->jam_mulai }})@if(!$loop->last) • @endif
                @endforeach
            @else
                -
            @endif
        </td>

        <td class="action">
            <a href="{{ route('admin.jadwal-ibadah.edit', $item->id) }}">Edit</a>

            <form action="{{ route('admin.jadwal-ibadah.destroy', $item->id) }}"
                  method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button style="background:none;border:none;color:red;cursor:pointer"
                        onclick="return confirm('Hapus jadwal ini?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
