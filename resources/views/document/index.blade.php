@extends('layouts.app')

@section('title', 'Dokumen')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Dokumen Kegiatan

            </h3>

            <p class="text-muted">

                Kelola seluruh dokumen kegiatan kepanitiaan.

            </p>

        </div>

        <a href="{{ route('document.create') }}" class="btn btn-primary">

            <i class="bi bi-upload"></i>

            Upload Dokumen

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

                            <th>Kegiatan</th>

                            <th>Kategori</th>

                            <th>Nama File</th>

                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($documents as $document)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>

                                    {{ $document->activity->nama_kegiatan }}

                                </td>

                                <td>

                                    @php

                                        $badge = match ($document->kategori) {

                                            'Proposal' => 'primary',

                                            'TOR' => 'secondary',

                                            'RAB' => 'warning',

                                            'Rundown' => 'info',

                                            'Surat' => 'dark',

                                            'LPJ' => 'success',

                                            default => 'secondary'

                                        };

                                    @endphp

                                    <span class="badge bg-{{ $badge }}">

                                        {{ $document->kategori }}

                                    </span>

                                </td>

                                <td>

                                    <i class="bi bi-file-earmark-pdf-fill text-danger"></i>

                                    {{ basename($document->file_path) }}

                                </td>

                                <td>

                                    <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank"
                                        class="btn btn-success btn-sm">

                                        <i class="bi bi-download"></i>

                                    </a>

                                    <form action="{{ route('document.destroy', $document) }}" method="POST" class="d-inline">

                                        @csrf

                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus dokumen ini?')">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-5">

                                    Belum ada dokumen.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection