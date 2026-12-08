<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensitivitasController extends Controller
{
    // Halaman Analisis Sensitivitas
    public function index()
    {
        return view('sensitivitas');
    }
}