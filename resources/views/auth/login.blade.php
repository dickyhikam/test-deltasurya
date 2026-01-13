<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Test RS Delta Surya</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}" sizes="16x16">

    <link rel="stylesheet" href="{{ asset('assets/css/remixicon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script src="{{ asset('assets/js/lib/iconify-icon.min.js') }}"></script>
</head>

<body>

    <section class="auth bg-base d-flex flex-wrap">
        <div class="auth-left d-lg-block d-none">
            <div class="d-flex align-items-center flex-column h-100 justify-content-center">
                <img src="{{ asset('assets/images/auth/auth-img.png') }}" alt="Medical Illustration">
            </div>
        </div>

        <div class="auth-right py-32 px-24 d-flex flex-column justify-content-center">
            <div class="max-w-464-px mx-auto w-100">
                <div class="mb-40 text-center">
                    <h4 class="fw-bold text-primary-600 mb-10">Test RS Delta Surya</h4>
                    <h5 class="mb-12">Sign In to your Account</h5>
                    <p class="mb-0 text-secondary-light text-md">Welcome back! Please enter your details.</p>
                </div>

                <form action="{{ route('login.perform') }}" method="POST">
                    @csrf

                    <div class="icon-field mb-16">
                        <span class="icon top-50 translate-middle-y">
                            <iconify-icon icon="mage:email"></iconify-icon>
                        </span>
                        <input type="email" name="email" class="form-control h-56-px bg-neutral-50 radius-12 @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" required autofocus>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="position-relative mb-20">
                        <div class="icon-field">
                            <span class="icon top-50 translate-middle-y">
                                <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                            </span>
                            <input type="password" name="password" id="password" class="form-control h-56-px bg-neutral-50 radius-12" placeholder="Password" required>
                            <span class="toggle-password cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16 text-secondary-light" data-toggle="#password">
                                <iconify-icon icon="solar:eye-bold"></iconify-icon>
                            </span>
                        </div>
                    </div>

                    <!-- <div class="d-flex justify-content-between gap-2 mb-32">
                        <div class="form-check style-check d-flex align-items-center">
                            <input class="form-check-input border border-neutral-300" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a href="javascript:void(0)" class="text-primary-600 fw-medium">Forgot Password?</a>
                    </div> -->

                    <button type="submit" class="btn btn-primary text-sm btn-sm px-12 py-16 w-100 radius-12 mt-32"> Sign In</button>

                    <div class="mt-32 text-center text-sm">
                        <p class="mb-0 text-secondary-light">Demo Accounts:</p>
                        <div class="d-flex justify-content-center gap-3 mt-2">
                            <span class="badge bg-primary-50 text-primary-600">admin@medprescript.com</span>
                            <span class="badge bg-success-50 text-success-600">dokter@medprescript.com</span>
                            <span class="badge bg-warning-50 text-warning-600">apoteker@medprescript.com</span>
                        </div>
                        <p class="mt-2 text-xs text-secondary-light">Password: password</p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script src="{{ asset('assets/js/lib/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/lib/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        // UX: Show/Hide Password Feature
        document.querySelectorAll('.toggle-password').forEach(item => {
            item.addEventListener('click', function() {
                const input = document.querySelector(this.getAttribute('data-toggle'));
                const icon = this.querySelector('iconify-icon');

                if (input.getAttribute('type') === 'password') {
                    input.setAttribute('type', 'text');
                    icon.setAttribute('icon', 'solar:eye-closed-bold');
                } else {
                    input.setAttribute('type', 'password');
                    icon.setAttribute('icon', 'solar:eye-bold');
                }
            });
        });
    </script>

</body>

</html>