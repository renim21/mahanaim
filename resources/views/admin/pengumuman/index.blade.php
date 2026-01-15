@extends('admin.layout')

@section('title','Kelola Pengumuman')

@section('content')



<form method="POST" action="{{ route('admin.pengumuman.store') }}">
@csrf

<input name="judul"
       placeholder="Judul"
       required
       style="width:100%;padding:8px;margin-bottom:10px">

<textarea name="isi"
          placeholder="Isi pengumuman"
          style="width:100%;height:120px;padding:8px;margin-bottom:10px"></textarea>

<button style="background:#2563eb;color:white;padding:8px 16px;border:none;border-radius:6px">
    Simpan Pengumuman
</button>
</form>

<hr style="margin:20px 0">

<div>
@foreach($data as $p)
    <div style="
        background:white;
        padding:14px;
        border-radius:8px;
        margin-bottom:12px;
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
    ">

        <div>
            <strong>{{ $p->judul }}</strong>
            <p style="margin-top:6px">{{ $p->isi }}</p>
        </div>

        <form method="POST"
              action="{{ route('admin.pengumuman.destroy', $p->id) }}"
              onsubmit="return confirm('Hapus pengumuman ini?')">
            @csrf
            @method('DELETE')
            <button style="
                background:#ef4444;
                color:white;
                border:none;
                padding:6px 10px;
                border-radius:6px;
                cursor:pointer
            ">
                Hapus
            </button>
        </form>

    </div>
@endforeach
</div>

@endsection
