<?php

namespace App\Http\Controllers;

use App\Models\Alat;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::with('kategori')->get();

        return view('alat.index', compact('alat'));
    }
    public function create()
    {
        return view('alat.create');
    }
}
