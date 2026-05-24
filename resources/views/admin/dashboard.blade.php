@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-3">
        <h3>Dashboard Admin</h3>
        <p class="text-muted">Ringkasan data sistem peminjaman alat</p>
    </div>

    {{-- CARD STATISTIK --}}
    <div class="row">

        {{-- TOTAL ALAT --}}
        <div class="col-md-3 col-sm-6 col-12">
            <div class="card bg-info">
                <div class="card-body">
                    <h5>Total Alat</h5>
                    <h2>{{ $total_alat ?? 0 }}</h2>
                </div>
            </div>
        </div>

        {{-- TOTAL PEMINJAMAN --}}
        <div class="col-md-3 col-sm-6 col-12">
            <div class="card bg-success">
                <div class="card-body">
                    <h5>Total Peminjaman</h5>
                    <h2>{{ $total_peminjaman ?? 0 }}</h2>
                </div>
            </div>
        </div>

        {{-- DIPINJAM --}}
        <div class="col-md-3 col-sm-6 col-12">
            <div class="card bg-warning">
                <div class="card-body">
                    <h5>Sedang Dipinjam</h5>
                    <h2>{{ $peminjaman_aktif ?? 0 }}</h2>
                </div>
            </div>
        </div>

        {{-- SELESAI --}}
        <div class="col-md-3 col-sm-6 col-12">
            <div class="card bg-danger">
                <div class="card-body">
                    <h5>Selesai</h5>
                    <h2>{{ $peminjaman_selesai ?? 0 }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL PEMINJAMAN TERBARU --}}
    <div class="card mt-4">
        <div class="card-header">
            <h5>Data Peminjaman Terbaru</h5>
        </div>
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Alat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse(\App\Models\Peminjaman::latest()->limit(5)->get() as $item)
                    <tr>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ $item->alat->nama_alat ?? '-' }}</td>
                        <td>
                            <span class="badge 
                                @if($item->status == 'dipinjam') bg-warning
                                @else bg-success
                                @endif">
                                {{ $item->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">Belum ada data</td>
                    </tr>
                    @endforelse

                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection