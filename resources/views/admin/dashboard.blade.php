
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Admin Dashboard</h2>

            <p class="text-muted mb-0">
                Welcome, {{ $admin->name }}
            </p>
        </div>

        <span class="badge bg-dark p-2">
            Administrator
        </span>

    </div>

    <hr>

    <div class="text-center py-5">

        <h4 class="fw-bold">
            Welcome to Feedback Report Generator
        </h4>

        <p class="text-muted mt-2">
            Manage programs, review employee feedback and generate
            AI-powered reports from this dashboard.
        </p>

        <div class="alert alert-info mt-4">
            Program management functionality will be implemented
            in the next development stage.
        </div>

    </div>

</div>

@endsection
