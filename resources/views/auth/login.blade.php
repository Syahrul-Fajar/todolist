@extends('layouts.guest')

@push('styles')
    <style>
        .login-card {
            width: 900px;
            border-radius: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Left Decorative Panel */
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

        /* Right Form Panel */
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

        .btn-login {
            background-color: #ff4b5c;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #e43a49;
        }

        .forgot-password {
            color: #ff4b5c;
            font-size: 0.9rem;
        }

        .social-login-divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #adb5bd;
            margin: 1.5rem 0;
        }

        .social-login-divider::before,
        .social-login-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e9ecef;
        }

        .social-login-divider:not(:empty)::before {
            margin-right: .25em;
        }

        .social-login-divider:not(:empty)::after {
            margin-left: .25em;
        }

        .btn-social {
            padding: 0.5rem 1rem;
            border: 1px solid #e9ecef;
            border-radius: 50px;
            color: #495057;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-social:hover {
            background-color: #f8f9fa;
        }

        /* CORRECTION: Style both svg and img tags for icons */
        .btn-social svg,
        .btn-social img {
            width: 20px;
            height: 20px;
            margin-right: 0.5rem;
        }

        /* CORRECTION: Add the missing style for the signup button */
        .btn-signup {
            border: 2px solid white;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.2s;
            background-color: transparent;
            color: white;
        }

        .btn-signup:hover {
            background-color: white;
            color: #ff4b5c;
        }

        /* Responsive adjustments */
        @media (max-width: 991px) {
            .left-panel {
                display: none;
            }

            .login-card {
                width: 100%;
                max-width: 450px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="login-card">
        <div class="row g-0">
            <!-- Left Decorative Panel -->
            <div class="col-lg-5 left-panel">
                <h2 class="display-5">Belum Punya Akun?</h2>
                <p>Daftar sekarang untuk mulai mengelola tugas-tugas Anda dengan mudah!</p>
                <!-- CORRECTION: Removed h3 tag from inside the button -->
                <a href="{{ route('register') }}" class="btn btn-signup text-decoration-none fw-bold">
                    DAFTAR
                </a>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 right-panel bg-white">
                <div class="text-center mb-4">
                    <!-- Laravel Logo SVG -->
                    <svg width="50" height="52" viewBox="0 0 50 52" xmlns="http://www.w3.org/2000/svg"
                        style="color: #ff4b5c;">
                        <path fill="currentColor"
                            d="M25.021 0L0 14.445v28.89L25.021 57.78 50 43.335V14.445L25.021 0zm18.77 38.625l-18.77 10.837-18.77-10.837V19.162l18.77-10.837 18.77 10.837v19.463zM25.021 23.4l-9.385-5.418v10.837l9.385 5.419 9.385-5.419V17.982l-9.385 5.418z" />
                    </svg>
                    <h3 class="fw-bold mt-2" style="color: #ff4b5c;">LOGIN</h3>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group-icon mb-4">
                        <i class="bi bi-envelope"></i>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                            placeholder="Email">
                    </div>
                    @error('email')
                        <div class="text-danger small mb-3" style="margin-top: -1rem;">{{ $message }}</div>
                    @enderror
                    <div class="form-group-icon mb-3">
                        <i class="bi bi-lock"></i>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" required autocomplete="current-password" placeholder="Password">
                    </div>
                    @error('password')
                        <div class="text-danger small mb-3" style="margin-top: -1rem;">{{ $message }}</div>
                    @enderror
                    <div class="d-flex justify-content-end align-items-center mb-4">
                        @if (Route::has('password.request'))
                            <a class="forgot-password text-decoration-none"
                                href="{{ route('password.request') }}">{{ __('Forgot Password?') }}</a>
                        @endif
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-login text-white">{{ __('LOGIN') }}</button>
                    </div>
                </form>

                <!-- CORRECTION: Add the missing mobile link to the register page -->
                <div class="text-center mt-4 d-lg-none">
                    <p class="text-muted">Belum punya akun? <a href="{{ route('register') }}"
                            class="fw-bold text-decoration-none" style="color: #ff4b5c;">Daftar di sini</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection
