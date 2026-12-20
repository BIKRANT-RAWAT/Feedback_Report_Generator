
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold mb-1">Admin Dashboard</h2>

            <p class="text-muted mb-0">
                Welcome, {{ $admin->name }}
            </p>
        </div>

        <a href="{{ route('admin.programs.create') }}"
           class="btn btn-primary">
            + Create New Program
        </a>

    </div>

    <hr>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="p-3 rounded border">
                <h6 class="text-muted">Total Programs</h6>
                <h3 class="fw-bold mb-0">{{ $programs->count() }}</h3>
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-3 rounded border">
                <h6 class="text-muted">Total Feedback Submissions</h6>
                <h3 class="fw-bold mb-0">
                    {{ $programs->sum('feedbacks_count') }}
                </h3>
            </div>
        </div>

    </div>

    <h4 class="fw-bold mb-3">All Programs</h4>

    @if($programs->isEmpty())

        <div class="alert alert-info">
            No programs have been created yet.
            Click "Create New Program" to add your first program.
        </div>

    @else

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Program Name</th>
                        <th>Feedback Count</th>
                        <th>Created On</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($programs as $index => $program)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $program->name }}</strong>
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $program->feedbacks_count }}
                                </span>
                            </td>

                            <td>
                                {{ $program->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.programs.show', $program) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View Details
                                </a>
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @endif

</div>

@endsection
