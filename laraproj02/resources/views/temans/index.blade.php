@extends('template1')

@section('title', 'List Data Teman')

@section('konten')

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">List Data Teman</h4>
        <!-- Tombol Tambah Data -->
        <a href="{{ route('temans.create') }}" class="btn btn-light btn-sm">+ Tambah Data</a>
    </div>

    <div class="card-body">

        {{-- Notifikasi sukses --}}
        @if(session('sukses'))
            <div class="alert alert-success">
                {{ session('sukses') }}
            </div>
        @endif

        <table class="table table-bordered table-striped table-hover mt-3">
            <thead class="table-primary">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Teman</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($dta as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->nama }}</td>
                    <td>
                        <a href="{{ route('temans.edit', $d->id) }}" class="btn btn-sm btn-warning">
                            Ubah
                        </a>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('temans.destroy', $d->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection
