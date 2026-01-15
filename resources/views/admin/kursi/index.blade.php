<h2>Kelola Kursi - {{ $sesi->nama_sesi }}</h2>

<p>
    Jadwal: <strong>{{ $sesi->jadwal->nama_ibadah }}</strong> <br>
    Jam: {{ $sesi->jam_mulai }} - {{ $sesi->jam_selesai }}
</p>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('admin.kursi.generate', $sesi->id) }}">
    @csrf
    <label>Jumlah Kursi:</label>
    <input type="number" name="jumlah" min="1" required>
    <button type="submit">Generate Kursi</button>
</form>

<hr>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Kode Kursi</th>
        <th>Status</th>
    </tr>

    @forelse($kursi as $i => $k)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $k->kode_kursi }}</td>
            <td>{{ ucfirst($k->status) }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="3" align="center">Belum ada kursi</td>
        </tr>
    @endforelse
</table>

<br>
<a href="{{ route('admin.sesi.index', $sesi->jadwal_ibadah_id) }}">
    ← Kembali ke Kelola Sesi
</a>
