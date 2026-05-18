<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Reservasi;
use App\Models\RekamMedis;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlah_pasien = Pasien::count();

        $jumlah_dokter = Dokter::count();

        $jumlah_reservasi = Reservasi::count();

        $jumlah_rekammedis = RekamMedis::count();

        return view('dashboard.index', compact(
            'jumlah_pasien',
            'jumlah_dokter',
            'jumlah_reservasi',
            'jumlah_rekammedis'
        ));
    }
}