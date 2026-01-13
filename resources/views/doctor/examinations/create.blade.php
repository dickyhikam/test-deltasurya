@extends('layouts.app')

@section('title', 'Pemeriksaan Baru')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-24">
    <h6 class="fw-semibold mb-0">Input Pemeriksaan Pasien</h6>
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

<form action="{{ route('doctor.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row gy-4">
        <div class="col-lg-8">
            <div class="card h-100 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24">
                    <h6 class="text-lg fw-semibold mb-0">Data Medis</h6>
                </div>
                <div class="card-body p-24">
                    <div class="row gy-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="patient_name" class="form-control" value="{{ old('patient_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Waktu Pemeriksaan <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="examination_time" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                    </div>

                    <h6 class="text-md fw-bold text-primary-light mt-24 mb-16">Tanda Vital</h6>
                    <div class="row gy-3">
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Tinggi (cm) <span class="text-danger">*</span></label>
                            <input type="number" name="height" class="form-control" value="{{ old('height') }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Berat (kg) <span class="text-danger">*</span></label>
                            <input type="number" name="weight" class="form-control" value="{{ old('weight') }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Suhu (°C) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="body_temp" class="form-control" value="{{ old('body_temp') }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Nadi (/min) <span class="text-danger">*</span></label>
                            <input type="number" name="heart_rate" class="form-control" value="{{ old('heart_rate') }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Pernapasan (/min) <span class="text-danger">*</span></label>
                            <input type="number" name="respiration_rate" class="form-control" value="{{ old('respiration_rate') }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Systole <span class="text-danger">*</span></label>
                            <input type="number" name="systole" class="form-control" value="{{ old('systole') }}" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label text-sm">Diastole <span class="text-danger">*</span></label>
                            <input type="number" name="diastole" class="form-control" value="{{ old('diastole') }}" required>
                        </div>
                    </div>

                    <h6 class="text-md fw-bold text-primary-light mt-24 mb-16">Catatan & Berkas</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Hasil Pemeriksaan (Catatan Dokter) <span class="text-danger">*</span></label>
                        <textarea name="notes" class="form-control" rows="4" required>{{ old('notes') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Berkas Pendukung (Opsional)</label>
                        <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-secondary-light">Max: 5MB</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24 d-flex justify-content-between align-items-center">
                    <h6 class="text-lg fw-semibold mb-0">Resep Obat</h6>
                    <button type="button" id="addMedicineBtn" class="btn btn-sm btn-primary-600 px-12 py-6">
                        <iconify-icon icon="solar:add-circle-bold" class="text-lg"></iconify-icon> Tambah
                    </button>
                </div>
                <div class="card-body p-24">
                    <div id="medicineContainer">
                        <div class="medicine-row mb-3 border-bottom pb-3">
                            <label class="form-label text-sm">Nama Obat <span class="text-danger">*</span></label>
                            <select name="medicines[0][id]" class="form-select mb-2" required>
                                <option value="">Pilih Obat</option>
                                @foreach($medicines as $med)
                                <option value="{{ $med['id'] }}">{{ $med['name'] }}</option>
                                @endforeach
                            </select>
                            <div class="d-flex gap-2">
                                <div class="flex-grow-1">
                                    <input type="number" name="medicines[0][qty]" class="form-control" placeholder="Qty" min="1" required>
                                </div>
                                <button type="button" class="btn btn-danger-100 text-danger-600 p-2 remove-row" disabled>
                                    <iconify-icon icon="solar:trash-bin-trash-bold"></iconify-icon>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0 pt-0 pb-24">
                    <button type="submit" class="btn btn-primary w-100 py-12 radius-8">Simpan Pemeriksaan</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    var toastElList = [].slice.call(document.querySelectorAll('.toast'))
    var toastList = toastElList.map(function(toastEl) {
        return new bootstrap.Toast(toastEl, {
            delay: 5000
        }).show();
    });

    let medicineIndex = 1;
    const medicinesData = @json($medicines);

    document.getElementById('addMedicineBtn').addEventListener('click', function() {
        const container = document.getElementById('medicineContainer');

        let options = '<option value="">Pilih Obat</option>';
        medicinesData.forEach(med => {
            options += `<option value="${med.id}">${med.name}</option>`;
        });

        const template = `
            <div class="medicine-row mb-3 border-bottom pb-3">
                <label class="form-label text-sm">Nama Obat</label>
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