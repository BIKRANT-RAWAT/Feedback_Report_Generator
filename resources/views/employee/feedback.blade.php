@extends('layouts.app')

@section('title', 'Program Feedback')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h3 class="mb-2">
                    {{ $program->name }}
                </h3>

                <p class="text-muted">
                    {{ $program->description }}
                </p>

                <hr>

                <h5 class="mb-3">Employee Feedback Form</h5>

                <p>
                    <strong>Employee Name:</strong>
                    {{ $employee->name }}
                </p>

                <form method="POST"
                    action="{{ route('employee.programs.feedback.store', $program->id) }}">

                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Rating (1–10)
                        </label>

                        <select name="rating"
                            class="form-select"
                            required>

                            <option value="">Select your rating</option>

                            @for ($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}"
                                    {{ old('rating', $feedback?->rating) == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor

                        </select>

                        @error('rating')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Your Feedback
                        </label>

                        <textarea
                            name="feedback"
                            class="form-control"
                            rows="6"
                            placeholder="Share your experience and suggestions..."
                            required>{{ old('feedback', $feedback?->feedback) }}</textarea>

                        @error('feedback')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('employee.dashboard') }}"
                            class="btn btn-outline-secondary">
                            Back
                        </a>

                        <button type="submit" class="btn btn-primary">
                            {{ $feedback ? 'Update Feedback' : 'Submit Feedback' }}
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection