@extends('backend.layouts.auth', ['title' => 'Admin Register'])

@section('content')
    <div class="d-flex flex-column h-100 p-3">
        <div class="d-flex flex-column flex-grow-1">
            <div class="row h-100">
                <div class="col-xxl-7">
                    <div class="row justify-content-center h-100">
                        <div class="col-lg-6 py-lg-5">
                            <div class="d-flex flex-column h-100 justify-content-center">
                                <div class="auth-logo mb-4">
                                    <a href="{{ route('admin.dashboard') }}" class="logo-dark">
                                        <img src="/uploads/logo/UZR-land.png" height="140" alt="logo dark">
                                    </a>

                                    <a href="{{ route('admin.dashboard') }}" class="logo-light">
                                        <img src="/images/UZR-land.png" height="140" alt="logo light">
                                    </a>
                                </div>

                                <h2 class="fw-bold fs-24">Create Admin Account</h2>

                                <p class="text-muted mt-1 mb-4">Fill in the information below to create your admin account.</p>

                                <div class="mb-5">
                                    <form method="POST" action="{{ route('admin.register.post') }}" class="authentication-form">
                                        @csrf

                                        @if(session('error'))
                                            <div class="alert alert-danger">{{ session('error') }}</div>
                                        @endif

                                        @if (sizeof($errors) > 0)
                                            @foreach ($errors->all() as $error)
                                                <p class="text-danger mb-3">{{ $error }}</p>
                                            @endforeach
                                        @endif

                                        <div class="mb-3">
                                            <label class="form-label" for="example-name">Full Name</label>
                                            <input type="text" id="example-name" name="name"
                                                   class="form-control" placeholder="Enter your full name"
                                                   value="{{ old('name') }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="example-email">Email</label>
                                            <input type="email" id="example-email" name="email"
                                                   class="form-control" placeholder="Enter your email"
                                                   value="{{ old('email') }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="example-password">Password</label>
                                            <input type="password" id="example-password" class="form-control"
                                                   placeholder="Enter your password" name="password" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="example-password-confirmation">Confirm Password</label>
                                            <input type="password" id="example-password-confirmation" class="form-control"
                                                   placeholder="Confirm your password" name="password_confirmation" required>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="checkbox-terms" required>
                                                <label class="form-check-label" for="checkbox-terms">
                                                    I agree to the <a href="#" class="text-primary">Terms and Conditions</a>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-1 text-center d-grid">
                                            <button class="btn btn-soft-primary" type="submit">Create Account</button>
                                        </div>
                                    </form>
                                </div>

                                <p class="text-danger text-center">Already have an account? <a
                                        href="{{ route('admin.login') }}"
                                        class="text-dark fw-bold ms-1">Sign In</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-5 d-none d-xxl-flex">
                    <div class="card h-100 mb-0 overflow-hidden">
                        <div class="d-flex flex-column h-100">
                            <img src="/images/small/img-10.jpg" alt="" class="w-100 h-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
