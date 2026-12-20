
@extends('layouts.app')

@section('title', 'Create New Program')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="main-card">

            <div class="mb-4">
                <h3 class="fw-bold">Create New Program</h3>
                <p class="text-muted">
                    Add a new program to collect employee feedback.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.programs.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Program Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="e.g. Leadership Development Program"
                           maxlength="255"
                           required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Program Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="5"
                              placeholder="Enter the program description..."
                              required>{{ old('description') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Create Program
                    </button>

                    <a href="{{ route('admin.dashboard') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>
</div>

@endsection
