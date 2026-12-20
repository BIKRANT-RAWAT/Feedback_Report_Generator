
@extends('layouts.app')

@section('title', 'Employee Dashboard')

@section('content')

<div class="main-card text-center">

    <h2 class="fw-bold">
        Welcome, {{ Auth::user()->name }}!
    </h2>

    <p class="text-muted mt-3">
        You have successfully logged into the Feedback Report Generator.
    </p>

    <div class="alert alert-success mt-4">
        Your employee account is active.
    </div>

    <p>
        The program listing will be available here.
    </p>

</div>

@endsection
