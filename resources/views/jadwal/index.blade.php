<h2>Daftar Jadwal Ibadah</h2>

<a href="/admin/jadwal-ibadah/create">Tambah Jadwal</a>

<ul>
@foreach($jadwals as $jadwal)
    <li>
        {{ $jadwal->nama_ibadah }} |
        {{ $jadwal->tanggal }} |
        {{ $jadwal->waktu }} |
        {{ $jadwal->tempat }}
    </li>
@endforeach
</ul>
