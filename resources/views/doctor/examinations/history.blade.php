@extends('layouts.app')

@section('title', 'Riwayat Pemeriksaan')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Riwayat Pemeriksaan Saya</h6>
    <a href="{{ route('doctor.create') }}" class="btn btn-primary radius-8 px-20 py-11 d-flex align-items-center gap-2">
        <iconify-icon icon="solar:stethoscope-bold" class="text-xl"></iconify-icon>
        Periksa Pasien Baru
    </a>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    @if(session('success'))
    <div class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <iconify-icon icon="solar:check-circle-bold" class="text-xl"></iconify-icon>
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
</div>

<div class="card h-100 p-0 radius-12">
    <div class="card-body p-24">
        <div class="table-responsive">
            <table class="table bordered-table sm-table mb-0" id="historyTable">
                <thead>
                    <tr>
                        <th scope="col">Waktu Periksa</th>
                        <th scope="col">Nama Pasien</th>
                        <th scope="col">Diagnosa / Catatan</th>
                        <th scope="col">Status Resep</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($examinations as $exam)
                    <tr>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-medium text-primary-900">{{ \Carbon\Carbon::parse($exam->examination_time)->format('d M Y') }}</span>
                                <span class="text-xs text-secondary-light">{{ \Carbon\Carbon::parse($exam->examination_time)->format('H:i') }} WIB</span>
                            </div>
                        </td>
                        <td>
                            <span class="text-md fw-medium text-primary-900">{{ $exam->patient_name }}</span>
                        </td>
                        <td>
                            <span class="text-secondary-light cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $exam->notes }}">
                                {{ Str::limit($exam->notes, 50) }}
                            </span>
                        </td>
                        <td>
                            @if($exam->status === 'pending')
                            <span class="bg-warning-focus text-warning-main px-14 py-4 rounded-pill fw-medium text-sm d-inline-flex align-items-center gap-1">
                                <iconify-icon icon="solar:clock-circle-linear"></iconify-icon> Menunggu Apotek
                            </span>
                            @else
                            <span class="bg-success-focus text-success-main px-14 py-4 rounded-pill fw-medium text-sm d-inline-flex align-items-center gap-1">
                                <iconify-icon icon="solar:check-circle-bold"></iconify-icon> Selesai (Served)
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($exam->status === 'pending')
                            <a href="{{ route('doctor.edit', $exam->id) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-2 radius-8">
                                <iconify-icon icon="solar:pen-new-square-linear"></iconify-icon>
                                Edit Resep
                            </a>
                            @else
                            <button type="button" class="btn btn-secondary-100 text-secondary-400 btn-sm d-inline-flex align-items-center gap-2 radius-8 cursor-not-allowed" disabled title="Resep sudah diproses apoteker">
                                <iconify-icon icon="solar:lock-keyhole-bold"></iconify-icon>
                                Terkunci
                            </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Init Toast
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function(toastEl) {
            return new bootstrap.Toast(toastEl, {
                delay: 5000
            }).show();
        });

        // 2. Init Tooltip (Bawaan Bootstrap untuk catatan panjang)
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // 3. Init DataTables
        $('#historyTable').DataTable({
            language: {
                search: "Cari Pasien:",
                lengthMenu: "Tampil _MENU_",
                zeroRecords: "Belum ada riwayat pemeriksaan.",
                info: "Hal _PAGE_ dari _PAGES_",
                paginate: {
                    next: '<iconify-icon icon="iconoir:nav-arrow-right"></iconify-icon>',
                    previous: '<iconify-icon icon="iconoir:nav-arrow-left"></iconify-icon>'
                }
            },
            order: [
                [0, 'desc']
            ], // Urutkan berdasarkan waktu terbaru
            columnDefs: [{
                    orderable: false,
                    targets: 4
                } // Matikan sorting di kolom aksi
            ]
        });
    });
</script>
@endpush