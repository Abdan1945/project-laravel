@extends('layouts.dashboard')

@section('content')

<div class="container mt-4 fade-in">

    <div class="card card-modern fade-in">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 header-title">
                <i class="bx bx-user me-2"></i>PENGARANG
            </h5>
            <a href="{{ route('pengarang.create') }}" class="btn btn-primary btn-sm btn-add">
                <i class="bx bx-plus"></i> Tambah Data
            </a>
        </div>

        <div class="card-body fade-in">

            <table class="table table-hover align-middle table-modern">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Pengarang</th>
                        <th class="text-center" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengarangs as $index => $pengarang)
                    <tr>
                        <td class="fw-bold">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $pengarang->nama_pengarang }}</td>

                        <td class="text-center">
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded fs-4"></i>
                                </button>

                                <div class="dropdown-menu shadow-sm border-0 rounded-3">
                                    <a class="dropdown-item" href="{{ route('pengarang.show', $pengarang->id) }}">
                                        <i class="bx bx-show me-2"></i> Show
                                    </a>

                                    <a class="dropdown-item" href="{{ route('pengarang.edit', $pengarang->id) }}">
                                        <i class="bx bx-edit-alt me-2"></i> Edit
                                    </a>

                                    <a href="{{ route('pengarang.destroy', $pengarang->id) }}"
                                       class="dropdown-item text-danger"
                                       data-confirm-delete="true">
                                        <i class="bx bx-trash me-2"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            <i class="bx bx-folder-open fs-3 d-block mb-1"></i>
                            Belum ada data pengarang.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
