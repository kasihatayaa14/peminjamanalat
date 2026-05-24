<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Logo -->
    <a href="/dashboard" class="brand-link text-center">
        <span class="brand-text font-weight-light">
            Peminjaman
        </span>
    </a>

    <div class="sidebar">

        <!-- User -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info text-white text-center w-100">
                <strong>{{ auth()->user()->name }}</strong><br>
                <small>{{ strtoupper(auth()->user()->role) }}</small>
            </div>
        </div>

        <!-- Menu -->
        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column">

                <!-- DASHBOARD -->
                <li class="nav-item">
                    <a href="/dashboard"
                       class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>


                {{-- ================= ADMIN ================= --}}
                @if(auth()->user()->role == 'admin')

                    <!-- ALAT -->
                    <li class="nav-item">
                        <a href="/alat"
                           class="nav-link {{ request()->is('alat*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tools"></i>
                            <p>Alat</p>
                        </a>
                    </li>

                    <!-- PEMINJAMAN -->
                    <li class="nav-item">
                        <a href="/peminjaman"
                           class="nav-link {{ request()->is('peminjaman*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-handshake"></i>
                            <p>Peminjaman</p>
                        </a>
                    </li>

                    <!-- PENGEMBALIAN -->
                    <li class="nav-item">
                        <a href="/pengembalian"
                           class="nav-link {{ request()->is('pengembalian*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-undo"></i>
                            <p>Pengembalian</p>
                        </a>
                    </li>

                    <!-- LAPORAN -->
                    <li class="nav-item">
                        <a href="/laporan"
                           class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Laporan</p>
                        </a>
                    </li>

                    <!-- USER -->
                    <li class="nav-item">
                        <a href="/user"
                           class="nav-link {{ request()->is('user*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>User</p>
                        </a>
                    </li>

                @endif



                {{-- ================= PETUGAS ================= --}}
                @if(auth()->user()->role == 'petugas')

                    <!-- ALAT -->
                    <li class="nav-item">
                        <a href="/alat"
                           class="nav-link {{ request()->is('alat*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tools"></i>
                            <p>Alat</p>
                        </a>
                    </li>

                    <!-- PEMINJAMAN -->
                    <li class="nav-item">
                        <a href="/peminjaman"
                           class="nav-link {{ request()->is('peminjaman*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-handshake"></i>
                            <p>Peminjaman</p>
                        </a>
                    </li>

                    <!-- PENGEMBALIAN -->
                    <li class="nav-item">
                        <a href="/pengembalian"
                           class="nav-link {{ request()->is('pengembalian*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-undo"></i>
                            <p>Pengembalian</p>
                        </a>
                    </li>

                @endif



                {{-- ================= PEMINJAM ================= --}}
                @if(auth()->user()->role == 'peminjam')

                    <!-- LIHAT ALAT -->
                    <li class="nav-item">
                        <a href="/alat"
                           class="nav-link {{ request()->is('alat*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tools"></i>
                            <p>Lihat Alat</p>
                        </a>
                    </li>

                    <!-- AJUKAN PEMINJAMAN -->
                    <li class="nav-item">
                        <a href="/peminjaman/create"
                           class="nav-link {{ request()->is('peminjaman/create') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-plus-circle"></i>
                            <p>Ajukan Peminjaman</p>
                        </a>
                    </li>

                    <!-- RIWAYAT -->
                    <li class="nav-item">
                        <a href="/peminjaman"
                           class="nav-link {{ request()->is('peminjaman*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat Peminjaman</p>
                        </a>
                    </li>

                @endif

            </ul>
        </nav>

    </div>
</aside>