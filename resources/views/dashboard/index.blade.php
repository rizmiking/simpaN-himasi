@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Dashboard</h2>
                <p class="text-muted mb-0">
                    Selamat datang di Sistem Manajemen Kepanitiaan
                </p>
            </div>

            <div class="text-end">
                <span class="badge bg-success px-3 py-2">
                    {{ now()->format('d F Y') }}
                </span>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted">
                                    Total Kegiatan
                                </small>

                                <h2 class="fw-bold text-primary mt-2">
                                    {{ $totalActivities }}
                                </h2>
                            </div>

                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                style="width:60px;height:60px;">
                                <i class="bi bi-calendar-event text-primary fs-3"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted">
                                    Total Panitia
                                </small>

                                <h2 class="fw-bold text-success mt-2">
                                    {{ $totalCommittees }}
                                </h2>
                            </div>

                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                style="width:60px;height:60px;">
                                <i class="bi bi-people-fill text-success fs-3"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted">
                                    Total Tugas
                                </small>

                                <h2 class="fw-bold text-warning mt-2">
                                    {{ $totalTasks }}
                                </h2>
                            </div>

                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                style="width:60px;height:60px;">
                                <i class="bi bi-list-check text-warning fs-3"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted">
                                    Total Dokumen
                                </small>

                                <h2 class="fw-bold text-danger mt-2">
                                    {{ $totalDocuments }}
                                </h2>
                            </div>

                            <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                style="width:60px;height:60px;">
                                <i class="bi bi-folder-fill text-danger fs-3"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- Monitoring --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0">

                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        Monitoring Kegiatan
                    </h5>

                    <span class="badge bg-primary">
                        {{ $activeActivities->count() }} Kegiatan Aktif
                    </span>
                </div>

            </div>

            <div class="card-body">

                @forelse($activeActivities as $activity)

                    @php
                        $totalTask = $activity->tasks->count();
                        
                        // REVISI: Menggunakan status 'Done' sesuai dengan rancangan tabel Task
                        $doneTask = $activity->tasks->where('status', 'Done')->count();

                        $progress = $totalTask > 0
                            ? round(($doneTask / $totalTask) * 100)
                            : 0;

                        // REVISI: Status sesuai dengan Enum di database
                        switch ($activity->status) {
                            case 'Perencanaan': $badge = 'secondary'; break;
                            case 'Persiapan': $badge = 'info'; break;
                            case 'Pelaksanaan': $badge = 'primary'; break;
                            case 'Evaluasi': $badge = 'warning'; break;
                            default: $badge = 'success';
                        }
                    @endphp

                    <div class="mb-4">

                        <div class="d-flex justify-content-between">

                            <div>
                                {{-- REVISI: Menggunakan 'nama_kegiatan' --}}
                                <h6 class="fw-bold mb-1">
                                    {{ $activity->nama_kegiatan }}
                                </h6>

                                <span class="badge bg-{{ $badge }}">
                                    {{ $activity->status }}
                                </span>

                            </div>

                            <div class="text-end">

                                <small class="text-muted">
                                    {{ $doneTask }} / {{ $totalTask }} tugas
                                </small>

                                <div class="fw-bold">
                                    {{ $progress }}%
                                </div>

                            </div>

                        </div>

                        <div class="progress mt-2" style="height:10px;">
                            <div class="progress-bar
                                    @if($progress >= 100)
                                        bg-success
                                    @elseif($progress >= 60)
                                        bg-primary
                                    @elseif($progress >= 30)
                                        bg-warning
                                    @else
                                        bg-danger
                                    @endif" style="width:{{ $progress }}%">
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <i class="bi bi-check-circle fs-1 text-success"></i>

                        <h5 class="mt-3">
                            Tidak ada kegiatan aktif
                        </h5>

                        <p class="text-muted mb-0">
                            Semua kegiatan telah selesai.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>
@endsection