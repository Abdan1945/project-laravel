@extends('layouts.dashboard')
@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h4 class="fw-bold mb-0">
                <i class="bx bx-home me-1"></i> Dashboard
            </h4>
            <p class="text-muted small mt-1">Selamat datang di dashboard perpustakaan.</p>
        </div>
    </div>
    <!-- Cards Row -->
    <div class="row g-4 mb-4">

        <!-- Card: Total Books -->
        <div class="col-md-6 col-lg-3">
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
        <!-- Card: Total Borrowings -->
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
@endsection