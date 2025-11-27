@extends('layouts.dashboard')

@section('style')
<style>
    :root {
        --primary: #2563eb;
        --soft: #eff6ff;
        --border: #dbeafe;
        --text: #1e293b;
        --gray: #64748b;
        --danger: #ef4444;
    }

    .page-header {
        background: white;
        padding: 1.8rem 2rem;
        border-radius: 18px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.06);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #f0f0ff;
    }

    .page-title {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--text);
        margin: 0;
    }

    .btn-tambah {
        background: var(--primary);
        color: white;
        padding: 0.75rem 1.6rem;
        border-radius: 14px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(37,99,235,0.3);
    }

    .btn-tambah:hover {
        background: #1d4ed8;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(37,99,235,0.4);
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.8rem;
    }

    .category-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.07);
        transition: all 0.35s ease;
        border: 1px solid #f0f0ff;
    }

    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(37,99,235,0.18);
        border-color: var(--primary);
    }

    .category-avatar {
        height: 110px;
        background: linear-gradient(135deg, var(--soft), #bfdbfe);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.8rem;
        color: var(--primary);
    }

    .category-info {
        padding: 1.6rem;
        text-align: center;
    }

    .category-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 0.5rem 0;
        line-height: 1.3;
    }

    .category-count {
        font-size: 0.9rem;
        color: var(--gray);
        margin-bottom: 1rem;
    }

    .category-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 1rem;
    }

    .btn-action {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        transition: all 0.25s;
        border: none;
    }

    .btn-view   { background: #f0f7ff; color: #0ea5e9; }
    .btn-edit   { background: #fff4e6; color: #f59e0b; }
    .btn-delete { background: #ffe6e6; color: var(--danger); }

    .btn-action:hover {
        transform: scale(1.12);
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #aaa;
    }

    .empty-state i {
        font-size: 6rem;
        color: #e0e7ff;
        margin-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="page-header">
        <h2 class="page-title">
            Kategori Buku
        </h2>
        <a href="{{ route('kategori.create') }}" class="btn-tambah">
            Tambah Kategori
        </a>
    </div>

    <!-- Grid Kategori -->
    @if($kategoris->count() > 0)
        <div class="category-grid">
            @foreach($kategoris as $kategori)
                <div class="category-card">
                    <div class="category-avatar">
                        <i class="bx bx-bookmark"></i>
                    </div>

                    <div class="category-info">
                        <h3 class="category-name">
                            {{ $kategori->nama_kategori }}
                        </h3>
                        <p class="category-count">
                            {{ $kategori->bukus->count() }} buku
                        </p>

                        <!-- Aksi Rapi – Tanpa Script, Pakai Form + Confirm Biasa -->
                        <div class="category-actions">
                            <a href="{{ route('kategori.show', $kategori) }}" class="btn-action btn-view" title="Lihat">
                                <i class="bx bx-show"></i>
                            </a>
                            <a href="{{ route('kategori.edit', $kategori) }}" class="btn-action btn-edit" title="Edit">
                                <i class="bx bx-edit"></i>
                            </a>
                            <a class="btn-action btn-delete" href="{{ route('kategori.destroy', $kategori) }}" data-confirm-delete="true"><i class="bx bx-trash "></i> </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="bx bx-folder-open"></i>
            <h4>Belum ada kategori buku</h4>
            <p class="text-muted">Tambahkan kategori pertama untuk mengelompokkan koleksi buku.</p>
            <a href="{{ route('kategori.create') }}" class="btn-tambah mt-4">
                Tambah Kategori Pertama
            </a>
        </div>
    @endif
</div>
@endsection
