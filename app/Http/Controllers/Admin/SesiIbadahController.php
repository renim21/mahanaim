<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalIbadah;
use App\Models\SesiIbadah;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SesiIbadahController extends Controller
{
    public function index($jadwal)
    {
        $jadwal = JadwalIbadah::findOrFail($jadwal);

        $listSesi = [
            'Sesi 1|06:00',
            'Sesi 2|08:00',
            'Sesi 3|10:30',
            'Sesi 4|17:00',
            'Sesi 5|19:00',
        ];

        $sesiIbadah = SesiIbadah::where('jadwal_ibadah_id', $jadwal->id)
            ->orderBy('jam_mulai')
            ->get();

        $sesiTerpilih = $sesiIbadah
            ->map(fn($s) => $s->nama_sesi . '|' . substr($s->jam_mulai, 0, 5))
            ->toArray();

        $jamSesi = $sesiIbadah->pluck('jam_mulai')
            ->map(fn($j) => substr($j, 0, 5))
            ->implode(', ');

        $labelIbadah = $jadwal->tanggal
            ? $jadwal->nama_ibadah . ' — ' . Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y')
            : $jadwal->nama_ibadah;

        return view('admin.sesi.index', compact(
            'jadwal',
            'listSesi',
            'sesiTerpilih',
            'jamSesi',
            'labelIbadah'
        ));
    }

    public function store(Request $request, $jadwal)
    {
        $jadwal = JadwalIbadah::findOrFail($jadwal);

        // reset sesi lama
        SesiIbadah::where('jadwal_ibadah_id', $jadwal->id)->delete();

        foreach ($request->sesi ?? [] as $row) {
            [$nama, $jam] = explode('|', $row);

            SesiIbadah::create([
                'jadwal_ibadah_id' => $jadwal->id,
                'nama_sesi'       => $nama,
                'jam_mulai'       => $jam,
            ]);
        }

        return redirect()->back()->with('success', 'Sesi ibadah berhasil disimpan');
    }
}
