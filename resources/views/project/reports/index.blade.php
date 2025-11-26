@extends('layouts.dashboard')
@section('content')

<style>
/* =============================== */
/*         CARD & LAYOUT          */
/* =============================== */

.card-modern {
    border: none;
    border-radius: 14px;
    background: #ffffff;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    overflow: hidden;
    animation: fadeIn 0.4s ease;
}

.card-modern .card-header {
    background: linear-gradient(90deg, rgba(99,102,241,0.15), rgba(56,189,248,0.05));
    border-bottom: 1px solid rgba(0,0,0,0.06);
    padding: 18px 20px !important;
    backdrop-filter: blur(6px);
}

.muted-small {
    font-size: 13px;
    color: #64748b;
}

/* =============================== */
/*           FILTER AREA           */
/* =============================== */

.form-control {
    border-radius: 10px;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    transition: 0.2s ease;
}

.form-control:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
}

label.form-label {
    color: #475569;
    font-size: 14px;
}

/* =============================== */
/*             BUTTONS             */
/* =============================== */

.btn-cetak {
    border-radius: 10px;
    padding: 8px 16px;
    font-weight: 600;
    background: linear-gradient(90deg, #6366f1, #3b82f6);
    border: none;
    color: white !important;
    box-shadow: 0 6px 14px rgba(99,102,241,0.25);
    transition: 0.2s ease;
}

.btn-cetak:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

.btn-outline-primary {
    border-radius: 10px;
    font-weight: 600;
    padding: 8px 14px;
}

.btn-outline-primary:hover {
    background: #3b82f6;
    color: white !important;
}

/* =============================== */
/*               BADGE             */
/* =============================== */

.badge-category {
    font-size: 11px;
    padding: 6px 10px;
    border-radius: 999px;
    background: rgba(56, 189, 248, 0.15);
    color: #0284c7;
    font-weight: 600;
    display:inline-block;
    margin-bottom: 3px;
}

/* =============================== */
/*            TABLE STYLE          */
/* =============================== */

.table-modern {
    width: 100%;
    background: white;
    border-radius: 12px;
    overflow: hidden;
}

.table-modern thead th {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: #475569;
    padding: 14px 16px;
    background: #f8fafc;
    font-weight: 700;
    border-bottom: 1px solid #e2e8f0;
}

.table-modern tbody td {
    padding: 12px 16px;
    font-size: 14px;
    color: #1e293b;
    border-top: 1px solid rgba(226, 232, 240, 0.7);
}

.table-modern tbody tr {
    transition: 0.15s ease;
}

.table-modern tbody tr:hover {
    background: #f1f5f9;
    transform: translateX(2px);
}

/* =============================== */
/*            ANIMATIONS           */
/* =============================== */

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<div class="container mt-4">
    <div class="card card-modern">
        <div class="card-header p-3">
            <div>
                <h5 class="mb-0">Daftar Peminjaman</h5>
                <small class="muted-small">Ringkasan transaksi peminjaman buku</small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('report.cetak_pdf', request()->query()) }}" target="_blank"
                   class="btn btn-primary btn-cetak">
                    CETAK PDF
                </a>

                <a href="{{ route('peminjaman.create') }}" class="btn btn-outline-primary">
                    Tambah
                </a>
            </div>
        </div>

        <div class="card-body p-3">

            {{-- FILTER RANGE BULAN --}}
            <form action="{{ route('report.index') }}" method="GET" class="mb-4">
                <div class="row g-2 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Dari Bulan</label>
                        <input type="date" class="form-control" name="from" value="{{ request('from') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Sampai Bulan</label>
                        <input type="date" class="form-control" name="to" value="{{ request('to') }}">
                    </div>

                    <div class="col-md-2 d-grid">
                        <button class="btn btn-primary fw-semibold" style="border-radius:10px;">
                            Filter
                        </button>
                    </div>

                    <div class="col-md-2 d-grid">
                        <a href="{{ route('report.index') }}" class="btn btn-outline-secondary" style="border-radius:10px;">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Peminjam</th>
                            <th>Kategori</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($peminjaman as $pj)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="text-primary fw-bold">
                                {{ $pj->kode_peminjaman }}
                            </td>

                            <td>{{ $pj->nama_peminjam }}</td>

                            <td>
                                @foreach($pj->bukus as $buku)
                                    <span class="badge-category">
                                        {{ $buku->kategoriBuku->nama_kategori ?? '-' }}
                                    </span><br>
                                @endforeach
                            </td>

                            <td>
                                @foreach ($pj->bukus as $buku)
                                    <span class="fw-semibold">{{ $buku->judul }}</span><br>
                                @endforeach
                            </td>

                            <td>
                                @foreach ($pj->bukus as $buku)
                                    {{ $buku->pengarangs->pluck('nama_pengarang')->join(', ') ?: '-' }}<br>
                                @endforeach
                            </td>

                            {{-- ICON + TANGGAL PINJAM --}}
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-calendar-check text-primary"></i>
                                    {{ \Carbon\Carbon::parse($pj->tanggal_peminjaman)->format('d/m/Y') }}
                                </div>
                            </td>

                            {{-- ICON + TANGGAL KEMBALI --}}
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-calendar-x text-danger"></i>
                                    {{ \Carbon\Carbon::parse($pj->tanggal_kembali)->format('d/m/Y') }}
                                </div>
                            </td>

                            {{-- JUMLAH --}}
                            <td class="fw-bold">
                                <i class="bi bi-box-seam me-1 text-indigo-600"></i>
                                {{ $pj->bukus->sum('pivot.jumlah') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                Tidak ada data pada rentang bulan ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

@endsection
