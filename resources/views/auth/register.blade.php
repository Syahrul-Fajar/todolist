@extends('layouts.guest')

{{-- We will reuse the same styles from the login page --}}
@push('styles')
    <style>
        .register-card {
            width: 900px;
            border-radius: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .left-panel {
            background: linear-gradient(45deg, #ff4b5c, #ff8a80);
            padding: 3rem;
            position: relative;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .left-panel h2 {
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .left-panel p {
            font-size: 1rem;
            margin-bottom: 2rem;
        }

        .right-panel {
            padding: 3rem;
        }

        .form-group-icon {
            position: relative;
        }

        .form-group-icon .form-control {
            border: none;
            border-bottom: 2px solid #e9ecef;
            border-radius: 0;
            padding-left: 2.5rem;
            transition: border-color 0.2s;
        }

        .form-group-icon .form-control:focus {
            box-shadow: none;
            border-color: #ff4b5c;
        }

        .form-group-icon i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
        }

        .btn-register {
            background-color: #ff4b5c;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .btn-register:hover {
            background-color: #e43a49;
        }

        .btn-login-alt {
            border: 2px solid white;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.2s;
            background-color: transparent;
            color: white;
        }

        .btn-login-alt:hover {
            background-color: white;
            color: #ff4b5c;
        }

        @media (max-width: 991px) {
            .left-panel {
                display: none;
            }

            .register-card {
                width: 100%;
                max-width: 450px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="register-card">
        <div class="row g-0">
            <!-- Left Decorative Panel -->
            <div class="col-lg-5 left-panel">
                <h2 class="display-5">Sudah Punya Akun?</h2>
                <p>Login di sini untuk melanjutkan pekerjaan dan melihat tugas-tugas Anda!</p>
                <a href="{{ route('login') }}" class="btn btn-login-alt text-decoration-none">
                    LOGIN
                </a>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 right-panel bg-white">
                <div class="text-center mb-4">
                    <svg width="50" height="52" viewBox="0 0 50 52" xmlns="http://www.w3.org/2000/svg"
                        style="color: #ff4b5c;">
                        <path fill="currentColor"
                            d="M25.021 0L0 14.445v28.89L25.021 57.78 50 43.335V14.445L25.021 0zm18.77 38.625l-18.77 10.837-18.77-10.837V19.162l18.77-10.837 18.77 10.837v19.463zM25.021 23.4l-9.385-5.418v10.837l9.385 5.419 9.385-5.419V17.982l-9.385 5.418z" />
                    </svg>
                    <h3 class="fw-bold mt-2" style="color: #ff4b5c;">BUAT AKUN BARU</h3>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group-icon mb-4">
                        <i class="bi bi-person"></i>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                            name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                            placeholder="Nama Lengkap">
                    </div>
                    @error('name')
                        <div class="text-danger small mb-3" style="margin-top: -1rem;">{{ $message }}</div>
                    @enderror

                    <div class="form-group-icon mb-4">
                        <i class="bi bi-envelope"></i>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email">
                    </div>
                    @error('email')
                        <div class="text-danger small mb-3" style="margin-top: -1rem;">{{ $message }}</div>
                    @enderror

                    <div class="form-group-icon mb-4">
                        <i class="bi bi-lock"></i>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" required autocomplete="new-password" placeholder="Password">
                    </div>
                    @error('password')
                        <div class="text-danger small mb-3" style="margin-top: -1rem;">{{ $message }}</div>
                    @enderror

                    <div class="form-group-icon mb-3">
                        <i class="bi bi-lock-fill"></i>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                            required autocomplete="new-password" placeholder="Konfirmasi Password">
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-register text-white">{{ __('REGISTER') }}</button>
                    </div>
                </form>

                <div class="text-center mt-4 d-lg-none">
                    <p class="text-muted">Sudah punya akun? <a href="{{ route('login') }}"
                            class="fw-bold text-decoration-none" style="color: #ff4b5c;">Login di sini</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection
