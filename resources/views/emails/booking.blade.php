<h2>Konfirmasi Booking Kursi Ibadah</h2>

<p>Shalom {{ $booking->user->name }},</p>

<p>Booking kursi Anda telah berhasil diproses dengan detail berikut:</p>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <td><b>Ibadah</b></td>
    <td>{{ $booking->sesiIbadah->jadwal->nama_ibadah }}</td>
</tr>
<tr>
    <td><b>Tanggal</b></td>
    <td>{{ $booking->sesiIbadah->jadwal->tanggal }}</td>
</tr>
<tr>
    <td><b>Sesi</b></td>
    <td>{{ $booking->sesiIbadah->nama_sesi }}</td>
</tr>
<tr>
    <td><b>Kursi</b></td>
    <td>{{ $booking->kursi->kode_kursi }}</td>
</tr>
<tr>
    <td><b>Status</b></td>
    <td>{{ strtoupper($booking->status) }}</td>
</tr>
</table>

<p>Terima kasih telah melakukan booking. Tuhan memberkati 🙏</p>
