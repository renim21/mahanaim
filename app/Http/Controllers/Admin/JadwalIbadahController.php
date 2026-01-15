<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalIbadah;
use Illuminate\Http\Request;

class JadwalIbadahController extends Controller
{
    public function index()
    {
        $jadwal = JadwalIbadah::orderBy('tanggal')->get();
        return view('admin.jadwal_ibadah.index', compact('jadwal'));
    }

    public function create()
    {
        return view('admin.jadwal_ibadah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ibadah' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        JadwalIbadah::create($request->only([
            'nama_ibadah',
            'tanggal',
            'tempat',
            'keterangan'
        ]));

        return redirect()->route('admin.jadwal-ibadah.index')
            ->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jadwal = JadwalIbadah::findOrFail($id);
        return view('admin.jadwal_ibadah.edit', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ibadah' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $jadwal = JadwalIbadah::findOrFail($id);

        $jadwal->update($request->only([
            'nama_ibadah',
            'tanggal',
            'tempat',
            'keterangan'
        ]));

        return redirect()->route('admin.jadwal-ibadah.index')
            ->with('success', 'Jadwal berhasil diperbarui');
    }

    public function destroy($id)
    {
        JadwalIbadah::destroy($id);

        return redirect()->route('admin.jadwal-ibadah.index')
            ->with('success', 'Jadwal berhasil dihapus');
    }
}
