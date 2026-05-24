@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Data Alat</h2>

        <a href="{{ route('alat.create') }}" class="btn btn-primary">
            Tambah Data
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($alat as $item)

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->nama_alat }}</td>

                <td>
                    {{ $item->kategori->nama_kategori ?? '-' }}
                </td>

                <td>{{ $item->stok }}</td>

                <td>{{ $item->kondisi }}</td>

                <td>

                    <a href="{{ route('alat.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit
                    </a>

                    <form action="{{ route('alat.destroy', $item->id) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')">

                            Hapus
                        </button>

                    </form>

                </td>
            </tr>

        @empty

            <tr>
                <td colspan="6" class="text-center">
                    Data alat kosong
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>