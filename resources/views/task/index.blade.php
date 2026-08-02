@extends('layouts.app')

@section('title', 'Data Tugas')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">Data Tugas</h3>

            <p class="text-muted">
                Kelola seluruh tugas kepanitiaan.
            </p>

        </div>

        <a href="{{ route('task.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Tambah Tugas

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

                            <th>Nama Tugas</th>

                            <th>Kegiatan</th>

                            <th>Penanggung Jawab</th>

                            <th>Deadline</th>

                            <th>Status</th>

                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($tasks as $task)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>

                                    <strong>{{ $task->nama_task }}</strong>

                                    @if($task->deskripsi)

                                        <br>

                                        <small class="text-muted">

                                            {{ Str::limit($task->deskripsi, 50) }}

                                        </small>

                                    @endif

                                </td>

                                <td>

                                    {{ $task->activity->nama_kegiatan }}

                                </td>

                                <td>

                                    {{ $task->committee->nama ?? '-' }}

                                </td>

                                <td>

                                    {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}

                                </td>

                                <td>

                                    @php

                                        $badge = match ($task->status) {

                                            'To Do' => 'secondary',

                                            'Progress' => 'warning',

                                            'Review' => 'info',

                                            'Done' => 'success',

                                            default => 'dark'

                                        };

                                    @endphp

                                    <span class="badge bg-{{ $badge }}">

                                        {{ $task->status }}

                                    </span>

                                </td>

                                <td>

                                    <a href="{{ route('task.edit', $task) }}" class="btn btn-warning btn-sm">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <form action="{{ route('task.destroy', $task) }}" method="POST" class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus tugas ini?')">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-5">

                                    Tidak ada data tugas.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection