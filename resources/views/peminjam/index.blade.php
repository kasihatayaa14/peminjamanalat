@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h3>Ajukan Peminjaman</h3>

    <div class="card">
        <div class="card-body">

            <form method="POST" action="/peminjaman">
                @csrf

                <div class="form-group">
                    <label>Alat</label>
                    <select name="alat_id" class="form-control">
                        @foreach($alat as $a)
                            <option value="{{ $a->id }}">
                                {{ $a->nama_alat }} (stok: {{ $a->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mt-2">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control">
                </div>

                <button class="btn btn-primary mt-3">Pinjam</button>

            </form>

        </div>
    </div>

</div>

@endsection