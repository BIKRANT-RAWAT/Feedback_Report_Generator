
@extends('layouts.app')

@section('title', 'Administrator Login')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="main-card">

            <h3 class="text-center fw-bold mb-2">
                Administrator Login
            </h3>

            <p class="text-center text-muted mb-4">
                Sign in using your assigned administrator credentials.
            </p>

            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Administrator ID</label>

                    <input type="text"
                           name="office_id"
                           class="form-control"
                           value="{{ old('office_id') }}"
                           placeholder="Enter administrator ID"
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
                           placeholder="Enter password"
                           required>

                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="remember"
                           class="form-check-input"
                           id="remember">

                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                        class="btn btn-dark w-100">
                    Administrator Login
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                <a href="{{ route('home') }}">Back to Home</a>
            </p>

        </div>

    </div>
</div>

@endsection
