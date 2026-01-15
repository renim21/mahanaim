<h2>Tambah Jadwal Ibadah</h2>

<form method="POST" action="/admin/jadwal-ibadah">
    @csrf
    <input name="nama_ibadah" placeholder="Nama Ibadah"><br><br>
    <input type="date" name="tanggal"><br><br>
    <input type="time" name="waktu"><br><br>
    <input name="tempat" placeholder="Tempat"><br><br>
    <textarea name="keterangan" placeholder="Keterangan"></textarea><br><br>
    <button>Simpan</button>
</form>
