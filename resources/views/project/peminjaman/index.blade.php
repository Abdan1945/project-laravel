@extends('layouts.dashboard')

@section('style')
<style>
    :root {
        --primary: #6366f1;
        --primary-light: #eef2ff;
        --text: #1e293b;
        --text-muted: #64748b;
    }

    .card-premium {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        overflow: hidden;
    }

    .table-elegant thead {
        background: linear-gradient(135deg, #6366f1, #818cf8);
        color: white;
        font-weight: 600;
    }
    .table-elegant tbody tr {
        transition: all 0.25s ease;
    }
    .table-elegant tbody tr:hover {
        background: #f8faff;
        transform: translateY(-1px);
    }

    /* Kolom buku & pengarang jadi lebih rapi */
    .book-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        font-size: 0.92rem;
    }
    .book-cover {
        width: 32px;
        height: 42px;
        background: var(--primary-light);
        border-radius: 6px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-weight: bold;
        font-size: 0.8rem;
    }
    .book-info {
        flex: 1;
        min-width: 0;
    }
    .book-title {
        font-weight: 600;
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .book-author {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin-top: 2px;
    }
    .more-books {
        color: var(--primary);
        font-size: 0.85rem;
        font-weight: 500;
    }

    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        transition: all 0.2s;
    }
    .action-btn.show   { background: #ecfdf5; color: #10b981; }
    .action-btn.edit   { background: #fffbeb; color: #f59e0b; }
    .action-btn.delete { background: #fef2f2; color: #ef4444; }
    .action-btn:hover { transform: scale(1.12); }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="mb-1 fw-bold text-dark">
                <i class="bx bx-book-reader text-primary me-2"></i>
                Data Peminjaman Buku
            </h2>
            <small class="text-muted">Daftar semua transaksi peminjaman</small>
        </div>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
            <i class="bx bx-plus me-1"></i> Tambah Peminjaman
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-4">
            <i class="bx bx-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Search -->
    <div class="card card-premium mb-4">
        <div class="card-body">
            <form action="{{ route('peminjaman.index') }}" method="GET" class="input-group">
                <input type="text" name="search" class="form-control border-end-0"
                       placeholder="Cari kode / nama peminjam..." value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit"><i class="bx bx-search"></i></button>
                @if(request('search'))
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card card-premium">
        <div class="card-body p-0">
            @if($peminjaman->count() > 0)
                <div class="table-responsive">
                    <table class="table table-elegant table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Kode</th>
                                <th>Peminjam</th>
                                <th>Buku & Pengarang</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Jumlah</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman as $no => $pj)
                            <tr>
                                <td class="ps-4 fw-bold text-muted">{{ $peminjaman->firstItem() + $no }}</td>
                                <td><span class="fw-bold text-primary">{{ $pj->kode_peminjaman }}</span></td>
                                <td class="fw-semibold">{{ $pj->nama_peminjam }}</td>

                                <!-- Kolom Buku + Pengarang (yang sekarang jadi cantik) -->
                                <td>
                                    @foreach($pj->bukus->take(2) as $buku)
                                        <div class="book-item">
                                            <div class="book-cover">B</div>
                                            <div class="book-info">
                                                <div class="book-title" title="{{ $buku->judul }}">
                                                    {{ Str::limit($buku->judul, 38) }}
                                                </div>
                                                <div class="book-author">
                                                    {{ $buku->pengarangs->pluck('nama_pengarang')->join(', ') ?: 'Tidak ada pengarang' }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    @if($pj->bukus->count() > 2)
                                        <div class="more-books mt-2">
                                            +{{ $pj->bukus->count() - 2 }} buku lainnya
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill">
                                        {{ \Carbon\Carbon::parse($pj->tanggal_peminjaman)->format('d M Y') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                        {{ \Carbon\Carbon::parse($pj->tanggal_kembali)->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold text-primary fs-5">
                                    {{ $pj->bukus->sum('pivot.jumlah') }}
                                </td>

                                <td class="text-center pe-4">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('peminjaman.show', $pj->id) }}" class="action-btn show">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <a href="{{ route('peminjaman.edit', $pj->id) }}" class="action-btn edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <a href="{{ route('peminjaman.destroy', $pj->id) }}" class="action-btn delete" data-confirm-delete="true">
                                            <i class="bx bx-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white">
                    {{ $peminjaman->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>

            @else
                <div class="text-center py-5 text-muted">
                    <i class="bx bx-book-open" style="font-size: 4rem; color: #e0e7ff;"></i>
                    <h5 class="mt-3">Belum ada data peminjaman</h5>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
