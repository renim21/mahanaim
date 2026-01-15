<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kursi;
use App\Models\SesiIbadah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // ================= LIST SESI =================
    public function listSesi()
    {
        $sesi = SesiIbadah::with('jadwal')
            ->join('jadwal_ibadah','sesi_ibadahs.jadwal_ibadah_id','=','jadwal_ibadah.id')
            ->orderBy('jadwal_ibadah.tanggal')
            ->select('sesi_ibadahs.*')
            ->get();

        return view('jemaat.booking_list', compact('sesi'));
    }

    // ================= PILIH KURSI =================
    public function index($sesiId)
    {
        $sesi = SesiIbadah::findOrFail($sesiId);

        $kursi = Kursi::where('sesi_ibadah_id', $sesiId)
            ->orderBy('kode_kursi')
            ->get();

        $kursis = $kursi->groupBy(function ($item) {
            return substr($item->kode_kursi, 0, 1); // A, B, C, D
        });

        return view('jemaat.booking', compact('sesi','kursis'));
    }

    // ================= SIMPAN BOOKING =================
    public function store(Request $request)
    {
        $request->validate([
            'sesi_ibadah_id' => 'required',
            'kursi_id' => 'required|array|min:1'
        ]);

        foreach ($request->kursi_id as $kursiId) {

            Booking::create([
                'kode_booking'    => 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id'        => auth()->id(),
                'sesi_ibadah_id' => $request->sesi_ibadah_id,
                'kursi_id'       => $kursiId,
                'status'         => 'confirmed',
            ]);

            Kursi::where('id', $kursiId)->update([
                'status' => 'booked'
            ]);
        }

        return redirect()->route('jemaat.booking.riwayat')
            ->with('success','Booking berhasil disimpan!');
    }

    // ================= RIWAYAT BOOKING =================
    public function riwayat()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['kursi','sesiIbadah'])
            ->latest()
            ->get();

        return view('jemaat.riwayat_booking', compact('bookings'));
    }
}
