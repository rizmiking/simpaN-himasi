@extends('layouts.app')

@section('title', 'Data Kepanitiaan')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Data Kepanitiaan</h3>
            <p class="text-muted">
                Kelola seluruh anggota kepanitiaan.
            </p>
        </div>

        <a href="{{ route('committee.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Tambah Panitia

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    @endif

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>No</th>

                            <th>Nama</th>

                            <th>NIM</th>

                            <th>Kegiatan</th>

                            <th>Divisi</th>

                            <th>Jabatan</th>

                            <th>No HP</th>

                            <th width="160">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($committees as $committee)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>

                                    <strong>{{ $committee->nama }}</strong>

                                </td>

                                <td>{{ $committee->nim }}</td>

                                <td>

                                    <span class="badge bg-primary">

                                        {{ $committee->activity->nama_kegiatan }}

                                    </span>

                                </td>

                                <td>{{ $committee->divisi }}</td>

                                <td>{{ $committee->jabatan }}</td>

                                <td>{{ $committee->no_hp }}</td>

                                <td>

                                    <a href="{{ route('committee.edit', $committee) }}" class="btn btn-warning btn-sm">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <form action="{{ route('committee.destroy', $committee) }}" method="POST" class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="text-center py-5">

                                    Tidak ada data panitia.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection