@extends('layouts.dashboard')

@section('style')
<style>
    :root {
        --primary: #696CFF;
        --soft: #f8f7ff;
        --border: #e6e6ff;
        --text: #333247;
        --gray: #77788b;
        --danger: #ff6b6b;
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
        box-shadow: 0 4px 15px rgba(105,108,255,0.3);
    }

    .btn-tambah:hover {
        background: #585BFF;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(105,108,255,0.4);
    }

    /* Grid Pengarang */
    .author-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.8rem;
    }

    .author-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.07);
        transition: all 0.35s ease;
        border: 1px solid #f0f0ff;
        position: relative;
    }

    .author-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(105,108,255,0.18);
        border-color: var(--primary);
    }

    .author-avatar {
        height: 110px;
        background: linear-gradient(135deg, var(--soft), #e6e6ff);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.8rem;
        color: var(--primary);
    }

    .author-info {
        padding: 1.6rem;
        text-align: center;
    }

    .author-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 0.5rem 0;
        line-height: 1.3;
    }

    .author-count {
        font-size: 0.9rem;
        color: var(--gray);
        margin-bottom: 1rem;
    }

    .author-actions {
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

    .btn-view { background: #f0f7ff; color: #0ea5e9; }
    .btn-edit { background: #fff4e6; color: #f59e0b; }
    .btn-delete { background: #ffe6e6; color: var(--danger); }

    .btn-view:hover { background: #dbeafe; transform: scale(1.1); }
    .btn-edit:hover { background: #fde68a; transform: scale(1.1); }
    .btn-delete:hover { background: #fecaca; transform: scale(1.1); }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #aaa;
    }

    .empty-state i {
        font-size: 6rem;
        color: #e0e0ff;
        margin-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="page-header">
        <h2 class="page-title">
            <i class="bx bx-user-voice me-2"></i> Data Pengarang
        </h2>
        <a href="{{ route('pengarang.create') }}" class="btn-tambah">
            <i class="bx bx-plus me-1"></i> Tambah Pengarang
        </a>
    </div>

    <!-- Grid Pengarang -->
    @if($pengarangs->count() > 0)
        <div class="author-grid">
            @foreach($pengarangs as $pengarang)
                <div class="author-card">
                    <div class="author-avatar">
                        <i class="bx bxs-user"></i>
                    </div>

                    <div class="author-info">
                        <h3 class="author-name">
                            {{ $pengarang->nama_pengarang }}
                        </h3>
                        <p class="author-count">
                            {{ $pengarang->bukus->count() }} buku terdaftar
                        </p>

                        <div class="author-actions">
                            <a href="{{ route('pengarang.show', $pengarang) }}" class="btn-action btn-view" title="Lihat">
                                <i class="bx bx-show"></i>
                            </a>
                            <a href="{{ route('pengarang.edit', $pengarang) }}" class="btn-action btn-edit" title="Edit">
                                <i class="bx bx-edit"></i>
                            </a>
                            <a class="btn-action btn-delete" href="{{ route('pengarang.destroy', $pengarang) }}" data-confirm-delete="true"><i class="bx bx-trash "></i> </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="bx bx-user-x"></i>
            <h4>Belum ada data pengarang</h4>
            <p class="text-muted">Tambahkan pengarang pertama untuk melengkapi koleksi perpustakaan.</p>
            <a href="{{ route('pengarang.create') }}" class="btn-tambah mt-4">
                <i class="" ></i> Tambah Pengarang Pertama
            </a>
        </div>
    @endif
</div>
@endsection
