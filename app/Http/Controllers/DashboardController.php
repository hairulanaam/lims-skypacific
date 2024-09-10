<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // public function report()
    // {
    //     return view('menu.report');
    // }
    // public function dashboard()
    // {
    //     return view('dashboard');
    // }
    // public function supplier()
    // {
    //     return view('laboratory.supplier');
    // }
    // public function user()
    // {
    //     return view('laboratory.user');
    // }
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
}
