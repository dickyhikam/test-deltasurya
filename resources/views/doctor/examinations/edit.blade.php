@extends('layouts.app')

@section('title', 'Edit Resep')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-24">
    <h6 class="fw-semibold mb-0">Edit Resep (Status: Pending)</h6>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary radius-8 px-20">Kembali</a>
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

    @if($errors->any())
    <div class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <iconify-icon icon="solar:danger-circle-bold" class="text-xl"></iconify-icon>
                    <strong>Validasi Gagal:</strong>
                </div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
</div>

<form action="{{ route('doctor.update', $examination->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row gy-4">
        <div class="col-lg-8">
            <div class="card h-100 radius-12">
                <div class="card-body p-24">
                    <div class="row gy-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="patient_name" class="form-control" value="{{ old('patient_name', $examination->patient_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Waktu Pemeriksaan <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="examination_time" class="form-control" value="{{ \Carbon\Carbon::parse($examination->examination_time)->format('Y-m-d\TH:i') }}" required>
                        </div>
                    </div>

                    <h6 class="text-md fw-bold text-primary-light mt-24 mb-16">Tanda Vital</h6>
                    <div class="row gy-3">
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Tinggi <span class="text-danger">*</span></label>
                            <input type="number" name="height" class="form-control" value="{{ $examination->height }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Berat <span class="text-danger">*</span></label>
                            <input type="number" name="weight" class="form-control" value="{{ $examination->weight }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Suhu <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="body_temp" class="form-control" value="{{ $examination->body_temp }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Nadi <span class="text-danger">*</span></label>
                            <input type="number" name="heart_rate" class="form-control" value="{{ $examination->heart_rate }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Pernapasan <span class="text-danger">*</span></label>
                            <input type="number" name="respiration_rate" class="form-control" value="{{ $examination->respiration_rate }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Systole <span class="text-danger">*</span></label>
                            <input type="number" name="systole" class="form-control" value="{{ $examination->systole }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Diastole <span class="text-danger">*</span></label>
                            <input type="number" name="diastole" class="form-control" value="{{ $examination->diastole }}" required>
                        </div>
                    </div>

                    <h6 class="text-md fw-bold text-primary-light mt-24 mb-16">Catatan</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Dokter <span class="text-danger">*</span></label>
                        <textarea name="notes" class="form-control" rows="4" required>{{ $examination->notes }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Ulang Berkas (Kosongkan jika tidak ubah)</label>
                        <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.png">
                        @if($examination->document_path)
                        <small class="d-block mt-1"><a href="{{ asset('storage/' . $examination->document_path) }}" target="_blank" class="text-primary-600">Lihat Berkas Saat Ini</a></small>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24 d-flex justify-content-between align-items-center">
                    <h6 class="text-lg fw-semibold mb-0">Resep Obat <span class="text-danger">*</span></h6>
                    <button type="button" id="addMedicineBtn" class="btn btn-sm btn-primary-600 px-12 py-6">
                        <iconify-icon icon="solar:add-circle-bold"></iconify-icon> Tambah
                    </button>
                </div>
                <div class="card-body p-24">
                    <div id="medicineContainer">
                        @foreach($examination->prescriptionDetails as $index => $detail)
                        <div class="medicine-row mb-3 border-bottom pb-3">
                            <label class="form-label text-sm">Nama Obat <span class="text-danger">*</span></label>
                            <select name="medicines[{{ $index }}][id]" class="form-select mb-2" required>
                                @foreach($medicines as $med)
                                <option value="{{ $med['id'] }}" {{ $detail->medicine_id == $med['id'] ? 'selected' : '' }}>
                                    {{ $med['name'] }}
                                </option>
                                @endforeach
                            </select>
                            <div class="d-flex gap-2">
                                <div class="flex-grow-1">
                                    <input type="number" name="medicines[{{ $index }}][qty]" class="form-control" value="{{ $detail->quantity }}" min="1" required>
                                </div>
                                <button type="button" class="btn btn-danger-100 text-danger-600 p-2 remove-row">
                                    <iconify-icon icon="solar:trash-bin-trash-bold"></iconify-icon>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0 pt-0 pb-24">
                    <button type="submit" class="btn btn-warning w-100 py-12 radius-8 text-white">Update Resep</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // 1. Inisialisasi Toast
    var toastElList = [].slice.call(document.querySelectorAll('.toast'))
    var toastList = toastElList.map(function(toastEl) {
        return new bootstrap.Toast(toastEl, {
            delay: 5000
        }).show();
    });

    // 2. Logic Obat
    // Menghapus backtick agar integer terbaca benar
    let medicineIndex = <?php echo $examination->prescriptionDetails->count() ?>;

    // Pass data API ke JS
    const medicinesData = @json($medicines);

    document.getElementById('addMedicineBtn').addEventListener('click', function() {
        const container = document.getElementById('medicineContainer');

        let options = '<option value="">Pilih Obat</option>';
        medicinesData.forEach(med => {
            options += `<option value="${med.id}">${med.name}</option>`;
        });

        const template = `
            <div class="medicine-row mb-3 border-bottom pb-3">
                <label class="form-label text-sm">Nama Obat <span class="text-danger">*</span></label>
                <select name="medicines[${medicineIndex}][id]" class="form-select mb-2" required>
                    ${options}
                </select>
                <div class="d-flex gap-2">
                    <div class="flex-grow-1">
                        <input type="number" name="medicines[${medicineIndex}][qty]" class="form-control" placeholder="Qty" min="1" required>
                    </div>
                    <button type="button" class="btn btn-danger-100 text-danger-600 p-2 remove-row">
                        <iconify-icon icon="solar:trash-bin-trash-bold"></iconify-icon>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', template);
        medicineIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            const row = e.target.closest('.medicine-row');
            if (document.querySelectorAll('.medicine-row').length > 1) {
                row.remove();
            } else {
                alert("Minimal harus ada satu obat.");
            }
        }
    });
</script>
@endpush