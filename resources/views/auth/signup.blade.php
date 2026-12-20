
@extends('layouts.app')

@section('title', 'Employee Signup')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="main-card">

            <h3 class="text-center fw-bold mb-4">
                Employee Registration
            </h3>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Enter your full name"
                           required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Office ID</label>

                    <input type="text"
                           name="office_id"
                           class="form-control"
                           value="{{ old('office_id') }}"
                           placeholder="Enter your office ID"
                           required>

                    @error('office_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Enter your email"
                           required>

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimum 8 characters"
                           required>

                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Re-enter password"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100">
                    Create Account
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                Already registered?
                <a href="{{ route('login') }}">Login here</a>
            </p>

        </div>

    </div>
</div>

@endsection
