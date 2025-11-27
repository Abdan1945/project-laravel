{{-- resources/views/kategori/create.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Tambah Kategori Buku')

@section('style')
<style>
    :root {
        --primary: #6366f1;
        --primary-light: #eef2ff;
        --text: #1e293b;
        --text-muted: #64748b;
        --border: #e2e8f0;
    }

    .card-modern {
        border: none;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .card-header-custom {
        background: linear-gradient(135deg, var(--primary), #818cf8);
        padding: 1.8rem 2rem;
    }

    .header-title {
        color: #ffffff;
        font-weight: 800;
        font-size: 1.55rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        letter-spacing: -0.5px;
    }

    .form-control-custom {
        border: 1.5px solid var(--border);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    .form-control-custom:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(99,102,241,0.15);
    }

    .btn-custom {
        border-radius: 12px;
        padding: 11px 26px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-primary-custom {
        background: var(--primary);
        border: none;
        color: white;
    }
    .btn-primary-custom:hover {
        background: #5455e0;
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(99,102,241,0.35);
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-lg-6 col-xl-5">

            <div class="card card-modern">
                <div class="card-header-custom d-flex justify-content-between align-items-center">
                    <h1 class="header-title mb-0">
                        <i class="bx bx-category me-3"></i>
                        Tambah Kategori Buku
                    </h1>
                    <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-outline-light border-white">
                        <i class="bx bx-arrow-back me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-5">

                    <form action="{{ route('kategori.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="nama_kategori" class="form-label fw-semibold text-dark">
                                Nama Kategori
                            </label>
                            <input type="text"
                                   name="nama_kategori"
                                   id="nama_kategori"
                                   class="form-control form-control-custom @error('nama_kategori') is-invalid @enderror"
                                   value="{{ old('nama_kategori') }}"
                                   placeholder="Contoh: Novel, Komik, Pelajaran, Ensiklopedia"
                                   required autofocus>

                            @error('nama_kategori')
                                <div class="invalid-feedback d-block mt-2">
                                    {{ $message }}
                                </div>
                            @else
                                <small class="text-muted">Gunakan nama yang singkat dan mudah diingat</small>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap gap-3">
                            <button type="submit" class="btn btn-primary-custom btn-custom">
                                <i class="bx bx-check me-2"></i>
                                Simpan Kategori
                            </button>

                            <button type="reset" class="btn btn-outline-secondary btn-custom">
                                <i class="bx bx-reset me-2"></i>
                                Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
