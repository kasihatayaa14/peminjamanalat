<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * LIST DATA
     */
    public function index()
    {
        $data = Peminjaman::with('alat', 'user')->latest()->get();

        return view('admin.peminjaman.index', compact('data'));
    }

    /**
     * FORM TAMBAH
     */
    public function create()
    {
        $alat = Alat::all();
        $user = User::all();

        return view('admin.peminjaman.create', compact('alat', 'user'));
    }

    /**
     * SIMPAN DATA
     */
    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam'
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * FORM EDIT
     */
    public function edit($id)
    {
        $data = Peminjaman::findOrFail($id);
        $alat = Alat::all();

        return view('admin.peminjaman.edit', compact('data', 'alat'));
    }

    /**
     * UPDATE DATA
     */
    public function update(Request $request, $id)
    {
        $data = Peminjaman::findOrFail($id);

        $data->update([
            'alat_id' => $request->alat_id,
            'status' => $request->status
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * HAPUS DATA
     */
    public function destroy($id)
    {
        $data = Peminjaman::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}