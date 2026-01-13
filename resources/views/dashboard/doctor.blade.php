@extends('layouts.app')

@section('title', 'Doctor Workspace')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Ruang Praktik Dokter</h6>
    <a href="{{ route('doctor.create') }}" class="btn btn-primary radius-8 px-20 py-11 d-flex align-items-center gap-2">
        <iconify-icon icon="solar:stethoscope-bold" class="text-xl"></iconify-icon>
        Mulai Pemeriksaan Baru
    </a>
</div>

<div class="row gy-4">
    <div class="col-xxl-8 col-lg-12">
        <div class="card h-100">
            <div class="card-body p-24">
                <div class="d-flex align-items-center justify-content-between mb-16">
                    <h6 class="text-lg mb-0">Pasien Terakhir Diperiksa</h6>
                </div>
                <div class="table-responsive">
                    <table class="table bordered-table sm-table mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Nama Pasien</th>
                                <th scope="col">Waktu</th>
                                <th scope="col">Tanda Vital (Tensi)</th>
                                <th scope="col" class="text-center">Status Obat</th>
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentExaminations as $exam)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="w-32-px h-32-px bg-primary-50 text-primary-600 rounded-circle d-flex justify-content-center align-items-center me-2">
                                            <span class="fw-bold">{{ substr($exam->patient_name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="text-sm mb-0 fw-medium">{{ $exam->patient_name }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($exam->examination_time)->format('H:i') }}</td>
                                <td>{{ $exam->systole }}/{{ $exam->diastole }} mmHg</td>
                                <td class="text-center">
                                    @if($exam->status === 'pending')
                                    <span class="bg-warning-focus text-warning-main px-16 py-4 rounded-pill fw-medium text-xs">Menunggu</span>
                                    @else
                                    <span class="bg-success-focus text-success-main px-16 py-4 rounded-pill fw-medium text-xs">Selesai</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($exam->status === 'pending')
                                    <a href="{{ route('doctor.edit', $exam->id) }}" class="btn btn-outline-primary btn-sm py-1 px-2">
                                        Edit Resep
                                    </a>
                                    @else
                                    <button class="btn btn-secondary btn-sm py-1 px-2" disabled>Locked</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Belum ada pasien hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-4 col-lg-12">
        <div class="row gy-4">
            <div class="col-12">
                <div class="card shadow-none border bg-gradient-start-1 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Total Pasien Hari Ini</p>
                                <h6 class="mb-0">{{ $todayPatients }}</h6>
                            </div>
                            <div class="w-50-px h-50-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="solar:user-bold" class="text-white text-2xl mb-0"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="mb-3">Quick Shortcuts</h6>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-secondary d-flex justify-content-between align-items-center">
                                <span>Lihat Jadwal Praktik</span>
                                <iconify-icon icon="solar:calendar-outline"></iconify-icon>
                            </button>
                            <button class="btn btn-outline-secondary d-flex justify-content-between align-items-center">
                                <span>Database Obat</span>
                                <iconify-icon icon="solar:pill-outline"></iconify-icon>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection