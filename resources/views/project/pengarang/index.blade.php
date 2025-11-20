@extends('layouts.dashboard')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">PENGARANG</h5>
            <a href="{{ route('pengarang.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
        </div>

        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama pengarang</th>
                        <th class="text-center" style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengarangs as $index => $pengarang)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{$pengarang->nama_pengarang }}</td>
                        <td class="text-center">
                           <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="{{ route('pengarang.show', $pengarang->id) }}" ><i class="bx bx-show me-2"></i> Show</a>
                              <a class="dropdown-item" href="{{ route('pengarang.edit', $pengarang->id) }}" ><i class="bx bx-edit-alt me-2"></i> Edit</a>
                              <form action="{{ route('pengarang.destroy', $pengarang->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                              <button type="submit" onclick="return" class="dropdown-item""><i class="bx bx-trash me-2"></i> Delete</a>
                                            </form> 
                              
                            </div>
                            </div>
                          </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data kategori.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

