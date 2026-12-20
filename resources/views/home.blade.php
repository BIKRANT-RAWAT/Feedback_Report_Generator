
@extends('layouts.app')

@section('title', 'Welcome | Feedback Report Generator')

@section('content')

<div class="row justify-content-center align-items-center"
     style="min-height: 65vh;">

    <div class="col-lg-8 text-center">

        <div class="main-card">

            <h1 class="fw-bold mb-3">
                Feedback Report Generator
            </h1>

            <p class="text-muted mb-4">
                A centralized platform to collect program feedback
                and generate intelligent reports using AI.
            </p>

            <div class="d-flex justify-content-center flex-wrap gap-3">

                <a href="{{ route('register') }}"
                   class="btn btn-primary btn-lg">
                    Employee Sign Up
                </a>

                <a href="{{ route('login') }}"
                   class="btn btn-outline-primary btn-lg">
                    Employee Login
                </a>

                <a href="{{ route('admin.login') }}"
                   class="btn btn-dark btn-lg">
                    Admin Login
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
