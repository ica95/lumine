<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use Illuminate\Support\Facades\Hash;

class PasienController extends Controller
{
    // =========================
    // TAMPIL DATA PASIEN
    // =========================
    public function index()
    {
        $pasien = Pasien::all();
        return view('pasien.index', compact('pasien'));
    }

    // =========================
    // HALAMAN REGISTER
    // =========================
    public function create()
    {
        return view('pasien.create');
    }

    // =========================
    // SIMPAN REGISTER
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'email' => 'required|email|unique:tb_pasien,email',
            'password' => 'required|min:6'
        ], [
            'nama_pasien.required' => 'Nama pasien wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.'
        ]);

        Pasien::create([
            'nama_pasien' => $request->nama_pasien,
            'email' => $request->email,
            'password' => bcrypt($request->password),

            // data profil sementara kosong
            'tanggal_lahir' => null,
            'alamat' => null,
            'pekerjaan' => null,
            'no_whatsapp' => null
        ]);

        return redirect('/login')
            ->with('success', 'Register berhasil');
    }

    // =========================
    // HALAMAN LENGKAPI DATA
    // =========================
    public function edit($id)
    {
        $pasien = Pasien::find($id);

        return view('pasien.edit', compact('pasien'));
    }

    // =========================
    // UPDATE DATA PROFIL
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_lahir' => 'required',
            'alamat' => 'required',
            'pekerjaan' => 'required',
            'no_whatsapp' => 'required|numeric|digits_between:11,13'
        ], [
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'pekerjaan.required' => 'Pekerjaan wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.numeric' => 'Nomor WhatsApp harus berupa angka.',
            'no_whatsapp.digits_between' => 'Nomor WhatsApp harus 11 sampai 13 digit.'
        ]);

        $pasien = Pasien::find($id);

        $pasien->update([
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'pekerjaan' => $request->pekerjaan,
            'no_whatsapp' => $request->no_whatsapp
        ]);

        return redirect('/pasien')
            ->with('success', 'Data berhasil dilengkapi');
    }

    // =========================
    // HAPUS DATA PASIEN
    // =========================
    public function destroy($id)
    {
        $pasien = Pasien::find($id);

        $pasien->delete();

        return redirect('/pasien');
    }

    // =========================
    // HALAMAN LOGIN
    // =========================
    public function login()
    {
        return view('pasien.login');
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function ceklogin(Request $request)
    {
        $pasien = Pasien::where('email', $request->email)->first();

        if ($pasien && Hash::check($request->password, $pasien->password)) {

            session([
                'pasien_id' => $pasien->id_pasien,
                'nama_pasien' => $pasien->nama_pasien
            ]);

            return redirect('/pasien');
        }

        return redirect('/login')
            ->with('error', 'Email atau password salah');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout()
    {
        session()->forget('pasien_id');
        session()->forget('nama_pasien');

        return redirect('/login');
    }
}