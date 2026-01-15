<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kursi;
use App\Models\SesiIbadah;
use Illuminate\Http\Request;

class KursiController extends Controller
{
    public function index($sesi)
    {
        $sesi = SesiIbadah::findOrFail($sesi);
        $kursi = Kursi::where('sesi_ibadah_id', $sesi->id)->get();

        return view('admin.kursi.index', compact('sesi','kursi'));
    }

    public function generate(Request $request, $sesi)
    {
        $sesi = SesiIbadah::findOrFail($sesi);

        // hapus kursi lama kalau ada
        Kursi::where('sesi_ibadah_id', $sesi->id)->delete();

        for ($i = 1; $i <= $request->jumlah; $i++) {
            Kursi::create([
                'sesi_ibadah_id' => $sesi->id,
                'kode_kursi' => 'A'.$i,
                'status' => 'available'
            ]);
        }

        return back()->with('success','Kursi berhasil digenerate');
    }
}
