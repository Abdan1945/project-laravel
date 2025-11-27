@extends('layouts.dashboard')

@section('style')
<style>
    :root {
        --primary: #2563eb;
        --soft: #eff6ff;
        --border: #dbeafe;
        --text: #1e293b;
        --gray: #64748b;
    }

    .page-header {
        background: white;
        padding: 1.5rem 2rem;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text);
        margin: 0;
    }

    .btn-tambah {
        background: var(--primary);
        color: white;
        padding: 0.65rem 1.4rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    .btn-tambah:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    /* Grid tanpa gambar */
    .book-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .book-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .book-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(37,99,235,0.15);
    }

    /* Placeholder ikon buku besar */
    .book-icon-placeholder {
        height: 140px;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 4rem;
    }

    /* Badge stok di pojok kanan atas placeholder */
    .stok-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(34, 197, 94, 0.95);
        color: white;
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        z-index: 1;
        backdrop-filter: blur(4px);
    }

    .book-info {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .book-judul {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 1rem 0;
        line-height: 1.4;
    }

    .book-meta {
        font-size: 0.9rem;
        color: var(--gray);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .book-meta i {
        color: var(--primary);
        width: 18px;
        font-size: 1rem;
    }

    .aksi {
        margin-top: auto;
        padding-top: 1rem;
        display: flex;
        gap: 8px;
    }

    .aksi a, .aksi button {
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        transition: all 0.2s;
    }

    .btn-lihat { background: #f0f9ff; color: #0ea5e9; }
    .btn-edit  { background: #fefce8; color: #ca8a04; }
    .btn-hapus { background: #fef2f2; color: #ef4444; }

    .btn-lihat:hover { background: #e0f2fe; }
    .btn-edit:hover  { background: #fef3c7; }
    .btn-hapus:hover { background: #fee2e2; }

    .empty i { font-size: 5rem; color: #cbd5e1; margin-bottom: 1rem; }
</style>
@endsection

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="page-header">
        <h2 class="page-title">
            <i class="bx bx-book-open me-2"></i> Daftar Buku
        </h2>
        <a href="{{ route('buku.create') }}" class="btn-tambah">
            <i class="bx bx-plus me-1"></i> Tambah Buku
        </a>
    </div>

    <!-- Grid Buku -->
    @if($bukus->count() > 0)
        <div class="book-grid">
            @foreach($bukus as $buku)
                <div class="book-card">
                    <div class="book-icon-placeholder" style="position: relative;">
                        <div class="stok-badge">Stok {{ $buku->stok }}</div>
                        <i class="bx bxs-book"></i>
                    </div>

                    <div class="book-info">
                        <h3 class="book-judul">
                            {{ Str::limit($buku->judul, 50) }}
                        </h3>

                        <div class="book-meta">
                            <i class="bx bx-category"></i>
                            <span>{{ $buku->kategoriBuku->nama_kategori ?? 'Tidak ada kategori' }}</span>
                        </div>

                        <div class="book-meta">
                            <i class="bx bx-user"></i>
                            <span>
                                @foreach($buku->pengarangs as $p)
                                    {{ $p->nama_pengarang }}{{ !$loop->last ? ', ' : '' }}
                                @endforeach
                            </span>
                        </div>

                        <div class="book-meta">
                            <i class="bx bx-calendar"></i>
                            <span>{{ $buku->tahun }}</span>
                        </div>

                        <div class="aksi">
                            <a href="{{ route('buku.show', $buku) }}" class="btn-lihat" title="Lihat">
                                <i class="bx bx-show"></i>
                            </a>
                            <a href="{{ route('buku.edit', $buku) }}" class="btn-edit" title="Edit">
                                <i class="bx bx-edit"></i>
                            </a>
                            <a class="btn-hapus" href="{{ route('buku.destroy', $buku) }}" data-confirm-delete="true"><i class="bx bx-trash "></i> </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty text-center py-5">
            <i class="bx bxs-book-open"></i>
            <h4>Belum ada buku</h4>
            <p class="text-muted">Mulai tambahkan koleksi perpustakaanmu sekarang.</p>
            <a href="{{ route('buku.create') }}" class="btn-tambah mt-3">
                <i class=""></i> Tambah Buku Pertama
            </a>
        </div>
    @endif
</div>
@endsection
