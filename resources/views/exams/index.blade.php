
@extends('layouts.student')

@section('title', 'Exams')

@section('content')

<div class="container py-5">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-2" style="color: #0b3281;">
                <i class="fas fa-book-reader me-2"></i>
                Available Exams
            </h2>
            <p class="text-muted mb-0">
                View and take exams for your purchased courses.
            </p>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-warning mb-4">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Exam Cards --}}
    <div class="row g-4">

        @forelse($exams as $exam)

            <div class="col-lg-4 col-md-6">

                <div class="card h-100 border-0 shadow-sm"
                     style="border-radius: 15px; overflow: hidden;">

                    <div class="card-body p-4">

                        {{-- Course --}}
                        <span class="badge mb-3"
                              style="background: #eaf0ff; color: #0b3281;">
                            <i class="fas fa-book me-1"></i>
                            {{ $exam->course->title ?? 'Course' }}
                        </span>

                        {{-- Exam Title --}}
                        <h5 class="fw-bold mb-3" style="color: #0b3281;">
                            {{ $exam->title }}
                        </h5>

                        {{-- Description --}}
                        <p class="text-muted mb-4">
                            {{ $exam->description ?: 'Complete this examination to test your knowledge.' }}
                        </p>

                        <hr>

                        {{-- Exam Information --}}
                        <div class="mb-3">

                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar-alt me-2"
                                   style="color: #ff7a00; width: 18px;"></i>
                                <span class="text-muted">
                                    {{ $exam->exam_date
                                        ? $exam->exam_date->format('d M Y')
                                        : 'Date not set' }}
                                </span>
                            </div>

                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock me-2"
                                   style="color: #ff7a00; width: 18px;"></i>
                                <span class="text-muted">
                                    {{ $exam->start_time
                                        ? \Carbon\Carbon::parse($exam->start_time)->format('h:i A')
                                        : 'Time not set' }}

                                    @if($exam->end_time)
                                        - {{ \Carbon\Carbon::parse($exam->end_time)->format('h:i A') }}
                                    @endif
                                </span>
                            </div>

                            <div class="d-flex align-items-center">
                                <i class="fas fa-question-circle me-2"
                                   style="color: #ff7a00; width: 18px;"></i>
                                <span class="text-muted">
                                    {{ $exam->questions->count() }} Questions
                                </span>
                            </div>

                        </div>

                    </div>

                    {{-- Action --}}
                    <div class="card-footer bg-white border-0 p-4 pt-0">

                        @php
                            $now = now(config('app.timezone'));

                            $examStartAt = $exam->exam_date
                                ? \Carbon\Carbon::parse(
                                    $exam->exam_date->format('Y-m-d') . ' ' .
                                    ($exam->start_time ?: '00:00:00'),
                                    config('app.timezone')
                                )
                                : null;

                            $examEndAt = $exam->exam_date
                                ? \Carbon\Carbon::parse(
                                    $exam->exam_date->format('Y-m-d') . ' ' .
                                    ($exam->end_time ?: '23:59:59'),
                                    config('app.timezone')
                                )
                                : null;

                            $isUpcoming = $examStartAt && $now->lt($examStartAt);
                            $isClosed = $examEndAt && $now->gt($examEndAt);

                            $existingAttempt = $exam->attempts()
                                ->where('user_id', auth()->id())
                                ->first();
                        @endphp

                        {{-- Already submitted --}}
                        @if($existingAttempt && $existingAttempt->status === 'submitted')

                            @if($exam->results_published == 1)
                                <a href="{{ route('exams.take', $exam) }}"
                                class="btn w-100 text-white fw-semibold"
                                style="background: #198754; border-radius: 8px; padding: 11px;">
                                    <i class="fas fa-check-circle me-2"></i>
                                    View Submission
                                </a>
                            @else
                                <button type="button"
                                        class="btn w-100 fw-semibold"
                                        disabled
                                        style="background: #e9ecef; color: #6c757d; border-radius: 8px; padding: 11px;">
                                    <i class="fas fa-clock me-2"></i>
                                    Result Not Published
                                </button>
                            @endif

                        {{-- Exam has not started --}}
                        @elseif($isUpcoming)

                            <button type="button"
                                    class="btn w-100 fw-semibold"
                                    disabled
                                    style="background: #e9ecef; color: #6c757d; border-radius: 8px; padding: 11px;">
                                <i class="fas fa-clock me-2"></i>
                                Not Started Yet
                            </button>

                            <p class="text-muted small text-center mt-2 mb-0">
                                Starts {{ $examStartAt->format('d M Y, h:i A') }}
                            </p>

                        {{-- Exam has closed --}}
                        @elseif($isClosed)

                            <button type="button"
                                    class="btn w-100 fw-semibold text-center"
                                    disabled
                                    style="background: #f8d7da; color: #842029; border-radius: 8px; padding: 11px;">
                                <i class="fas fa-calendar-times me-2"></i>
                                Exam Closed
                            </button>

                        {{-- Exam is available --}}
                        @else

                            <form action="{{ route('exams.start', $exam) }}" method="POST">
                                @csrf

                                <button type="submit"
                                        class="btn w-100 text-white fw-semibold"
                                        style="background: #0b3281; border-radius: 8px; padding: 11px;">

                                    {{ $existingAttempt ? 'Continue Exam' : 'Start Exam' }}

                                    <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </form>

                            @if($examEndAt)
                                <p class="text-muted small text-center mt-2 mb-0">
                                    Ends {{ $examEndAt->format('d M Y, h:i A') }}
                                </p>
                            @endif

                        @endif

                    </div>
                </div>
            </div>
        @empty

            <div class="col-12">
                <div class="text-center py-5 bg-light rounded-4">

                    <i class="fas fa-file-alt fa-3x mb-3"
                       style="color: #0b3281;"></i>

                    <h5 class="fw-bold">No Exams Available</h5>

                    <p class="text-muted mb-0">
                        There are currently no exams available for your purchased courses.
                    </p>

                </div>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if($exams instanceof \Illuminate\Pagination\AbstractPaginator)
        <div class="mt-4">
            {{ $exams->links() }}
        </div>
    @endif

</div>

@endsection
