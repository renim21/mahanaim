<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jemaat;
use App\Models\JadwalIbadah;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JemaatController extends Controller
{
    // ================== ADMIN AREA ==================

    public function index(Request $request)
    {
        $search = $request->search;

        $jemaats = Jemaat::when($search, function ($query, $search) {
            $query->where('nama','like',"%$search%")
                  ->orWhere('email','like',"%$search%");
        })->orderBy('nama')->get();

        return view('admin.jemaat.index', compact('jemaats','search'));
    }

    public function create()
    {
        return view('admin.jemaat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required',
            'email'=>'required|email',
            'jenis_kelamin'=>'required',
            'no_hp'=>'required',
            'alamat'=>'required',
            'status_pernikahan'=>'required'
        ]);

        Jemaat::create($request->only([
            'nama','email','jenis_kelamin','no_hp','alamat',
            'tanggal_lahir','status_pernikahan','tanggal_pernikahan',
            'pindah_dari','pindah_ke'
        ]));

        return redirect()->route('admin.jemaat.index')
            ->with('success','Jemaat berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jemaat = Jemaat::findOrFail($id);
        return view('admin.jemaat.edit', compact('jemaat'));
    }

    public function update(Request $request, $id)
    {
        $jemaat = Jemaat::findOrFail($id);

        $jemaat->update($request->only([
            'nama','email','jenis_kelamin','no_hp','alamat',
            'tanggal_lahir','status_pernikahan','tanggal_pernikahan',
            'pindah_dari','pindah_ke'
        ]));

        return redirect()->route('admin.jemaat.index')
            ->with('success','Data jemaat berhasil diperbarui');
    }

    public function destroy($id)
    {
        Jemaat::destroy($id);
        return back()->with('success','Data jemaat berhasil dihapus');
    }

    // ================== JEMAAT AREA ==================

    public function dashboard()
    {
        return view('jemaat.dashboard');
    }

    public function jadwal()
    {
        $jadwal = JadwalIbadah::with('sesi')->orderBy('tanggal')->get();
        return view('jemaat.jadwal', compact('jadwal'));
    }

    public function pengumuman()
    {
        $today = Carbon::today();
        $start = $today->copy()->subDays(7);

        $ulangTahun = Jemaat::whereNotNull('tanggal_lahir')
            ->whereRaw("DATE_FORMAT(tanggal_lahir,'%m-%d') BETWEEN ? AND ?",[
                $start->format('m-d'), $today->format('m-d')
            ])->get();

        $ulangTahunPernikahan = Jemaat::whereNotNull('tanggal_pernikahan')
            ->whereRaw("DATE_FORMAT(tanggal_pernikahan,'%m-%d') BETWEEN ? AND ?",[
                $start->format('m-d'), $today->format('m-d')
            ])->get();

        $jemaatBaru   = Jemaat::whereNotNull('pindah_dari')->get();
        $jemaatPindah = Jemaat::whereNotNull('pindah_ke')->get();

        $manual = Pengumuman::latest()->get();

        return view('jemaat.pengumuman', compact(
            'ulangTahun','ulangTahunPernikahan',
            'jemaatBaru','jemaatPindah','manual'
        ));
    }
}
