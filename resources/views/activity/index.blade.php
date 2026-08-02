@extends('layouts.app')

@section('title', 'Data Kegiatan')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Data Kegiatan</h3>
            <p class="text-muted">
                Kelola seluruh kegiatan kepanitiaan.
            </p>
        </div>

        <a href="{{ route('activity.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Tambah Kegiatan

        </a>

    </div>


    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif


    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Nama</th>

                            <th>Jenis</th>

                            <th>Mulai</th>

                            <th>Selesai</th>

                            <th>Status</th>

                            <th width="180">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($activities as $activity)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>

                                    <strong>{{ $activity->nama_kegiatan }}</strong>

                                    <br>

                                    <small class="text-muted">

                                        {{ $activity->tema }}

                                    </small>

                                </td>

                                <td>{{ $activity->jenis_kegiatan }}</td>

                                <td>{{ $activity->tanggal_mulai }}</td>

                                <td>{{ $activity->tanggal_selesai }}</td>

                                <td>

                                    @php

                                        $badge = match ($activity->status) {

                                            'Perencanaan' => 'secondary',

                                            'Persiapan' => 'warning',

                                            'Pelaksanaan' => 'primary',

                                            'Evaluasi' => 'info',

                                            'Selesai' => 'success',

                                            default => 'dark'

                                        };

                                    @endphp

                                    <span class="badge bg-{{ $badge }}">

                                        {{ $activity->status }}

                                    </span>

                                </td>

                                <td>

                                    <a href="{{ route('activity.edit', $activity) }}" class="btn btn-warning btn-sm">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <form action="{{ route('activity.destroy', $activity) }}" method="POST" class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('Hapus kegiatan ini?')" class="btn btn-danger btn-sm">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-5">

                                    Tidak ada data kegiatan.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection