<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $total_alat = Alat::count();
        $total_peminjaman = Peminjaman::count();
        $peminjaman_aktif = Peminjaman::where('status', 'dipinjam')->count();
        $peminjaman_selesai = Peminjaman::where('status', 'kembali')->count();

        return view('admin.dashboard', compact(
            'total_alat',
            'total_peminjaman',
            'peminjaman_aktif',
            'peminjaman_selesai'
        ));
    }
}