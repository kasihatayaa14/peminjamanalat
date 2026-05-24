@extends('layouts.app')

@section('content')

<div class="content-header">

    <div class="container-fluid">

        <h1>
            Dashboard Peminjam
        </h1>

    </div>

</div>

<section class="content">

    <div class="container-fluid">

        <!-- WELCOME -->
        <div class="card">

            <div class="card-body">

                <h3>
                    Selamat Datang,
                    {{ auth()->user()->nama }}
                </h3>

                <p>
                    Silahkan melakukan peminjaman alat.
                </p>

            </div>

        </div>

        <!-- ALAT -->
        <div class="row">

            <div class="col-lg-4">

                <div class="card">

                    <img src="https://via.placeholder.com/300x200"
                         class="card-img-top">

                    <div class="card-body">

                        <h5>
                            Laptop Asus
                        </h5>

                        <p>
                            Harga :
                            Rp 150.000
                        </p>

                        <a href="#"
                           class="btn btn-primary btn-block">

                            Pinjam

                        </a>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card">

                    <img src="https://via.placeholder.com/300x200"
                         class="card-img-top">

                    <div class="card-body">

                        <h5>
                            Proyektor Epson
                        </h5>

                        <p>
                            Harga :
                            Rp 200.000
                        </p>

                        <a href="#"
                           class="btn btn-success btn-block">

                            Pinjam

                        </a>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card">

                    <img src="https://via.placeholder.com/300x200"
                         class="card-img-top">

                    <div class="card-body">

                        <h5>
                            Tenda Camping
                        </h5>

                        <p>
                            Harga :
                            Rp 100.000
                        </p>

                        <a href="#"
                           class="btn btn-warning btn-block">

                            Pinjam

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection