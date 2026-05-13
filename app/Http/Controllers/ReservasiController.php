<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Pasien;
use App\Models\Dokter;

class ReservasiController extends Controller
{
    // =========================
    // TAMPIL DATA
    // =========================
    public function index()
    {
        $reservasi = Reservasi::all();

        return view('reservasi.index', compact('reservasi'));
    }

    // =========================
    // HALAMAN TAMBAH
    // =========================
    public function create()
    {
        $pasien = Pasien::all();

        $dokter = Dokter::all();

        return view('reservasi.create', compact('pasien', 'dokter'));
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'id_pasien' => 'required',
            'id_dokter' => 'required',
            'tanggal_reservasi' => 'required',
            'jam_reservasi' => 'required',
            'keluhan' => 'required'
        ]);

        Reservasi::create([
            'id_pasien' => $request->id_pasien,
            'id_dokter' => $request->id_dokter,
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'jam_reservasi' => $request->jam_reservasi,
            'keluhan' => $request->keluhan,
            'status_reservasi' => 'Menunggu'
        ]);

        return redirect('/reservasi');
    }

    // =========================
    // HALAMAN EDIT
    // =========================
    public function edit($id)
    {
        $reservasi = Reservasi::find($id);

        $pasien = Pasien::all();

        $dokter = Dokter::all();

        return view('reservasi.edit', compact('reservasi', 'pasien', 'dokter'));
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {
        $reservasi = Reservasi::find($id);

        $reservasi->update([
            'id_pasien' => $request->id_pasien,
            'id_dokter' => $request->id_dokter,
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'jam_reservasi' => $request->jam_reservasi,
            'keluhan' => $request->keluhan,
            'status_reservasi' => $request->status_reservasi
        ]);

        return redirect('/reservasi');
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($id)
    {
        $reservasi = Reservasi::find($id);

        $reservasi->delete();

        return redirect('/reservasi');
    }
}