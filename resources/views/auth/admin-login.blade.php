
@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="main-card text-center">

            <h3 class="fw-bold mb-3">Administrator Login</h3>

            <p class="text-muted">
                Administrator authentication will be configured
                in the next development stage.
            </p>

            <a href="{{ route('home') }}"
               class="btn btn-primary">
                Back to Home
            </a>

        </div>

    </div>
</div>

@endsection
