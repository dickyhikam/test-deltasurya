@extends('layouts.app')

@section('title', 'Stok Obat')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Manajemen Stok & Inventaris</h6>
    <button type="button" class="btn btn-primary radius-8 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#medicineModal" id="btnAdd">
        <iconify-icon icon="solar:add-circle-bold" class="text-xl"></iconify-icon>
        Tambah Obat Baru
    </button>
</div>

<div class="row gy-4 mb-24">
    <div class="col-xxl-3 col-sm-6">
        <div class="card p-20 shadow-none border bg-gradient-start-1 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="fw-medium text-primary-light mb-1">Total Item Obat</p>
                    <h6 class="mb-0">{{ $totalMedicines ?? 0 }} Item</h6>
                </div>
                <div class="w-48 h-48 bg-primary-100 text-primary-600 rounded-circle d-flex justify-content-center align-items-center">
                    <iconify-icon icon="solar:pill-bold" class="text-2xl"></iconify-icon>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card p-20 shadow-none border bg-gradient-start-4 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="fw-medium text-primary-light mb-1">Stok Menipis</p>
                    <h6 class="mb-0 text-warning-main">{{ $lowStockCount ?? 0 }} Item</h6>
                </div>
                <div class="w-48 h-48 bg-warning-focus text-warning-main rounded-circle d-flex justify-content-center align-items-center">
                    <iconify-icon icon="solar:danger-triangle-bold" class="text-2xl"></iconify-icon>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card p-20 shadow-none border bg-gradient-start-5 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="fw-medium text-primary-light mb-1">Stok Habis</p>
                    <h6 class="mb-0 text-danger-main">{{ $outOfStockCount ?? 0 }} Item</h6>
                </div>
                <div class="w-48 h-48 bg-danger-focus text-danger-main rounded-circle d-flex justify-content-center align-items-center">
                    <iconify-icon icon="solar:forbidden-circle-bold" class="text-2xl"></iconify-icon>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card p-20 shadow-none border h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="fw-medium text-primary-light mb-1">Nilai Aset Obat</p>
                    <h6 class="mb-0">Rp {{ number_format($totalAssetValue ?? 0, 0, ',', '.') }}</h6>
                </div>
                <div class="w-48 h-48 bg-success-focus text-success-main rounded-circle d-flex justify-content-center align-items-center">
                    <iconify-icon icon="solar:wallet-money-bold" class="text-2xl"></iconify-icon>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card h-100 radius-12">
    <div class="card-body p-24">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
            <div class="d-flex align-items-center gap-3">
                <select class="form-select form-select-sm radius-8 w-auto text-secondary-light" id="filterCategory">
                    <option value="">Semua Kategori</option>
                    <option value="Tablet">Tablet</option>
                    <option value="Sirup">Sirup</option>
                    <option value="Kapsul">Kapsul</option>
                    <option value="Injeksi">Injeksi/Cair</option>
                </select>
                <select class="form-select form-select-sm radius-8 w-auto text-secondary-light" id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="safe">Stok Aman</option>
                    <option value="low">Menipis</option>
                    <option value="out">Habis</option>
                </select>
            </div>
            <div class="position-relative">
                <input type="text" class="form-control radius-8 ps-5" placeholder="Cari nama obat / kode..." id="searchMedicine">
                <iconify-icon icon="solar:magnifer-linear" class="position-absolute top-50 start-0 translate-middle-y ms-3 text-lg text-secondary-light"></iconify-icon>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table bordered-table sm-table mb-0" id="medicineTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Nama Obat & Kode</th>
                        <th>Kategori</th>
                        <th>Stok / Satuan</th>
                        <th>Harga Jual</th>
                        <th>Kadaluarsa</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicines as $index => $med)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="w-32-px h-32-px rounded-circle bg-primary-50 text-primary-600 d-flex justify-content-center align-items-center flex-shrink-0">
                                    <iconify-icon icon="solar:bottle-bold"></iconify-icon>
                                </div>
                                <div>
                                    <h6 class="text-sm fw-semibold mb-0 text-primary-900">{{ $med->name }}</h6>
                                    <span class="text-xs text-secondary-light">{{ $med->code ?? 'CODE-'.$med->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-secondary-light text-sm">{{ $med->category }}</span>
                        </td>
                        <td>
                            @php
                            $stockClass = 'bg-success-focus text-success-main';
                            $stockIcon = 'solar:check-circle-bold';
                            if($med->stock == 0) {
                            $stockClass = 'bg-danger-focus text-danger-main';
                            $stockIcon = 'solar:forbidden-circle-bold';
                            } elseif($med->stock <= ($med->min_stock ?? 10)) {
                                $stockClass = 'bg-warning-focus text-warning-main';
                                $stockIcon = 'solar:danger-triangle-bold';
                                }
                                @endphp
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge {{ $stockClass }} px-12 py-6 radius-4 fw-medium d-flex align-items-center gap-1">
                                        <iconify-icon icon="{{ $stockIcon }}"></iconify-icon>
                                        {{ $med->stock }}
                                    </span>
                                    <span class="text-xs text-secondary-light">{{ $med->unit }}</span>
                                </div>
                        </td>
                        <td>
                            <span class="fw-bold text-primary-900">Rp {{ number_format($med->price, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            @php
                            $expDate = \Carbon\Carbon::parse($med->expiry_date);
                            $isExpired = $expDate->isPast();
                            $isNear = $expDate->diffInDays(now()) < 30;
                                @endphp
                                @if($isExpired)
                                <span class="text-danger fw-bold text-xs">Expired! ({{ $expDate->format('d/m/y') }})</span>
                                @elseif($isNear)
                                <span class="text-warning-main fw-bold text-xs">{{ $expDate->format('d/m/Y') }}</span>
                                @else
                                <span class="text-success-main text-xs">{{ $expDate->format('d/m/Y') }}</span>
                                @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <button type="button" class="btn btn-warning btn-sm radius-8 d-flex align-items-center justify-content-center p-2 btn-edit"
                                    data-bs-toggle="modal" data-bs-target="#medicineModal"
                                    data-id="{{ $med->id }}"
                                    data-name="{{ $med->name }}"
                                    data-category="{{ $med->category }}"
                                    data-stock="{{ $med->stock }}"
                                    data-unit="{{ $med->unit }}"
                                    data-price="{{ $med->price }}"
                                    data-expiry="{{ $med->expiry_date }}">
                                    <iconify-icon icon="solar:pen-new-square-bold-duotone" class="text-lg"></iconify-icon>
                                </button>
                                <button type="button" class="btn btn-danger btn-sm radius-8 d-flex align-items-center justify-content-center p-2 btn-delete" data-id="{{ $med->id }}">
                                    <iconify-icon icon="solar:trash-bin-trash-bold-duotone" class="text-lg"></iconify-icon>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">Belum ada data obat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex align-items-center justify-content-between mt-4">
            {{ $medicines->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<div class="modal fade" id="medicineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content radius-16">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="modalTitle">Tambah Obat Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="medicineForm" action="{{ route('medicines.store') }}" method="POST">
                @csrf
                <div id="methodField"></div>

                <div class="modal-body p-24">
                    <div class="row gy-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Nama Obat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control radius-8" name="name" id="name" placeholder="Contoh: Paracetamol 500mg" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Kategori</label>
                            <select class="form-select radius-8" name="category" id="category">
                                <option value="Tablet">Tablet</option>
                                <option value="Kapsul">Kapsul</option>
                                <option value="Sirup">Sirup</option>
                                <option value="Injeksi">Injeksi/Cair</option>
                                <option value="Salep">Salep/Topikal</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control radius-8" name="stock" id="stock" placeholder="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Satuan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control radius-8" name="unit" id="unit" placeholder="Pcs/Botol/Strip" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Minimal Stok (Alert)</label>
                            <input type="number" class="form-control radius-8" name="min_stock" id="min_stock" value="10">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control radius-8" name="price" id="price" placeholder="Contoh: 15000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Tanggal Kadaluarsa</label>
                            <input type="date" class="form-control radius-8" name="expiry_date" id="expiry_date">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-24">
                    <button type="button" class="btn btn-secondary radius-8 px-20" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary radius-8 px-20">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#btnAdd').click(function() {
            $('#modalTitle').text('Tambah Obat Baru');
            $('#medicineForm').attr('action', "{{ route('medicines.store') }}");
            $('#methodField').html('');
            $('#medicineForm')[0].reset();
        });

        // Edit Button Logic
        $('.btn-edit').click(function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const category = $(this).data('category');
            const stock = $(this).data('stock');
            const unit = $(this).data('unit');
            const price = $(this).data('price');
            const expiry = $(this).data('expiry');

            $('#modalTitle').text('Edit Data Obat');
            // Ganti URL update sesuai route resource Anda, misal /medicines/{id}
            $('#medicineForm').attr('action', "/medicines/" + id);
            $('#methodField').html('<input type="hidden" name="_method" value="PUT">');

            $('#name').val(name);
            $('#category').val(category);
            $('#stock').val(stock);
            $('#unit').val(unit);
            $('#price').val(price);

            // Perlu format tanggal jika expiry ada isinya
            if (expiry) {
                // Pastikan format dari database YYYY-MM-DD atau convert di sini
                // Contoh sederhana ambil 10 karakter pertama
                $('#expiry_date').val(expiry.substring(0, 10));
            }
        });

        // Search Sederhana Client Side (Opsional, jika tidak pakai DataTables server-side)
        $("#searchMedicine").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#medicineTable tbody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>
@endpush