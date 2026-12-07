@extends('dashboard.layouts.master')

@section('title', 'Student Exam Submission - MIFFA')

@section('content')
<main class="main-content" id="main-content">
    <div class="section__content section__content--p30">
        <div class="row row-tight" style="margin-top: 16px;">
            <div class="col-md-12">

                <section class="m-card">

                    <header class="m-card__header">
                        <div>
                            <h3 class="m-card__title">Student Exam Submission</h3>
                            <p class="m-card__subtitle">
                                {{ $exam->title }}
                            </p>
                        </div>

                       <a href="{{ route('admin.exams.results', $exam->id) }}"
                        class="au-btn au-btn--green au-btn--small">
                            <i class="fas fa-arrow-left"></i>
                            Back to Results
                        </a>
                    </header>

                    <div class="m-card__body">

                        {{-- Student Information --}}
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Student</small>
                                    <h5 class="mt-2">
                                        {{ $attempt->user->name ?? 'Unknown Student' }}
                                    </h5>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Email</small>
                                    <h5 class="mt-2">
                                        {{ $attempt->user->email ?? 'N/A' }}
                                    </h5>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Submitted At</small>
                                    <h5 class="mt-2">
                                        {{ $attempt->submitted_at
                                            ? $attempt->submitted_at->format('d M Y, h:i A')
                                            : 'N/A' }}
                                    </h5>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Score</small>
                                    <h4 class="mt-2">
                                        {{ number_format((float) $attempt->score, 2) }}
                                    </h4>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Passing Mark</small>
                                    <h4 class="mt-2">
                                        {{ $exam->passing_mark ?? 'N/A' }}
                                    </h4>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Overall Result</small>
                                    <h4 class="mt-2">
                                        @if($passed)
                                            <span class="badge"
                                                style="background-color: #28a745; color: #ffffff; padding: 8px 14px;">
                                                PASSED
                                            </span>
                                        @else
                                            <span class="badge"
                                                style="background-color: #dc3545; color: #ffffff; padding: 8px 14px;">
                                                FAILED
                                            </span>
                                        @endif
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h4 class="mb-4">Question-by-Question Review</h4>

                        @forelse($exam->questions as $index => $question)

                            @php
                                $answerRecord = $attempt->answers
                                    ->firstWhere('exam_question_id', $question->id);

                                $studentAnswer = $answerRecord->answer ?? null;

                                $options = $question->options ?? [];

                                // Convert stored option keys into their displayed labels.
                                $displayAnswer = function ($value) use ($options) {
                                    if ($value === null || $value === '') {
                                        return 'Not Answered';
                                    }

                                    if (is_array($options) && array_key_exists($value, $options)) {
                                        return $options[$value];
                                    }

                                    if (is_array($options)) {
                                        foreach ($options as $option) {
                                            if ((string) $option === (string) $value) {
                                                return $option;
                                            }
                                        }
                                    }

                                    if (in_array(strtolower((string) $value), ['true', 'false'])) {
                                        return ucfirst(strtolower((string) $value));
                                    }

                                    return $value;
                                };

                                $correctAnswer = $question->correct_answer;

                                $isCorrect = $answerRecord && $answerRecord->is_correct !== null
                                    ? (bool) $answerRecord->is_correct
                                    : (
                                        $studentAnswer !== null
                                        && strtolower(trim((string) $studentAnswer))
                                            === strtolower(trim((string) $correctAnswer))
                                    );
                            @endphp

                            <div class="border rounded p-4 mb-3"
                                 style="border-left: 5px solid {{ $isCorrect ? '#28a745' : '#dc3545' }} !important;">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">
                                        Question {{ $index + 1 }}
                                        <small class="text-muted">
                                            ({{ $question->marks }} marks)
                                        </small>
                                    </h5>

                                    @if($isCorrect)
                                        <span class="badge badge-success">
                                            CORRECT
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            WRONG
                                        </span>
                                    @endif
                                </div>

                                <p class="mb-3">
                                    <strong>{{ $question->question }}</strong>
                                </p>

                                @if(is_array($options) && count($options))
                                    <div class="mb-3">
                                        <strong>Options:</strong>

                                        <ul class="mt-2">
                                            @foreach($options as $key => $option)
                                                <li>
                                                    {{ $option }}

                                                    @if((string) $key === (string) $correctAnswer)
                                                        <span class="text-success">
                                                            (Correct Answer)
                                                        </span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="p-3 rounded"
                                             style="background: {{ $isCorrect ? '#e8f5e9' : '#fce8e6' }};">
                                            <small class="text-muted">Student's Answer</small>
                                            <h6 class="mt-2 mb-0">
                                                {{ $displayAnswer($studentAnswer) }}
                                            </h6>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <div class="p-3 rounded"
                                             style="background: #e8f5e9;">
                                            <small class="text-muted">Correct Answer</small>
                                            <h6 class="mt-2 mb-0 text-success">
                                                {{ $displayAnswer($correctAnswer) }}
                                            </h6>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        @empty
                            <div class="alert alert-info">
                                No questions found for this exam.
                            </div>
                        @endforelse

                    </div>
                </section>

            </div>
        </div>
    </div>
</main>
@endsection