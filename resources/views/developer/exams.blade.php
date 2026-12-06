@extends('layouts.developer.master')

@section('content')
<main class="container py-5">
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">{{ session('error') }}</div>
    @endif
    <div class="row mb-5 align-items-center">
        <div class="col-lg-5">
            <h2 class="fw-bold mb-2">Available Exams</h2>
            <p class="text-muted mb-0">Choose an exam to test your skills and earn your certification.</p>
        </div>

        <div class="col-lg-7 text-lg-end mt-4 mt-lg-0">
            <form action="{{ route('developer.exams') }}" method="GET"
                  class="d-flex flex-column flex-md-row justify-content-lg-end gap-2 align-items-center">
                <div class="input-group shadow-sm border-0 rounded-3 overflow-hidden" style="max-width: 280px;">
                    <span class="input-group-text bg-white border-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control border-0 py-2" placeholder="Search for exams...">
                </div>

                <select name="field" class="form-select w-auto shadow-sm border-0">
                    <option value="">All Fields</option>
                    @foreach ($fields as $field)
                        <option value="{{ $field->id }}" @selected((string) request('field') === (string) $field->id)>
                            {{ $field->name }}
                        </option>
                    @endforeach
                </select>

                <select name="level" class="form-select w-auto shadow-sm border-0">
                    <option value="">All Levels</option>
                    <option value="junior" @selected(request('level') === 'junior')>Junior</option>
                    <option value="mid" @selected(request('level') === 'mid')>Mid</option>
                    <option value="senior" @selected(request('level') === 'senior')>Senior</option>
                </select>

                <button type="submit" class="btn btn-primary shadow-sm fw-bold px-3">Apply</button>

                @if (request()->hasAny(['search', 'field', 'level']) && (request('search') || request('field') || request('level')))
                    <a href="{{ route('developer.exams') }}" class="btn btn-light border shadow-sm px-3">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($exams as $exam)
            @php
                $levelBadge = match ($exam->level) {
                    'junior' => 'bg-info-subtle text-info',
                    'mid' => 'bg-secondary-subtle text-secondary',
                    'senior' => 'bg-danger-subtle text-danger',
                    default => 'bg-secondary-subtle text-secondary',
                };
            @endphp

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 p-4 border-0 shadow-sm card-hover">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                            {{ $exam->field->name ?? 'General' }}
                        </span>
                        <span class="badge {{ $levelBadge }} px-3 py-2 rounded-pill fw-medium text-capitalize">
                            {{ $exam->level }}
                        </span>
                    </div>

                    <h5 class="fw-bold mb-3">{{ $exam->title }}</h5>
                    <p class="text-muted mb-4 fs-6">
                        {{ $exam->description ?: 'Complete this assessment to test your practical skills.' }}
                    </p>

                    <div class="d-flex align-items-center mb-4 text-muted small">
                        <span class="me-3">
                            <i class="bi bi-clock me-1"></i> {{ $exam->duration_minutes }} Mins
                        </span>
                        <span>
                            <i class="bi bi-list-check me-1"></i> {{ $exam->questions_count }} Questions
                        </span>
                    </div>

                                        <div class="mt-auto">
                        @if ($exam->has_in_progress)
                            {{-- Already started: go straight back to the exam (start() resumes it) --}}
                            <form action="{{ route('developer.exams.start', $exam) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-warning w-100 shadow-sm py-2 fw-bold">
                                    <i class="bi bi-play-circle me-1"></i> Continue Exam
                                </button>
                            </form>
                        @else
                            <a href="{{ route('developer.exams.instructions', $exam->id) }}"
                               class="btn btn-primary w-100 shadow-sm py-2">
                                Start Exam
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-5 border-0 shadow-sm text-center">
                    <h5 class="fw-bold mb-2">No exams found</h5>
                    <p class="text-muted mb-3">Try changing your search keyword, field, or level filter.</p>
                    <div>
                        <a href="{{ route('developer.exams') }}" class="btn btn-outline-primary px-4">
                            Show All Exams
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</main>
@endsection