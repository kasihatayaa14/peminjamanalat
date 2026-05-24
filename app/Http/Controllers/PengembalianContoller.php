<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    public function index()
    {
        return view('pengembalian.index', [
            'data' => Pengembalian::with('peminjaman')->get()
        ]);
    }
}