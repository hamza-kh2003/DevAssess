@extends('layouts.admin.master')

@section('content')
 <main class="main-wrapper">
        <!-- Header -->
        @include('layouts.admin.navbar')

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Developer Exam Results</h5>
            {{-- Export with the same filters the admin applied --}}
            <a href="{{ route('admin.developer-results.export', request()->query()) }}"
               class="btn btn-outline-primary fw-bold px-4 rounded-3 shadow-none btn-sm">
                <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
            </a>
        </div>

        <!-- Filters Section -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 mt-4 p-4">
            <form action="{{ route('admin.developer-results') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-medium small text-muted">Search by Developer</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Name or Email...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium small text-muted">Filter by Field</label>
                    <select name="field" class="form-select">
                        <option value="">All Fields</option>
                        @foreach ($fields as $field)
                            <option value="{{ $field->id }}" @selected((string) request('field') === (string) $field->id)>
                                {{ $field->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium small text-muted">Filter by Level</label>
                    <select name="level" class="form-select">
                        <option value="">All Levels</option>
                        <option value="junior" @selected(request('level') === 'junior')>Junior</option>
                        <option value="mid" @selected(request('level') === 'mid')>Mid</option>
                        <option value="senior" @selected(request('level') === 'senior')>Senior</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Apply</button>
                    @if (request('search') || request('field') || request('level'))
                        <a href="{{ route('admin.developer-results') }}" class="btn btn-light border" title="Reset">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Results Table -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 py-3">Developer Name</th>
                            <th class="border-0 py-3">Exam</th>
                            <th class="border-0 py-3">Field</th>
                            <th class="border-0 py-3">Level</th>
                            <th class="border-0 py-3">Score</th>
                            <th class="border-0 py-3">Date</th>
                            <th class="border-0 py-3 pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $result)
                            @php
                                $percentage = (int) round((float) $result->percentage);
                                $level = $result->exam->level ?? null;
                                $levelBadge = match ($level) {
                                    'junior' => 'bg-info-subtle text-info',
                                    'mid'    => 'bg-secondary-subtle text-secondary',
                                    'senior' => 'bg-danger-subtle text-danger',
                                    default  => 'bg-secondary-subtle text-secondary',
                                };
                            @endphp
                            <tr>
                                <td class="ps-4 py-4">
                                    <div class="fw-bold text-dark">{{ $result->user->name ?? 'Deleted user' }}</div>
                                    <div class="text-muted small">{{ $result->user->email ?? '' }}</div>
                                </td>
                                <td>{{ $result->exam->title ?? 'Deleted exam' }}</td>
                                <td>{{ $result->exam->field->name ?? 'General' }}</td>
                                <td>
                                    <span class="badge {{ $levelBadge }} px-3 py-2 rounded-pill fw-medium text-capitalize">
                                        {{ $level ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold {{ $result->passed ? 'text-success' : 'text-danger' }}">{{ $percentage }}%</span>
                                    @if ($result->status === 'expired')
                                        <div class="text-muted small">Expired</div>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $result->submitted_at?->format('M d, Y') }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2 shadow-xs">Review Exam</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">No results found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($results->hasPages())
                <div class="card-footer bg-white border-0 py-4 d-flex justify-content-center">
                    {{ $results->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </main>
@endsection