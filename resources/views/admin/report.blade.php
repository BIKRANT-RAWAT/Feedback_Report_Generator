
@extends('layouts.app')

@section('title', 'AI Feedback Report')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

    

    <div class="d-flex gap-2">

        <a href="{{ route('admin.programs.show', $report->program_id) }}"
            class="btn btn-outline-secondary">
            Back
        </a>

        <a href="{{ route('admin.reports.download', $report->id) }}"
            class="btn btn-primary">
            Download PDF
        </a>

    </div>

</div>

        <div>
            <h2>AI Feedback Report</h2>
            <p class="text-muted mb-0">
                {{ $report->program->name }}
            </p>
        </div>

        <a href="{{ route('admin.programs.show', $report->program_id) }}"
            class="btn btn-outline-secondary">
            Back to Program
        </a>

    </div>

    @php
        $data = $report->report_data;
    @endphp

    {{-- Report Summary --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <h4>Executive Summary</h4>

            <p>{{ $data['executive_summary'] ?? 'Not available' }}</p>

            <hr>

            <div class="row text-center">

                <div class="col-md-6">
                    <h3>
                        {{ $data['total_responses'] ?? 0 }}
                    </h3>
                    <p class="text-muted">Total Responses</p>
                </div>

                <div class="col-md-6">
                    <h3>
                        {{ number_format($data['average_rating'] ?? 0, 1) }}/10
                    </h3>
                    <p class="text-muted">Average Rating</p>
                </div>

            </div>

        </div>
    </div>

    {{-- Positive Feedback --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body p-4">

            <h5>What Participants Liked</h5>

            <ul>
                @foreach ($data['what_participants_liked'] ?? [] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>

        </div>
    </div>

    {{-- Negative Feedback --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body p-4">

            <h5>What Participants Disliked</h5>

            <ul>
                @foreach ($data['what_participants_disliked'] ?? [] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>

        </div>
    </div>

    {{-- Critical Feedback --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body p-4">

            <h5>Critical Feedback</h5>

            <ul>
                @foreach ($data['critical_feedback'] ?? [] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>

        </div>
    </div>

    {{-- Improvements --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body p-4">

            <h5>Areas for Improvement</h5>

            <ul>
                @foreach ($data['areas_for_improvement'] ?? [] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>

        </div>
    </div>

    {{-- Recommendations --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body p-4">

            <h5>Recommendations</h5>

            <ol>
                @foreach ($data['recommendations'] ?? [] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>

        </div>
    </div>

    {{-- Conclusion --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <h5>Overall Conclusion</h5>

            <p>{{ $data['overall_conclusion'] ?? 'Not available' }}</p>

        </div>
    </div>

    <p class="text-muted small">
        Report generated on:
        {{ $report->created_at->format('d M Y, h:i A') }}
    </p>

</div>

@endsection
