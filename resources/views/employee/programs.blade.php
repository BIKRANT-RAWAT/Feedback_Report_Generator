
@extends('layouts.app')

@section('title', 'Available Programs')

@section('content')

<div class="main-card">

    <div class="mb-4">
        <h2 class="fw-bold">Available Programs</h2>

        <p class="text-muted">
            Select a program in which you participated and share your feedback.
        </p>
    </div>

    @if($programs->isEmpty())

        <div class="alert alert-info">
            No programs are currently available.
            Please check again later.
        </div>

    @else

        <div class="row g-3">

            @foreach($programs as $index => $program)

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <div class="d-flex justify-content-between align-items-start">

                            <h5 class="fw-bold">
                                {{ $program->name }}
                            </h5>

                            @if($program->has_submitted_feedback)
                                <span class="badge bg-success">
                                    Submitted
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>
                            @endif

                        </div>

                        <p class="text-muted mt-2">
                            {{ \Illuminate\Support\Str::limit(
                                $program->description,
                                140
                            ) }}
                        </p>

                        <a href="{{ route('employee.programs.feedback', $program) }}"
                           class="btn btn-outline-primary btn-sm mt-2">
                            {{ $program->has_submitted_feedback
                                ? 'View / Update Feedback'
                                : 'Give Feedback' }}
                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection
