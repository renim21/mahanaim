<h2>Edit Jadwal Ibadah</h2>

<div style="margin-bottom:10px;">
    <a href="{{ route('admin.sesi.index', ['jadwal' => $jadwal->id]) }}"
       style="padding:6px 12px; background:#16a34a; color:white; border-radius:6px; text-decoration:none;">
        Kelola Sesi Ibadah
    </a>
</div>

<form action="{{ route('admin.jadwal-ibadah.update', $jadwal->id) }}" method="POST">

@csrf
@method('PUT')

<input type="text" name="nama_ibadah" value="{{ $jadwal->nama_ibadah }}"><br><br>
<input type="date" name="tanggal" value="{{ $jadwal->tanggal }}"><br><br>
<input type="text" name="tempat" value="{{ $jadwal->tempat }}"><br><br>
<textarea name="keterangan">{{ $jadwal->keterangan }}</textarea><br><br>

<button type="submit">Update</button>
</form>
