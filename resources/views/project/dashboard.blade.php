@extends('layouts.dashboard')
@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h4 class="fw-bold mb-0">
                <i class="bx bx-home me-1"></i>Selamat datang di dashboard perpustakaan.
            </h4>
            <h4></h4>
        </div>
    </div>
    <!-- Cards Row -->
    <div class="row g-3 mb-4">

        <!-- Card: Total Books -->
        <div class="col-md-6 col-lg-3 ">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge bg-primary rounded-pill p-3">
                                <i class="bx bx-book fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="mb-1">Total Buku</h5>
                            <h3 class="fw-bold mb-0">{{ $bukuCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card: Total Authors -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge bg-success rounded-pill p-3">
                                <i class="bx bx-user
    fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="mb-1">Total Pengarang</h5>
                            <h3 class="fw-bold mb-0">{{ $pengarangCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card: Total Categories -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge bg-warning rounded-pill p-3">
                                <i class="bx bx-category fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="mb-1">Total Kategori</h5>
                            <h3 class="fw-bold mb-0">{{ $kategoriCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card: Total Loans -->
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge bg-danger rounded-pill p-3">
                                <i class="bx bx-book-reader fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="mb-1">Total Peminjaman</h5>
                            <h3 class="fw-bold mb-0">{{ $peminjamanCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- chart --}}
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Statistik Peminjaman Buku</h5>
                </div>
                <div class="card-body">
                    <div id="totalRevenueChart" style="min-height: 315px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
