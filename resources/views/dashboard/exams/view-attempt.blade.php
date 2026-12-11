@extends('dashboard.layouts.master')

@section('title', 'Student Exam Submission - MIFFA')

@section('content')

@php
    // From the student_profiles table (needs User::studentProfile()).
    $profile = $attempt->user?->studentProfile;
    $nrc = $profile?->nrc_number;

    $photo = $profile?->passport_photo;
    $photoUrl = null;
    if ($photo) {
        $photoUrl = \Illuminate\Support\Str::startsWith($photo, ['http://', 'https://'])
            ? $photo
            : asset(file_exists(public_path($photo)) ? $photo : 'storage/' . $photo);
    }

    $infoItems = [
        ['fa-user', 'Student', $attempt->user->name ?? 'Unknown Student'],
        ['fa-id-card', 'NRC', $nrc ?: 'N/A'],
        ['fa-envelope', 'Email', $attempt->user->email ?? 'N/A'],
        ['fa-clock', 'Submitted At', $attempt->submitted_at ? $attempt->submitted_at->format('d M Y, h:i A') : 'N/A'],
    ];
@endphp

<main class="main-content" id="main-content">
    <div class="section__content section__content--p30">
        <div class="row row-tight" style="margin-top: 16px;">
            <div class="col-md-12">

                <section class="m-card submission">

                    <header class="m-card__header">
                        <div>
                            <h3 class="m-card__title">Student Exam Submission</h3>
                            <p class="m-card__subtitle">{{ $exam->title }}</p>
                        </div>

                        <a href="{{ route('admin.exams.results', $exam->id) }}"
                           class="au-btn au-btn--green au-btn--small">
                            <i class="fas fa-arrow-left"></i>
                            Back to Results
                        </a>
                    </header>

                    <div class="m-card__body">

                        {{-- Student Information --}}
                        <div class="student-head">
                            @if($photoUrl)
                                <a href="{{ $photoUrl }}" target="_blank" rel="noopener" title="Open full photo">
                                    <img src="{{ $photoUrl }}" alt="Passport photo of {{ $attempt->user->name ?? 'student' }}" class="passport">
                                </a>
                            @else
                                <div class="passport no-photo">No photo</div>
                            @endif

                        <div class="row flex-grow-1">
                            @foreach($infoItems as [$icon, $label, $value])
                                <div class="col-xl-6 mb-3">
                                    <div class="info-box">
                                        <i class="fas {{ $icon }}"></i>
                                        <div>
                                            <small class="text-muted">{{ $label }}</small>
                                            <div class="info-value">{{ $value }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        </div>

                        {{-- Result Summary --}}
                        <div class="result-bar {{ $passed ? 'is-pass' : 'is-fail' }}">
                            <div>
                                <small>Score</small>
                                <strong>{{ number_format((float) $attempt->score, 2) }}</strong>
                            </div>
                            <div>
                                <small>Passing Mark</small>
                                <strong>{{ $exam->passing_mark ?? 'N/A' }}</strong>
                            </div>
                            <span class="result-pill">
                                <i class="fas {{ $passed ? 'fa-check' : 'fa-times' }}"></i>
                                {{ $passed ? 'PASSED' : 'FAILED' }}
                            </span>
                        </div>

                        <h4 class="my-4">Question-by-Question Review</h4>

                        @forelse($exam->questions as $index => $question)

                            @php
                                $answerRecord = $attempt->answers->firstWhere('exam_question_id', $question->id);
                                $studentAnswer = $answerRecord->answer ?? null;
                                $correctAnswer = $question->correct_answer;
                                $options = is_array($question->options) ? $question->options : [];

                                // Find which option a stored answer refers to (by text first for plain lists, else by key).
                                $findKey = function ($value) use ($options) {
                                    if ($value === null || $value === '') return null;
                                    foreach ($options as $key => $option) {
                                        if (is_int($key) && (string) $option === (string) $value) return $key;
                                    }
                                    return array_key_exists($value, $options) ? $value : null;
                                };

                                $displayAnswer = function ($value) use ($options, $findKey) {
                                    if ($value === null || $value === '') return 'Not Answered';
                                    $key = $findKey($value);
                                    if ($key !== null) return $options[$key];
                                    return in_array(strtolower((string) $value), ['true', 'false'])
                                        ? ucfirst(strtolower((string) $value))
                                        : $value;
                                };

                                $correctKey = $findKey($correctAnswer);
                                $skipped = $studentAnswer === null || trim((string) $studentAnswer) === '';

                                $isCorrect = $answerRecord && $answerRecord->is_correct !== null
                                    ? (bool) $answerRecord->is_correct
                                    : (! $skipped && strtolower(trim((string) $studentAnswer)) === strtolower(trim((string) $correctAnswer)));

                                $state = $isCorrect ? 'correct' : ($skipped ? 'skipped' : 'wrong');
                            @endphp

                            <div class="question-box {{ $state }}">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">
                                        Question {{ $index + 1 }}
                                        <small class="text-muted">({{ $question->marks }} marks)</small>
                                    </h5>
                                    <span class="state-pill">
                                        {{ $state === 'skipped' ? 'NOT ANSWERED' : strtoupper($state) }}
                                    </span>
                                </div>

                                <p class="mb-3"><strong>{{ $question->question }}</strong></p>

                                @if(count($options))
                                    <ul class="option-list">
                                        @foreach($options as $key => $option)
                                            <li class="{{ $correctKey !== null && (string) $key === (string) $correctKey ? 'is-answer' : '' }}">
                                                {{ $option }}
                                                @if($correctKey !== null && (string) $key === (string) $correctKey)
                                                    <i class="fas fa-check ml-1" title="Correct answer"></i>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="answer-box student">
                                            <small class="text-muted">Student's Answer</small>
                                            <h6 class="mt-2 mb-0">{{ $displayAnswer($studentAnswer) }}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="answer-box right">
                                            <small class="text-muted">Correct Answer</small>
                                            <h6 class="mt-2 mb-0 text-success">{{ $displayAnswer($correctAnswer) }}</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        @empty
                            <div class="alert alert-info">No questions found for this exam.</div>
                        @endforelse

                    </div>
                </section>

            </div>
        </div>
    </div>
</main>

<style>
    .submission .student-head { display:flex; gap:20px; align-items:flex-start; }
    .submission .passport { width:120px; height:154px; flex:0 0 120px; object-fit:cover; border:1px solid #e5e7eb; border-radius:12px; }
    .submission .no-photo { display:flex; align-items:center; justify-content:center; background:#f3f4f6; color:#6c757d; }
    @media (max-width:575px) { .submission .student-head { flex-direction:column; align-items:center; } .submission .student-head .row { align-self:stretch; } }
    .submission .info-box { display:flex; gap:12px; align-items:center; height:100%; padding:14px 16px; border:1px solid #e5e7eb; border-radius:12px; }
    .submission .info-box > i { width:38px; height:38px; flex:0 0 38px; display:flex; align-items:center; justify-content:center; border-radius:10px; background:#eaf0ff; color:#0b3281; }
    .submission .info-box > div { min-width:0; }
    .submission .info-value { font-weight:600; overflow-wrap:anywhere; }

    .submission .result-bar { display:flex; flex-wrap:wrap; gap:40px; align-items:center; padding:18px 24px; border-radius:12px; }
    .submission .result-bar small { display:block; color:#6c757d; }
    .submission .result-bar strong { font-size:1.6rem; }
    .submission .result-pill { margin-left:auto; padding:8px 18px; border-radius:99px; color:#fff; font-weight:700; }
    .submission .is-pass { background:#e8f5e9; }
    .submission .is-pass .result-pill { background:#1e7e34; }
    .submission .is-fail { background:#fce8e6; }
    .submission .is-fail .result-pill { background:#c82333; }

    .submission .question-box { --tone:#28a745; --tint:#e8f5e9; border:1px solid #e5e7eb; border-left:5px solid var(--tone); border-radius:12px; padding:22px; margin-bottom:16px; }
    .submission .question-box.wrong { --tone:#dc3545; --tint:#fce8e6; }
    .submission .question-box.skipped { --tone:#d39e00; --tint:#fff6da; }
    .submission .state-pill { padding:4px 12px; border-radius:99px; background:var(--tint); border:1px solid var(--tone); font-size:.75rem; font-weight:700; }
    .submission .option-list { list-style:none; padding:0; }
    .submission .option-list li { padding:8px 12px; margin-bottom:6px; border:1px solid #e5e7eb; border-radius:8px; }
    .submission .option-list li.is-answer { border-color:#28a745; background:#f3fbf4; color:#1e7e34; font-weight:600; }
    .submission .answer-box { height:100%; padding:14px 16px; border-radius:10px; }
    .submission .answer-box.student { background:var(--tint); }
    .submission .answer-box.right { background:#e8f5e9; }
</style>
@endsection