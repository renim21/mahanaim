@extends('admin.layout')

@section('content')

<h2>Jemaat HKBP Mahanaim</h2>
<form method="GET" action="{{ route('admin.jemaat.index') }}" style="margin:12px 0;">
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Cari nama atau email..."
           style="padding:6px 10px; border:1px solid #ccc; border-radius:6px; width:220px;">

    <button type="submit"
            style="padding:6px 14px; background:#2563eb; color:white; border:none; border-radius:6px;">
        Cari
    </button>
</form>


<div style="margin-bottom:12px;">
    <a href="{{ route('admin.jemaat.create') }}"
       style="padding:8px 14px; background:#2563eb; color:white; border-radius:6px; text-decoration:none;">
        + Tambah Jemaat
    </a>
</div>

<table width="100%" cellpadding="8" cellspacing="0" border="1" style="border-collapse: collapse;">
    <thead style="background:#e5e7eb; font-weight:bold;">
        <tr>
            <td>No</td>
            <td>Nama</td>
            <td>Jenis Kelamin</td>
            <td>No HP</td>
            <td>Alamat</td>
            <td>Tgl Lahir</td>
            <td>Status Pernikahan</td>
            <td>Email</td>
            <td>Aksi</td>
        </tr>
    </thead>

    <tbody>
    @foreach($jemaats as $i => $j)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $j->nama }}</td>
            <td>{{ $j->jenis_kelamin }}</td>
            <td>{{ $j->no_hp ?? '-' }}</td>
            <td>{{ $j->alamat ?? '-' }}</td>
            <td>{{ $j->tanggal_lahir }}</td>
            <td>{{ $j->status_pernikahan }}</td>
            <td>{{ $j->email }}</td>

            <td style="text-align:center; white-space:nowrap;">
                <a href="{{ route('admin.jemaat.edit', $j->id) }}"
                   title="Edit"
                   style="text-decoration:none; font-size:18px; margin-right:6px;">
                    ✏️
                </a>

                <form action="{{ route('admin.jemaat.destroy', $j->id) }}"
                      method="POST"
                      style="display:inline"
                      onsubmit="return confirm('Yakin hapus data jemaat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            title="Hapus"
                            style="border:none; background:none; font-size:18px; cursor:pointer;">
                        🗑️
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection
