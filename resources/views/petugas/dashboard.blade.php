@extends('layouts.app')

@section('content')

<div class="content-header">

    <div class="container-fluid">

        <h1>
            Dashboard Petugas
        </h1>

    </div>

</div>

<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-4">

                <div class="small-box bg-primary">

                    <div class="inner">

                        <h3>15</h3>

                        <p>Peminjaman</p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-book"></i>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="small-box bg-success">

                    <div class="inner">

                        <h3>5</h3>

                        <p>Pengembalian</p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-undo"></i>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="small-box bg-warning">

                    <div class="inner">

                        <h3>20</h3>

                        <p>Alat Tersedia</p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-toolbox"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- TABLE -->
        <div class="card">

            <div class="card-header bg-primary">

                <h3 class="card-title">

                    Data Pengembalian

                </h3>

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Nama</th>
                            <th>Alat</th>
                            <th>Tanggal</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>1</td>
                            <td>Peminjam</td>
                            <td>Tenda Camping</td>
                            <td>20 Mei 2026</td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>

@endsection