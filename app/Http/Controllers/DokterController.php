<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;

class DokterController extends Controller
{
    // =========================
    // TAMPIL DATA DOKTER
    // =========================
    public function index()
    {
        $dokter = Dokter::all();

        return view('dokter.index', compact('dokter'));
    }

    // =========================
    // HALAMAN TAMBAH DOKTER
    // =========================
    public function create()
    {
        return view('dokter.create');
    }

    // =========================
    // SIMPAN DATA DOKTER
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_dokter' => 'required',
            'jadwal_praktek' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png'
        ]);

        // upload foto
        $file = $request->file('foto');

        $namaFile = time() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads'), $namaFile);

        // simpan ke database
        Dokter::create([
            'nama_dokter' => $request->nama_dokter,
            'jadwal_praktek' => $request->jadwal_praktek,
            'foto' => $namaFile
        ]);

        return redirect('/dokter');
    }

    // =========================
    // HALAMAN EDIT DOKTER
    // =========================
    public function edit($id)
    {
        $dokter = Dokter::find($id);

        return view('dokter.edit', compact('dokter'));
    }

    // =========================
    // UPDATE DATA DOKTER
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_dokter' => 'required',
            'jadwal_praktek' => 'required'
        ]);

        $dokter = Dokter::find($id);

        // cek jika upload foto baru
        if ($request->hasFile('foto')) {

            $file = $request->file('foto');

            $namaFile = time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads'), $namaFile);

            $dokter->foto = $namaFile;
        }

        $dokter->nama_dokter = $request->nama_dokter;
        $dokter->jadwal_praktek = $request->jadwal_praktek;

        $dokter->save();

        return redirect('/dokter');
    }

    // =========================
    // HAPUS DATA DOKTER
    // =========================
    public function destroy($id)
    {
        $dokter = Dokter::find($id);

        $dokter->delete();

        return redirect('/dokter');
    }
}