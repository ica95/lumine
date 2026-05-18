<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;

class HomeController extends Controller
{
    public function index()
    {
        $dokter = Dokter::all();

        return view('home', compact('dokter'));
    }
}