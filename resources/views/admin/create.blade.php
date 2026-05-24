@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Tambah Peminjaman</h3>

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>User</label>
            <select name="user_id" class="form-control">
                @foreach(\App\Models\User::all() as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Alat</label>
            <select name="alat_id" class="form-control">
                @foreach(\App\Models\Alat::all() as $alat)
                    <option value="{{ $alat->id }}">{{ $alat->nama_alat }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="dipinjam">Dipinjam</option>
                <option value="kembali">Kembali</option>
            </select>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>

@endsection