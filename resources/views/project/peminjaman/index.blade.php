@extends('layouts.dashboard')

@section('content')
<style>
/* ===================== SUPERMAX DASHBOARD UI ===================== */

/* ===== PAGINATION SUPERMAX ===== */
.pagination-modern {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.6rem;
    margin-top: 25px;
    font-weight: 600;
    font-size: 0.95rem;
}

.pagination-modern .page-item {
    list-style: none;
    transition: all 0.3s ease;
}

.pagination-modern .page-link {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px 16px;
    border-radius: 14px;
    color: #5b5bf0;
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid rgba(200,200,200,0.3);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: all 0.3s ease, transform 0.2s ease;
    min-width: 46px;
    backdrop-filter: blur(8px);
}

.pagination-modern .page-link:hover {
    background: #5b5bf0;
    color: #fff;
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.pagination-modern .page-item.active .page-link {
    background: #5b5bf0;
    color: #fff;
    border-color: #5b5bf0;
    box-shadow: 0 6px 22px rgba(0,0,0,0.2);
    transform: translateY(-2px) scale(1.05);
}

.pagination-modern .page-item.disabled .page-link {
    opacity: 0.45;
    cursor: not-allowed;
}

.pagination-modern .page-link i {
    vertical-align: middle;
}

/* ===== TABLE SUPERMAX ===== */
.table-modern {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(12px);
    transition: all 0.3s ease;
}

.table-modern th, .table-modern td {
    vertical-align: middle;
    padding: 14px 12px;
}

.table-modern thead {
    background: rgba(91,91,240,0.15);
    font-weight: 600;
    color: #333;
}

.table-modern tbody tr {
    transition: all 0.3s ease;
}

.table-modern tbody tr:hover {
    background: rgba(91,91,240,0.08);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* ===== BADGE CATEGORIES ===== */
.badge {
    font-weight: 600;
    font-size: 0.78rem;
    padding: 4px 10px;
    border-radius: 12px;
    color: #fff;
    display: inline-block;
    transition: all 0.3s ease;
}

.bg-info {
    background: #1abc9c !important;
}

.bg-success {
    background: #28a745 !important;
}

.bg-warning {
    background: #f39c12 !important;
}

.bg-danger {
    background: #e74c3c !important;
}

/* ===== DROPDOWN ACTION BUTTON ===== */
.dropdown-menu {
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    backdrop-filter: blur(10px);
    transition: all 0.25s ease;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background: rgba(91,91,240,0.1);
    transform: translateX(3px);
}

/* ===== BUTTONS ===== */
.btn-add {
    border-radius: 12px;
    font-weight: 600;
    padding: 6px 14px;
    transition: all 0.25s ease;
}

.btn-add:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
}

</style>

<div class="container-fluid mt-4 fade-in">

    <!-- Header -->
    <div class="card card-modern fade-in mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 header-title">
                <i class="bx bx-book-reader me-2"></i>DATA PEMINJAMAN
            </h5>

            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm btn-add">
                <i class="bx bx-plus"></i> Tambah Data
            </a>
        </div>

        <!-- Search -->
        <div class="card-body fade-in">
            <form action="{{ route('peminjaman.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari kode transaksi..." value="{{ $search ?? '' }}">

                    <button class="btn btn-primary" type="submit">Cari</button>

                    @if(!empty($search))
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Alert -->
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
    </div>

    <!-- TABEL -->
    <div class="card card-modern fade-in">
        <div class="card-body">

            @if ($peminjaman->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle table-modern">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Peminjaman</th>
                            <th>Nama Peminjam</th>
                            <th>Kategori</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Peminjaman</th>
                            <th>Kembali</th>
                            <th>Jumlah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($peminjaman as $no => $pj)
                        <tr class="fade-in">
                            <td class="fw-bold">{{ $peminjaman->firstItem() + $no }}</td>

                            <td class="fw-semibold text-primary">
                                {{ $pj->kode_peminjaman }}
                            </td>

                            <td>{{ $pj->nama_peminjam }}</td>

                            <td>
                                @foreach($pj->bukus as $buku)
                                    <span class="badge bg-info mb-1">
                                        {{ $buku->kategoriBuku->nama_kategori ?? '-' }}
                                    </span><br>
                                @endforeach
                            </td>

                            <td>
                                @foreach ($pj->bukus as $buku)
                                    {{ $buku->judul }}<br>
                                @endforeach
                            </td>

                            <td>
                                @foreach ($pj->bukus as $buku)
                                    {{ $buku->pengarangs->pluck('nama_pengarang')->join(', ') ?: '-' }}<br>
                                @endforeach
                            </td>

                            <td>{{ \Carbon\Carbon::parse($pj->tanggal_peminjaman)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($pj->tanggal_kembali)->format('d/m/Y') }}</td>

                            <td class="fw-bold text-center">
                                {{ $pj->bukus->sum('pivot.jumlah') }}
                            </td>

                            <td class="text-center">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded fs-4"></i>
                                    </button>

                                    <div class="dropdown-menu shadow-sm border-0 rounded-3">
                                        <a class="dropdown-item" href="{{ route('peminjaman.show', $pj->id) }}">
                                            <i class="bx bx-show me-2"></i> Show
                                        </a>
                                        <a class="dropdown-item" href="{{ route('peminjaman.edit', $pj->id) }}">
                                            <i class="bx bx-edit-alt me-2"></i> Edit
                                        </a>
                                        <a href="{{ route('peminjaman.destroy', $pj->id) }}"
                                           class="dropdown-item text-danger"
                                           data-confirm-delete="true">
                                            <i class="bx bx-trash me-2"></i> Delete
                                        </a>
                                    </div>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

               <div class="d-flex justify-content-center mt-3">
    <ul class="pagination-modern">
        {{-- Previous Page Link --}}
        @if ($peminjaman->onFirstPage())
            <li class="page-item disabled"><span class="page-link"><i class="bx bx-chevron-left"></i></span></li>
        @else
            <li class="page-item">
                <a class="page-link" href="{{ $peminjaman->previousPageUrl() }}" rel="prev"><i class="bx bx-chevron-left"></i></a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($peminjaman->getUrlRange(1, $peminjaman->lastPage()) as $page => $url)
            @if ($page == $peminjaman->currentPage())
                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($peminjaman->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $peminjaman->nextPageUrl() }}" rel="next"><i class="bx bx-chevron-right"></i></a>
            </li>
        @else
            <li class="page-item disabled"><span class="page-link"><i class="bx bx-chevron-right"></i></span></li>
        @endif
    </ul>
</div>

            </div>
            @else
            <div class="alert alert-info text-center mb-0">
                Data Transaksi belum tersedia.
            </div>
            @endif

        </div>
    </div>

</div>

@endsection
