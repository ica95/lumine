<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RekamMedis;
use App\Models\Pasien;

class RekamMedisController extends Controller
{
    // =========================
    // TAMPIL DATA
    // =========================
    public function index()
    {
        $rekammedis = RekamMedis::all();

        return view('rekammedis.index', compact('rekammedis'));
    }

    // =========================
    // HALAMAN TAMBAH
    // =========================
    public function create()
    {
        $pasien = Pasien::all();

        return view('rekammedis.create', compact('pasien'));
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'id_pasien' => 'required',
            'diagnosa' => 'required',
            'tindakan' => 'required',
            'tanggal_pemeriksaan' => 'required'
        ]);

        RekamMedis::create([
            'id_pasien' => $request->id_pasien,
            'diagnosa' => $request->diagnosa,
            'tindakan' => $request->tindakan,
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan
        ]);

        return redirect('/rekammedis');
    }

    // =========================
    // HALAMAN EDIT
    // =========================
    public function edit($id)
    {
        $rekammedis = RekamMedis::find($id);

        $pasien = Pasien::all();

        return view('rekammedis.edit', compact('rekammedis', 'pasien'));
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {
        $rekammedis = RekamMedis::find($id);

        $rekammedis->update([
            'id_pasien' => $request->id_pasien,
            'diagnosa' => $request->diagnosa,
            'tindakan' => $request->tindakan,
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan
        ]);

        return redirect('/rekammedis');
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($id)
    {
        $rekammedis = RekamMedis::find($id);

        $rekammedis->delete();

        return redirect('/rekammedis');
    }
}