@extends('layouts.dashboard')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="texti-muted fw-lght"> Tabel Buku</span> </h4>
<div class="card">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="card-header">Daftar Buku</h5>
        <a href="{{ route('buku.create') }}" class="btn btn-primary ">Tambah Data</a>
                
            </div>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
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
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $buku->judul }}</td>
                                <td>{{ $buku->kategoriBuku->nama_kategori ?? '-' }}</td>
                                <td>
                                    @if($buku->pengarangs->isNotEmpty())
                                        @foreach ($buku->pengarangs as $pengarang)
                                                {{ $pengarang->nama_pengarang  }}<br>
                                        @endforeach
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>
                                <td>{{ $buku->stok }}</td>
                                <td>{{ $buku->tahun }}</td>
                               <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="{{ route('buku.show', $buku->id) }}" ><i class="bx bx-show me-2"></i> Show</a>
                              <a class="dropdown-item" href="{{ route('buku.edit', $buku->id) }}" ><i class="bx bx-edit-alt me-2"></i> Edit</a>
                              <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                              <button class="dropdown-item""><i class="bx bx-trash me-2"></i> Delete</button>
                                            </form> 
                              
                            </div>
                          </div>
                        </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-muted text-center py-4">
                                    Tidak ada data buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            

@endsection
