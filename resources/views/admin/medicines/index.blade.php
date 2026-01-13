@extends('layouts.app')

@section('title', 'Master Data Obat')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Master Data Obat (Integrasi API)</h6>
    <button class="btn btn-secondary radius-8 px-20 py-11 d-flex align-items-center gap-2" onclick="window.location.reload()">
        <iconify-icon icon="solar:refresh-bold" class="text-xl"></iconify-icon>
        Sync Data
    </button>
</div>

<div class="card basic-data-table h-100 radius-12">
    <div class="card-header border-bottom bg-base py-16 px-24">
        <h5 class="card-title mb-0">Daftar Obat & Stok</h5>
    </div>
    <div class="card-body p-24">
        <div class="table-responsive">
            <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
                <thead>
                    <tr>
                        <th scope="col" style="width: 50px;">
                            <div class="form-check style-check d-flex align-items-center">
                                <label class="form-check-label">No</label>
                            </div>
                        </th>
                        <th scope="col">ID Obat</th>
                        <th scope="col">Nama Obat</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicines as $index => $medicine)
                    <tr>
                        <td>
                            <div class="form-check style-check d-flex align-items-center">
                                <label class="form-check-label">
                                    {{ $index + 1 }}
                                </label>
                            </div>
                        </td>
                        <td>
                            <a href="javascript:void(0)" class="text-primary-600">
                                #{{ substr($medicine['id'], 0, 8) }}...
                            </a>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <h6 class="text-md mb-0 fw-medium flex-grow-1">{{ $medicine['name'] }}</h6>
                            </div>
                        </td>
                        <td class="text-center">
                            <button type="button"
                                class="btn btn-primary-600 radius-8 px-14 py-6 text-sm d-inline-flex align-items-center gap-2 btn-price"
                                data-bs-toggle="modal"
                                data-bs-target="#priceModal"
                                data-id="{{ $medicine['id'] }}"
                                data-name="{{ $medicine['name'] }}">
                                <iconify-icon icon="solar:tag-price-bold" class="text-lg"></iconify-icon>
                                Cek Harga
                            </button>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="priceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content radius-16 border-0">
            <div class="modal-header bg-primary-50 radius-t-16 px-24 py-16">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-40-px h-40-px bg-primary-100 text-primary-600 rounded-circle d-flex justify-content-center align-items-center">
                        <iconify-icon icon="solar:history-bold" class="text-xl"></iconify-icon>
                    </div>
                    <div>
                        <h6 class="text-lg fw-semibold mb-0">Detail Harga Obat</h6>
                        <p class="text-sm text-secondary-light mb-0" id="modalMedicineName">Loading...</p>
                    </div>
                </div>
                <button type="button" class="btn-close text-secondary-light" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-24">

                <h6 class="text-sm fw-bold text-secondary-light text-uppercase mb-12">Harga Saat Ini</h6>
                <div id="activePriceContainer" class="mb-24">
                    <div class="d-flex justify-content-center py-4">
                        <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-12">
                    <h6 class="text-sm fw-bold text-secondary-light text-uppercase mb-0">Riwayat Perubahan (Arsip)</h6>
                </div>

                <div class="table-responsive border radius-12">
                    <table class="table mb-0">
                        <thead class="bg-neutral-50">
                            <tr>
                                <th class="text-secondary-light fw-medium px-16 py-12 text-sm">Nominal Lama</th>
                                <th class="text-secondary-light fw-medium px-16 py-12 text-sm">Periode Berlaku</th>
                                <th class="text-secondary-light fw-medium px-16 py-12 text-sm text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody id="historyTableBody">
                            <tr>
                                <td colspan="3" class="text-center py-3 text-sm">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer border-top-0 pt-0 pb-24 px-24 justify-content-end">
                <button type="button" class="btn btn-secondary radius-8 px-20" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let table = $('#dataTable').DataTable({
            language: {
                search: "Cari Obat:",
                lengthMenu: "Tampil _MENU_",
                zeroRecords: "Data tidak ditemukan",
                info: "Hal _PAGE_ dari _PAGES_",
                paginate: {
                    next: '<iconify-icon icon="iconoir:nav-arrow-right"></iconify-icon>',
                    previous: '<iconify-icon icon="iconoir:nav-arrow-left"></iconify-icon>'
                }
            },
            columnDefs: [{
                orderable: false,
                targets: 3
            }]
        });

        $('#dataTable tbody').on('click', '.btn-price', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');

            // Elemen DOM
            const modalTitle = document.getElementById('modalMedicineName');
            const activeContainer = document.getElementById('activePriceContainer');
            const historyBody = document.getElementById('historyTableBody');

            // Reset Tampilan Awal
            modalTitle.textContent = name;
            activeContainer.innerHTML = `
                <div class="d-flex align-items-center gap-2 p-16 radius-12 bg-neutral-50 border border-neutral-200">
                    <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                    <span class="text-sm text-secondary-light">Sedang mengambil data...</span>
                </div>`;
            historyBody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-secondary-light text-sm">Sedang mengambil data...</td></tr>';

            fetch(`/medicines/${id}/prices`)
                .then(response => response.json())
                .then(data => {
                    const activePrice = data.find(item => item.end_date.value === null);
                    const historyPrices = data;

                    // ------------------------------------------------
                    // RENDER HARGA AKTIF (BAGIAN ATAS)
                    // ------------------------------------------------
                    if (activePrice) {
                        activeContainer.innerHTML = `
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-20 radius-12 bg-success-50 border border-success-200">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="w-48-px h-48-px bg-success-100 text-success-600 rounded-circle d-flex justify-content-center align-items-center">
                                        <iconify-icon icon="solar:tag-price-bold" class="text-2xl"></iconify-icon>
                                    </div>
                                    <div>
                                        <h5 class="text-success-700 fw-bold mb-1">
                                            Rp ${new Intl.NumberFormat('id-ID').format(activePrice.unit_price)}
                                        </h5>
                                        <div class="d-flex align-items-center gap-2 text-sm text-success-600">
                                            <iconify-icon icon="solar:calendar-check-linear"></iconify-icon>
                                            <span>Berlaku sejak: <strong>${activePrice.start_date.formatted}</strong></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="bg-success-600 text-white px-12 py-6 radius-8 text-sm fw-semibold d-flex align-items-center gap-1">
                                    <iconify-icon icon="solar:check-circle-bold"></iconify-icon> Aktif
                                </span>
                            </div>
                        `;
                    } else {
                        activeContainer.innerHTML = `
                            <div class="p-16 radius-12 bg-danger-50 border border-danger-100 text-center">
                                <iconify-icon icon="solar:danger-circle-bold" class="text-danger-500 text-xl mb-1"></iconify-icon>
                                <p class="text-danger-600 fw-medium mb-0">Tidak ada harga aktif saat ini.</p>
                            </div>
                        `;
                    }

                    // ------------------------------------------------
                    // RENDER TABEL HISTORY (BAGIAN BAWAH)
                    // ------------------------------------------------
                    historyBody.innerHTML = ''; // Clear loading

                    if (historyPrices.length === 0) {
                        historyBody.innerHTML = `
                    <tr>
                        <td colspan="3" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center gap-2 opacity-50">
                                <iconify-icon icon="solar:box-minimalistic-linear" class="text-3xl"></iconify-icon>
                                <span class="text-sm">Belum ada arsip riwayat harga.</span>
                            </div>
                        </td>
                    </tr>`;
                    } else {
                        // Urutkan dari yang paling baru diarsipkan
                        historyPrices.sort((a, b) => new Date(b.start_date.value) - new Date(a.start_date.value));

                        historyPrices.forEach(price => {
                            const startDate = price.start_date.formatted;
                            const endDate = price.end_date.value ? price.end_date.formatted : 'Sekarang';
                            const isActive = price.end_date.value === null;

                            const statusBadge = isActive ?
                                `<span class="bg-success-focus text-success-main px-14 py-6 radius-8 fw-semibold text-xs d-inline-flex align-items-center gap-1" style="padding: 20px;">
                                    <iconify-icon icon="solar:check-circle-bold"></iconify-icon> Aktif
                                </span>` :
                                `<span class="bg-neutral-200 text-neutral-600 px-14 py-6 radius-8 fw-medium text-xs d-inline-flex align-items-center gap-1" style="padding: 20px;">
                                    <iconify-icon icon="solar:archive-linear"></iconify-icon> Arsip
                                </span>`;

                            const rowClass = isActive ? 'bg-success-50' : '';
                            const row = `
                                <tr class="hover-bg-neutral-50 transition-1">
                                    <td class="px-16 py-12">
                                        <span class="text-secondary-light text-sm fw-medium">Rp ${new Intl.NumberFormat('id-ID').format(price.unit_price)}</span>
                                    </td>
                                    <td class="px-16 py-12">
                                        <div class="d-flex flex-column">
                                            <span class="text-xs text-secondary-light">
                                                ${startDate} s/d
                                            </span>
                                            <span class="text-sm fw-medium text-primary-900">
                                                ${endDate}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-16 py-12 text-end">
                                        ${statusBadge}
                                    </td>
                                </tr>
                            `;
                            historyBody.innerHTML += row;
                        });
                    }
                })
                .catch(error => {
                    activeContainer.innerHTML = `<div class="alert alert-danger">Gagal memuat data.</div>`;
                    historyBody.innerHTML = '';
                    console.error(error);
                });
        });
    });
</script>
@endpush