@extends('layouts.app')

@section('title', 'Kasir & Farmasi')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Kasir & Penyerahan Obat</h6>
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
    @if(session('error'))
    <div class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <iconify-icon icon="solar:danger-circle-bold" class="text-xl"></iconify-icon>
                {{ session('error') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
</div>

<div class="card h-100 radius-12">
    <div class="card-body p-24">
        <div class="table-responsive">
            <table class="table bordered-table sm-table mb-0" id="pharmacyTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>Status</th>
                        <th>Total Tagihan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($examinations as $exam)
                    <tr>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-medium text-primary-900">{{ $exam->created_at->format('d/m/Y') }}</span>
                                <span class="text-xs text-secondary-light">{{ $exam->created_at->format('H:i') }}</span>
                            </div>
                        </td>
                        <td>
                            <h6 class="text-md mb-0 fw-medium">{{ $exam->patient_name }}</h6>
                            <span class="text-xs text-secondary-light" id="doctor-{{ $exam->id }}">
                                Dr. {{ $exam->user->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            @if($exam->status === 'pending')
                            <span class="bg-warning-focus text-warning-main px-14 py-4 rounded-pill fw-medium text-sm p-3">
                                Menunggu Pembayaran
                            </span>
                            @else
                            <span class="bg-success-focus text-success-main px-14 py-4 rounded-pill fw-medium text-sm p-3">
                                Lunas / Selesai
                            </span>
                            @endif
                        </td>
                        <td>
                            <h6 class="text-primary-600 mb-0 fw-bold">Rp {{ number_format($exam->total_bill, 0, ',', '.') }}</h6>
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <button type="button"
                                    class="btn btn-warning btn-sm radius-8 d-flex align-items-center gap-1 btn-detail-resep text-white"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailResepModal"
                                    data-patient="{{ $exam->patient_name }}"
                                    data-doctor="{{ $exam->user->name ?? '-' }}"
                                    data-date="{{ $exam->created_at->format('d F Y, H:i') }}"
                                    data-details="{{ json_encode($exam->prescriptionDetails) }}">
                                    <iconify-icon icon="solar:eye-bold"></iconify-icon>
                                    Detail
                                </button>

                                @if($exam->status === 'pending')
                                <button type="button"
                                    class="btn btn-primary btn-sm radius-8 d-flex align-items-center gap-1 btn-pay"
                                    data-bs-toggle="modal"
                                    data-bs-target="#paymentModal"
                                    data-id="{{ $exam->id }}"
                                    data-patient="{{ $exam->patient_name }}"
                                    data-total="Rp {{ number_format($exam->total_bill, 0, ',', '.') }}"
                                    data-url="{{ route('pharmacist.serve', $exam->id) }}"
                                    data-details="{{ json_encode($exam->prescriptionDetails) }}">
                                    <iconify-icon icon="solar:wallet-money-bold"></iconify-icon>
                                    Bayar
                                </button>
                                @else
                                <a href="{{ route('pharmacist.print', $exam->id) }}" class="btn btn-secondary btn-sm radius-8 d-flex align-items-center gap-1" target="_blank">
                                    <iconify-icon icon="solar:printer-bold"></iconify-icon>
                                    Cetak
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-16">
            <div class="modal-header bg-primary-50">
                <h6 class="modal-title">Konfirmasi Pembayaran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="paymentForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body p-24">
                    <div class="text-center mb-4">
                        <span class="text-secondary-light">Total Tagihan Pasien</span>
                        <h2 class="text-primary-600 fw-bold mt-2" id="modalTotal">Rp 0</h2>
                        <span class="badge bg-primary-50 text-primary-600 radius-8 px-12 py-6 mt-2" id="modalPatient">Nama Pasien</span>
                    </div>

                    <div class="table-responsive border radius-8 mb-0">
                        <table class="table table-sm mb-0">
                            <thead class="bg-neutral-50">
                                <tr>
                                    <th class="ps-3">Obat</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end pe-3">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="modalDetailsBody">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 justify-content-center pb-24">
                    <button type="button" class="btn btn-secondary radius-8 px-20" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success radius-8 px-20 d-flex align-items-center gap-2">
                        <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                        Terima Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="detailResepModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content radius-16 overflow-hidden">
            <div class="modal-header bg-primary-600 text-white border-0">
                <div class="d-flex align-items-center gap-2">
                    <iconify-icon icon="solar:document-medicine-bold" class="text-2xl"></iconify-icon>
                    <h6 class="modal-title text-white mb-0">Detail Resep Obat</h6>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <div class="bg-primary-50 p-24">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="w-48 h-48 radius-circle bg-white d-flex justify-content-center align-items-center text-primary-600 text-xl shadow-sm">
                                    <iconify-icon icon="solar:user-bold"></iconify-icon>
                                </div>
                                <div>
                                    <span class="text-secondary-light text-xs d-block mb-1">Nama Pasien</span>
                                    <h6 class="text-primary-900 fw-bold mb-0" id="detailPatientName">-</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 border-start-md">
                            <div class="d-flex align-items-center gap-3 ps-md-3">
                                <div class="w-48 h-48 radius-circle bg-white d-flex justify-content-center align-items-center text-success-600 text-xl shadow-sm">
                                    <iconify-icon icon="solar:stethoscope-bold"></iconify-icon>
                                </div>
                                <div>
                                    <span class="text-secondary-light text-xs d-block mb-1">Dokter Pemeriksa</span>
                                    <h6 class="text-primary-900 fw-bold mb-0" id="detailDoctorName">-</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-top border-primary-100 d-flex gap-2 align-items-center text-sm text-secondary-light">
                        <iconify-icon icon="solar:calendar-bold"></iconify-icon>
                        <span id="detailDate">-</span>
                    </div>
                </div>

                <div class="p-24">
                    <h6 class="text-md fw-bold mb-3 d-flex align-items-center gap-2">
                        <iconify-icon icon="solar:pill-bold" class="text-primary-600"></iconify-icon>
                        Daftar Obat Resep
                    </h6>

                    <div class="table-responsive radius-12 border border-gray-200">
                        <table class="table table-hover mb-0">
                            <thead class="bg-neutral-50">
                                <tr>
                                    <th class="py-3 px-3 text-secondary-light fw-medium">Nama Obat</th>
                                    <th class="py-3 px-3 text-secondary-light fw-medium text-center">Jumlah</th>
                                    <th class="py-3 px-3 text-secondary-light fw-medium text-end">Harga Satuan</th>
                                    <th class="py-3 px-3 text-secondary-light fw-medium text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="detailResepBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top-0 pt-0 pb-24 px-24">
                <button type="button" class="btn btn-secondary w-100 radius-8" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    document.addEventListener('DOMContentLoaded', function() {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function(toastEl) {
            return new bootstrap.Toast(toastEl, {
                delay: 5000
            }).show();
        });

        $('#pharmacyTable').DataTable({
            order: [
                [0, 'desc']
            ]
        });

        $(document).on('click', '.btn-pay', function() {
            const id = $(this).data('id');
            const patient = $(this).data('patient');
            const total = $(this).data('total');
            const url = $(this).data('url');
            const details = $(this).data('details');

            $('#modalPatient').text(patient);
            $('#modalTotal').text(total);
            $('#paymentForm').attr('action', url);

            const tbody = $('#modalDetailsBody');
            tbody.empty();

            details.forEach(item => {
                const subtotal = item.quantity * item.price_at_time;
                const fmtSubtotal = new Intl.NumberFormat('id-ID').format(subtotal);
                // Handle null medicine (jika obat dihapus master datanya)
                const medName = item.medicine ? item.medicine.name : 'Unknown';

                const row = `
                    <tr>
                        <td class="ps-3 text-sm">${medName}</td>
                        <td class="text-end text-sm">${item.quantity}</td>
                        <td class="text-end pe-3 text-sm fw-medium">Rp ${fmtSubtotal}</td>
                    </tr>
                `;
                tbody.append(row);
            });
        });
    });

    $(document).on('click', '.btn-detail-resep', function() {
        const patient = $(this).data('patient');
        const doctor = $(this).data('doctor');
        const date = $(this).data('date');
        const details = $(this).data('details');

        // Set Header Info
        $('#detailPatientName').text(patient);
        $('#detailDoctorName').text(doctor);
        $('#detailDate').text(date);

        // Set Table Body
        const tbody = $('#detailResepBody');
        tbody.empty();

        if (details.length === 0) {
            tbody.append(`<tr><td colspan="4" class="text-center py-4 text-secondary-light">Tidak ada data resep</td></tr>`);
        } else {
            details.forEach(item => {
                const medName = item.medicine ? item.medicine.name : '<span class="text-danger">Item Dihapus</span>';
                const price = new Intl.NumberFormat('id-ID').format(item.price_at_time);
                const subtotal = new Intl.NumberFormat('id-ID').format(item.quantity * item.price_at_time);

                const row = `
                <tr>
                    <td class="px-3 py-3">
                        <span class="fw-bold text-primary-900 d-block">${medName}</span>
                    </td>
                    <td class="px-3 py-3 text-center">
                        <span class="badge bg-primary-50 text-primary-600 radius-4 px-2 py-1 p-3">${item.quantity}</span>
                    </td>
                    <td class="px-3 py-3 text-end text-secondary-light">Rp ${price}</td>
                    <td class="px-3 py-3 text-end fw-bold text-primary-900">Rp ${subtotal}</td>
                </tr>
            `;
                tbody.append(row);
            });
        }
    });
</script>
@endpush