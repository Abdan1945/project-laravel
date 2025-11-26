@extends('layouts.dashboard')

@section('content')




<div class="fade-container">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tabel</span> Buku</h4>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Buku</h5>
            <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Pengarang</th>
                        <th>Stok</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bukus as $index => $buku)
                        <tr class="fade-row fade-row-{{ $index + 1 }}">
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $buku->judul }}</td>

                            <td>{{ $buku->kategoriBuku->nama_kategori ?? '-' }}</td>

                            <td>
                                @if ($buku->pengarangs->isNotEmpty())
                                    @foreach ($buku->pengarangs as $pengarang)
                                        {{ $pengarang->nama_pengarang }} <br>
                                    @endforeach
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>

                            <td>{{ $buku->stok }}</td>
                            <td>{{ $buku->tahun }}</td>

                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>

                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('buku.show', $buku->id) }}">
                                            <i class="bx bx-show me-2"></i> Show
                                        </a>

                                        <a class="dropdown-item" href="{{ route('buku.edit', $buku->id) }}">
                                            <i class="bx bx-edit-alt me-2"></i> Edit
                                        </a>

                                        <a href="{{ route('buku.destroy', $buku->id) }}"
                                           class="dropdown-item"
                                           data-confirm-delete="true">
                                            <i class="bx bx-trash me-2"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="fade-row">
                            <td colspan="7" class="text-muted text-center py-4">
                                Tidak ada data buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

@endsection
