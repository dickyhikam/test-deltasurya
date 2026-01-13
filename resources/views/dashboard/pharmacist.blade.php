@extends('layouts.app')

@section('title', 'Pharmacist Workspace')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Instalasi Farmasi</h6>
</div>

<div class="row gy-4 mb-24">
    <div class="col-xxl-4 col-sm-6">
        <div class="card shadow-none border bg-gradient-start-5 h-100">
            <div class="card-body p-20">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <p class="fw-medium text-primary-light mb-1">Antrian Resep (Pending)</p>
                        <h6 class="mb-0">{{ $pendingCount }}</h6>
                    </div>
                    <div class="w-50-px h-50-px bg-red rounded-circle d-flex justify-content-center align-items-center">
                        <iconify-icon icon="solar:bell-bing-bold" class="text-white text-2xl mb-0"></iconify-icon>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-4 col-sm-6">
        <div class="card shadow-none border bg-gradient-start-3 h-100">
            <div class="card-body p-20">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <p class="fw-medium text-primary-light mb-1">Resep Selesai Hari Ini</p>
                        <h6 class="mb-0">{{ $servedToday }}</h6>
                    </div>
                    <div class="w-50-px h-50-px bg-info rounded-circle d-flex justify-content-center align-items-center">
                        <iconify-icon icon="solar:check-circle-bold" class="text-white text-2xl mb-0"></iconify-icon>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-4 col-sm-6">
        <div class="card h-100">
            <div class="card-body p-20">

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <p class="fw-medium text-primary-light mb-0">Obat Terakhir Keluar</p>
                    <div class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-flex justify-content-center align-items-center">
                        <iconify-icon icon="solar:history-bold" class="text-lg"></iconify-icon>
                    </div>
                </div>

                <ul class="list-unstyled mb-0 d-flex flex-column gap-3 custom-scrollbar"
                    style="max-height: 100px; overflow-y: auto; padding-right: 8px;">
                    @forelse($recentSales as $sale)
                    <li class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <div class="w-32-px h-32-px radius-8 bg-primary-50 text-primary-600 d-flex justify-content-center align-items-center flex-shrink-0">
                                <iconify-icon icon="solar:pill-bold"></iconify-icon>
                            </div>

                            <div>
                                <h6 class="text-sm fw-semibold text-primary-900 mb-0">
                                    {{ $sale->medicine->name ?? 'Item Dihapus' }}
                                </h6>
                                <span class="text-xs text-secondary-light">
                                    Terjual: <span class="fw-medium text-primary-600">{{ $sale->quantity }} {{ $sale->medicine->unit ?? 'Pcs' }}</span>
                                </span>
                            </div>
                        </div>

                        <span class="text-xs text-secondary-light text-end">
                            {{ $sale->created_at->diffForHumans() }}
                        </span>
                    </li>
                    @empty
                    <li class="text-center py-4">
                        <span class="text-xs text-secondary-light">Belum ada transaksi hari ini</span>
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-bottom px-24 py-20">
                <h6 class="text-lg mb-0">Antrian Resep Masuk</h6>
            </div>
            <div class="card-body p-24">
                <div class="table-responsive">
                    <table class="table bordered-table mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Waktu Masuk</th>
                                <th scope="col">Nama Pasien</th>
                                <th scope="col">Dokter Perujuk</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingQueue as $item)
                            <tr>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium">{{ \Carbon\Carbon::parse($item->examination_time)->format('H:i') }}</span>
                                        <span class="text-xs text-secondary-light">{{ \Carbon\Carbon::parse($item->examination_time)->diffForHumans() }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-primary-900">{{ $item->patient_name }}</span>
                                </td>
                                <td>{{ $item->user->name ?? 'Dokter Umum' }}</td>
                                <td>
                                    <span class="bg-danger-focus text-danger-main px-16 py-4 rounded-pill fw-medium text-xs">
                                        Menunggu Obat
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <button type="button"
                                            class="btn btn-info btn-sm radius-8 d-flex align-items-center gap-1 btn-detail-resep text-white"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailResepModal"
                                            data-patient="{{ $item->patient_name }}"
                                            data-doctor="Dr. {{ $item->user->name ?? '-' }}"
                                            data-date="{{ \Carbon\Carbon::parse($item->created_at)->format('d F Y, H:i') }}"
                                            data-details="{{ json_encode($item->prescriptionDetails) }}">
                                            <iconify-icon icon="solar:eye-bold"></iconify-icon>
                                            Detail
                                        </button>

                                        <form action="{{ route('pharmacist.serve', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary btn-sm radius-8 d-inline-flex align-items-center gap-2">
                                                <iconify-icon icon="solar:box-minimalistic-bold"></iconify-icon>
                                                Proses
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <iconify-icon icon="solar:clipboard-check-linear" class="text-6xl text-neutral-300 mb-3"></iconify-icon>
                                        <h6 class="text-secondary-light">Tidak ada antrian resep saat ini.</h6>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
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
    $(document).on('click', '.btn-detail-resep', function() {
        const patient = $(this).data('patient');
        const doctor = $(this).data('doctor');
        const date = $(this).data('date');
        const details = $(this).data('details');

        $('#detailPatientName').text(patient);
        $('#detailDoctorName').text(doctor);
        $('#detailDate').text(date);

        const tbody = $('#detailResepBody');
        tbody.empty();

        if (!details || details.length === 0) {
            tbody.append(`<tr><td colspan="4" class="text-center py-4 text-secondary-light">Tidak ada data resep</td></tr>`);
        } else {
            details.forEach(item => {
                const medName = item.medicine ? item.medicine.name : '<span class="text-danger fst-italic">Data Obat Dihapus</span>';
                const price = new Intl.NumberFormat('id-ID').format(item.price_at_time || 0);
                const subtotal = new Intl.NumberFormat('id-ID').format((item.quantity * item.price_at_time) || 0);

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