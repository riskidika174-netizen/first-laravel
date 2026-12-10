
@extends('layouts.main')

@section('content')

<div class="dashboard-wrapper">

    <!-- HERO PARALLAX -->
    <section class="hero-parallax">
        <div class="hero-background" id="parallaxBg"></div>

        <div class="hero-content">
            <span class="hero-label">ADMIN DASHBOARD</span>
            <h1>Welcome Back!</h1>
            <p>Kelola seluruh aktivitas bisnis dengan lebih mudah dan cepat.</p>

            <a href="#overview" class="btn btn-light mt-3">
                Explore Dashboard <i class="bi bi-arrow-down"></i>
            </a>
            
        </div>

        <div class="hero-decoration">
            <i class="bi bi-bar-chart-line"></i>
        </div>
    </section>


    <!-- OVERVIEW -->
    <section class="dashboard-section" id="overview">

        <div class="section-heading">
            <div>
                <span class="section-label">OVERVIEW</span>
                <h2>Dashboard Overview</h2>
                <p>Ringkasan informasi sistem Anda.</p>
            </div>

            <span class="date-label">
                <i class="bi bi-calendar3"></i>
                {{ date('d F Y') }}
            </span>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="bi bi-people"></i>
                    </div>
                    <p>Total Pelanggan</p>
                    <h3>{{ $pelanggan ?? 0 }}</h3>
                    <span>Data pelanggan terdaftar</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <p>Total Sparepart</p>
                    <h3>{{ $sparepart ?? 0 }}</h3>
                    <span>Data sparepart tersedia</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <p>Total Penjualan</p>
                    <h3>{{ $penjualan ?? 0 }}</h3>
                    <span>Transaksi penjualan</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="bi bi-truck"></i>
                    </div>
                    <p>Total Pemasok</p>
                    <h3>{{ $pemasok ?? 0 }}</h3>
                    <span>Pemasok terdaftar</span>
                </div>
            </div>

        </div>
    </section>


    <!-- PINNED SECTION -->
    <section class="pinned-track">

        <div class="pinned-content">

            <div class="pinned-left">
                <span class="section-label">SYSTEM MANAGEMENT</span>

                <h2>
                    Manage Your Business
                    <span>In One Place.</span>
                </h2>

                <p>
                    Akses berbagai fitur sistem melalui satu dashboard.
                    Kelola pelanggan, stok barang, transaksi, dan laporan
                    dengan lebih terorganisir.
                </p>

                <a href="#quick-menu" class="btn btn-primary">
                    Lihat Menu <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="pinned-right">

                <div class="pinned-card card-one">
                    <div class="pinned-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h4>Manajemen Stok</h4>
                        <p>Kontrol persediaan barang dengan mudah.</p>
                    </div>
                    <i class="bi bi-arrow-up-right"></i>
                </div>

                <div class="pinned-card card-two">
                    <div class="pinned-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h4>Transaksi</h4>
                        <p>Kelola pembelian dan penjualan.</p>
                    </div>
                    <i class="bi bi-arrow-up-right"></i>
                </div>

                <div class="pinned-card card-three">
                    <div class="pinned-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <h4>Laporan</h4>
                        <p>Pantau aktivitas dan hasil transaksi.</p>
                    </div>
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </div>

        </div>
    </section>


    <!-- QUICK MENU -->
    <section class="dashboard-section" id="quick-menu">

        <div class="section-heading">
            <div>
                <span class="section-label">QUICK ACCESS</span>
                <h2>Menu Utama</h2>
                <p>Pilih menu untuk mengelola sistem.</p>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <a href="{{ url('/pelanggan') }}" class="menu-card">
                    <i class="bi bi-people"></i>
                    <h5>Data Pelanggan</h5>
                    <p>Kelola informasi pelanggan.</p>
                    <span>Selengkapnya <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ url('/partdanjasa') }}" class="menu-card">
                    <i class="bi bi-tools"></i>
                    <h5>Part dan Jasa</h5>
                    <p>Kelola data sparepart dan jasa.</p>
                    <span>Selengkapnya <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ url('/pembelian') }}" class="menu-card">
                    <i class="bi bi-cart-plus"></i>
                    <h5>Pembelian</h5>
                    <p>Kelola transaksi pembelian.</p>
                    <span>Selengkapnya <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ url('/penjualan') }}" class="menu-card">
                    <i class="bi bi-cart-check"></i>
                    <h5>Penjualan</h5>
                    <p>Kelola transaksi penjualan.</p>
                    <span>Selengkapnya <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ url('/stok') }}" class="menu-card">
                    <i class="bi bi-boxes"></i>
                    <h5>Stok Barang</h5>
                    <p>Pantau persediaan barang.</p>
                    <span>Selengkapnya <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ url('/pemasok') }}" class="menu-card">
                    <i class="bi bi-truck"></i>
                    <h5>Data Pemasok</h5>
                    <p>Kelola informasi pemasok.</p>
                    <span>Selengkapnya <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="dashboard-footer">
        <p>© {{ date('Y') }} Admin Dashboard. All Rights Reserved.</p>
    </footer>

</div>

@endsection
