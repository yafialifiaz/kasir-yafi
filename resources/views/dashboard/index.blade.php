@extends('layout')
@section('content')

<style>
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-hover:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        z-index: 2;
    }

    .card-hover a {
        color: inherit;
        text-decoration: none;
    }
</style>

<div class="container mt-4">
    {{-- ucapan selamat datang --}}
    <div class="text-center mb-4" data-aos="fade-down">
        <h3 class="fw-bold">👋 Selamat datang di Aplikasi Kasir!</h3>
        <p class="text-muted">Semoga harimu menyenangkan dan transaksi berjalan lancar 💼✨</p>
    </div>

    {{-- row dashboard --}}
    <div class="row g-4 justify-content-center">
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
            <div class="card border-danger shadow card-hover text-center">
                <a href="{{ route('penjualan.index') }}">
                    <div class="card-body">
                        <h5 class="card-title">Total Pelanggan</h5>
                        <p class="card-text fs-4">{{ $totalPelanggan }}</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card border-info shadow card-hover text-center">
                <a href="{{ route('produk.index') }}">
                    <div class="card-body">
                        <h5 class="card-title">Total Produk</h5>
                        <p class="card-text fs-4">{{ $totalProduk }}</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card border-success shadow card-hover text-center">
                <a href="{{ route('penjualan.index') }}">
                    <div class="card-body">
                        <h5 class="card-title">Total Penjualan</h5>
                        <p class="card-text fs-5">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card border-warning shadow card-hover text-center">
                <a href="{{ route('detailpenjualan.index') }}">
                    <div class="card-body">
                        <h5 class="card-title">Jumlah Transaksi</h5>
                        <p class="card-text fs-4">{{ $jumlahTransaksi }}</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
