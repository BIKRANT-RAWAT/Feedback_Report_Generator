
@extends('layouts.app')

@section('title', 'Employee Login')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="main-card">

            <h3 class="text-center fw-bold mb-4">
                Employee Login
            </h3>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Office ID</label>

                    <input type="text"
                           name="office_id"
                           class="form-control"
                           value="{{ old('office_id') }}"
                           placeholder="Enter your office ID"
                           required
                           autofocus>

                    @error('office_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter your password"
                           required>

                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox"
                               name="remember"
                               class="form-check-input"
                               id="remember">

                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100">
                    Login
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                Don't have an account?
                <a href="{{ route('register') }}">Sign up</a>
            </p>

        </div>

    </div>
</div>

@endsection
