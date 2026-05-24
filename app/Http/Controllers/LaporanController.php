<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index', [
            'data' => Peminjaman::with('alat', 'user')->get()
        ]);
    }
}