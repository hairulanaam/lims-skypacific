<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // public function report()
    // {
    //     return view('menu.report');
    // }
    public function dashboard()
    {
        return view('dashboard');
    }
    public function instrument()
    {
        return view('inventory.instrument');
    }
    public function alat_lapangan()
    {
        return view('inventory.alat-lapangan');
    }
    public function alat_umum()
    {
        return view('inventory.alat-umum');
    }
    public function kalibrasi()
    {
        return view('kalibrasi');
    }
    public function maintenance()
    {
        return view('maintenance');
    }
    public function lab()
    {
        return view('masterdata.lab');
    }
    public function supplier()
    {
        return view('masterdata.supplier');
    }
    public function user()
    {
        return view('masterdata.user');
    }
    public function lokasi()
    {
        return view('masterdata.lokasi');
    }
    public function tes()
    {
        return view('tes');
    }
}
