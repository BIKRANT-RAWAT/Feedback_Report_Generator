
@extends('layouts.app')

@section('title', $program->name)

@section('content')

<div class="main-card">

    <h2 class="fw-bold">{{ $program->name }}</h2>

    <p class="text-muted">
        {{ $program->description }}
    </p>

    <hr>

    <div class="alert alert-info">
        The feedback form for this program will be implemented in Step 6.
    </div>

    <a href="{{ route('employee.dashboard') }}"
       class="btn btn-outline-primary">
        Back to Programs
    </a>

</div>

@endsection
