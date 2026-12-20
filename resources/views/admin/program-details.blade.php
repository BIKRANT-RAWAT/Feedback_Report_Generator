@extends('layouts.app')

@section('title', 'Program Details')

@section('content')

<div class="container">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Program Details</h2>
            <p class="text-muted mb-0">
                View program information and employee feedback.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
            class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    {{-- Program Information --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <h3>{{ $program->name }}</h3>

            <p class="text-muted mb-0">
                {{ $program->description }}
            </p>

            <hr>

            <div class="row text-center">

                <div class="col-md-6 mb-3 mb-md-0">
                    <h4>{{ $program->feedbacks_count }}</h4>
                    <p class="text-muted mb-0">
                        Total Feedback Submissions
                    </p>
                </div>

                <div class="col-md-6">
                    <h4>
                        {{ $program->feedbacks_count > 0
                            ? number_format($program->feedbacks_avg_rating, 1)
                            : 'N/A' }}
                        / 10
                    </h4>

                    <p class="text-muted mb-0">
                        Average Rating
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- Feedback Section --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Employee Feedback</h4>

        <span class="badge bg-primary">
            {{ $program->feedbacks_count }} Responses
        </span>
    </div>

    @forelse ($program->feedbacks as $feedback)

        <div class="card shadow-sm mb-3">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start mb-3">

                    <div>
                        <h5 class="mb-1">
                            {{ $feedback->user->name ?? 'Deleted Employee' }}
                        </h5>

                        <small class="text-muted">
                            Submitted:
                            {{ $feedback->created_at->format('d M Y, h:i A') }}
                        </small>
                    </div>

                    <span class="badge bg-success fs-6">
                        {{ $feedback->rating }}/10
                    </span>

                </div>

                <hr>

                <p class="mb-0" style="white-space: pre-line;">{{ $feedback->feedback }}</p>

            </div>
        </div>

    @empty

        <div class="card shadow-sm">
            <div class="card-body text-center p-5">

                <h5>No Feedback Yet</h5>

                <p class="text-muted mb-0">
                    Employees have not submitted feedback for this program.
                </p>

            </div>
        </div>

    @endforelse

    {{-- Report Generation Placeholder --}}
    {{-- AI Report Generation --}}
<div class="card shadow-sm mt-4">
    <div class="card-body p-4">

        <h5>AI Feedback Report</h5>

        <p class="text-muted">
            Generate an AI-powered analysis of employee feedback
            using Google Gemini.
        </p>

        @if ($program->feedbacks_count > 0)

            <form method="POST"
                action="{{ route('admin.programs.reports.generate', $program->id) }}">

                @csrf

                <button type="submit" class="btn btn-primary">
                    Generate AI Report
                </button>

            </form>

        @else

            <button class="btn btn-secondary" disabled>
                No Feedback Available
            </button>

        @endif

    </div>
</div>

</div>

@endsection