@extends('layouts.dashboard')
@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h4 class="fw-bold mb-0">
                <i class="bx bx-home me-1"></i>Selamat datang di dashboard perpustakaan.
            </h4>
        </div>
    </div>

    <!-- Cards Row -->
    <div class="row g-3 mb-4">

        <!-- Card: Total Buku -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <span class="badge bg-primary rounded-pill p-3 me-3">
                        <i class="bx bx-book fs-4"></i>
                    </span>
                    <div>
                        <h5 class="mb-1">Total Buku</h5>
                        <h3 class="fw-bold mb-0">{{ $bukuCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Total Pengarang -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <span class="badge bg-success rounded-pill p-3 me-3">
                        <i class="bx bx-user fs-4"></i>
                    </span>
                    <div>
                        <h5 class="mb-1">Total Pengarang</h5>
                        <h3 class="fw-bold mb-0">{{ $pengarangCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Total Kategori -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <span class="badge bg-warning rounded-pill p-3 me-3">
                        <i class="bx bx-category fs-4"></i>
                    </span>
                    <div>
                        <h5 class="mb-1">Total Kategori</h5>
                        <h3 class="fw-bold mb-0">{{ $kategoriCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Total Peminjaman -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <span class="badge bg-danger rounded-pill p-3 me-3">
                        <i class="bx bx-book-reader fs-4"></i>
                    </span>
                    <div>
                        <h5 class="mb-1">Total Peminjaman</h5>
                        <h3 class="fw-bold mb-0">{{ $peminjamanCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- Chart Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Statistik Peminjaman Buku per Bulan</h5>
        </div>
        <div class="card-body">
            {!! $chart->container() !!}
        </div>
    </div>

</div>

@endsection

@push('scripts')
    {!! $chart->script() !!}
@endpush
