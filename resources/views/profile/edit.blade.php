@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Pengaturan Akun</h6>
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
                    <strong>Gagal Menyimpan:</strong>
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

<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="row gy-4">
        <div class="col-lg-4">
            <div class="card h-100 radius-12">
                <div class="card-body p-24">
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="position-relative mb-3">
                            <img src="{{ $user->avatar }}" alt="Profile"
                                class="w-120-px h-120-px rounded-circle object-fit-cover border border-white border-4 shadow-sm"
                                id="previewImage">

                            <label for="photoInput" class="position-absolute bottom-0 end-0 bg-primary-600 text-white w-32-px h-32-px rounded-circle d-flex justify-content-center align-items-center cursor-pointer shadow-sm hover-bg-primary-700 transition-2">
                                <iconify-icon icon="solar:camera-linear"></iconify-icon>
                            </label>
                            <input type="file" name="photo" id="photoInput" class="d-none" accept="image/*">
                        </div>

                        <h6 class="text-lg fw-bold mb-1">{{ $user->name }}</h6>
                        <p class="text-secondary-light text-sm mb-3">{{ $user->email }}</p>

                        <span class="badge 
                            @if($user->role === 'superadmin') bg-purple-focus text-purple-main 
                            @elseif($user->role === 'dokter') bg-success-focus text-success-main
                            @else bg-warning-focus text-warning-main @endif 
                            px-16 py-8 rounded-pill fw-medium text-capitalize">
                            {{ $user->role }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24">
                    <h6 class="text-lg fw-semibold mb-0">Detail Informasi</h6>
                </div>
                <div class="card-body p-24">
                    <h6 class="text-md text-primary-light fw-bold mb-16">Data Pribadi</h6>
                    <div class="row gy-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control radius-8" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Alamat Email</label>
                            <input type="email" name="email" class="form-control radius-8" value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>

                    <div class="my-24 border-bottom border-neutral-200"></div>

                    <h6 class="text-md text-primary-light fw-bold mb-16 d-flex align-items-center gap-2">
                        <iconify-icon icon="solar:shield-keyhole-bold-duotone"></iconify-icon>
                        Ganti Password
                    </h6>
                    <div class="alert alert-primary-100 text-primary-600 text-sm mb-16" role="alert">
                        Kosongkan bagian ini jika tidak ingin mengubah password.
                    </div>

                    <div class="row gy-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Password Saat Ini</label>
                            <div class="position-relative">
                                <input type="password" name="current_password" class="form-control radius-8" id="current_password">
                                <span class="toggle-password position-absolute top-50 end-0 translate-middle-y me-16 cursor-pointer text-secondary-light" data-target="#current_password">
                                    <iconify-icon icon="solar:eye-closed-bold"></iconify-icon>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="password" class="form-control radius-8" id="password">
                                <span class="toggle-password position-absolute top-50 end-0 translate-middle-y me-16 cursor-pointer text-secondary-light" data-target="#password">
                                    <iconify-icon icon="solar:eye-closed-bold"></iconify-icon>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">Konfirmasi Password</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation" class="form-control radius-8" id="password_confirmation">
                                <span class="toggle-password position-absolute top-50 end-0 translate-middle-y me-16 cursor-pointer text-secondary-light" data-target="#password_confirmation">
                                    <iconify-icon icon="solar:eye-closed-bold"></iconify-icon>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-32">
                        <button type="submit" class="btn btn-primary radius-8 px-24 py-10 d-flex align-items-center gap-2">
                            <iconify-icon icon="solar:diskette-bold"></iconify-icon>
                            Simpan Perubahan
                        </button>
                    </div>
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

    const photoInput = document.getElementById('photoInput');
    const previewImage = document.getElementById('previewImage');

    photoInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    document.querySelectorAll('.toggle-password').forEach(item => {
        item.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.querySelector(targetId);
            const icon = this.querySelector('iconify-icon');

            if (input.type === "password") {
                input.type = "text";
                icon.setAttribute("icon", "solar:eye-bold");
            } else {
                input.type = "password";
                icon.setAttribute("icon", "solar:eye-closed-bold");
            }
        });
    });
</script>
@endpush