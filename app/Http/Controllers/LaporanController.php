<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;

class LaporanController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::all();

        return view('laporan.index', compact('reservasi'));
    }
}