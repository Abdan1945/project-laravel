    @extends('layouts.dashboard')

    @section('content')
    <style>
    /* === SUPER PREMIUM DASHBOARD UI === */

    /* Glass Card */
    .card {
        border: none !important;
        border-radius: 18px;
        background: rgba(255, 255, 255, .75);
        backdrop-filter: blur(10px);
        transition: .25s ease-in-out;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
    }

    /* Icon Background (soft colors) */
    .icon-box {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: rgba(0,0,0,0.04);
    }

    /* Soft Icon Color */
    .icon-user { color: #6C63FF; }        /* Ungu lembut */
    .icon-author { color: #00C4B4; }      /* Mint */
    .icon-category { color: #E0A100; }    /* Gold soft */
    .icon-book { color: #008EFF; }        /* Biru calm */
    .icon-borrow { color: #FF6B6B; }      /* Merah soft */

    /* Text */
    .text-muted { font-size: 14px; }

    /* Number pop effect */
    .card:hover .fw-bold {
        transform: scale(1.07);
        transition: .3s ease;
    }

    /* Title */
    .dashboard-title i {
        opacity: .7;
    }

    /* Responsive fix */
    @media(max-width: 576px) {
        .icon-box {
            width: 48px;
            height: 48px;
        }


    }
    </style>



    <!-- TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">
            <i class="bx bx-home-alt me-2"></i>
            Dashboard Perpustakaan
        </h4>
    </div>

    <!-- CARDS -->
    <div class="row g-4 mb-4">


    <!-- Total Pengarang -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="icon-box me-3">
                    <i class="bx bx-user-voice icon-author fs-3"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted">Total Pengarang</p>
                    <h3 class="fw-bold">{{ $pengarangCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Kategori -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="icon-box me-3">
                    <i class="bx bx-category-alt icon-category fs-3"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted">Total Kategori</p>
                    <h3 class="fw-bold">{{ $kategoriCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Buku -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="icon-box me-3">
                    <i class="bx bx-book icon-book fs-3"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted">Total Buku</p>
                    <h3 class="fw-bold">{{ $bukuCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Peminjaman -->
    <div class="col-md-6 col-lg-3 mt-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="icon-box me-3">
                    <i class="bx bx-book-reader icon-borrow fs-3"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted">Total Peminjaman</p>
                    <h3 class="fw-bold">{{ $peminjamanCount }}</h3>
                </div>
            </div>
        </div>
    </div>


    </div>

    <!-- CHART -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bx bx-line-chart me-2 text-info"></i>
                Statistik Peminjaman per Bulan
            </h5>
        </div>
        <div class="card-body">
            {!! $chart->container() !!}
        </div>
    </div>

    @endsection

    @push('scripts')
        {!! $chart->script() !!}
    @endpush
