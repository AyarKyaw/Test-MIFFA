
@extends('layouts.student')

@section('title', 'Take Exam')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0b3281;">
                {{ $exam->title }}
            </h3>

            <p class="text-muted mb-0">
                {{ $exam->course->title ?? 'Exam' }}
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            @if($attempt->status === 'submitted')
                <span class="badge bg-success p-2">
                    <i class="fas fa-check-circle me-1"></i>
                    Submitted
                </span>
            @else
                <span class="badge p-2"
                      style="background: #eaf0ff; color: #0b3281;">
                    <i class="fas fa-pencil-alt me-1"></i>
                    In Progress
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @php
        $totalQuestions = $questions->count();
        $answeredCount = $answers->filter(function ($answer) {
            return $answer !== null && trim((string) $answer) !== '';
        })->count();
    @endphp

    {{-- Submitted View --}}
    @if($attempt->status === 'submitted')

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">

                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>

                <h3 class="fw-bold">Exam Submitted</h3>

                <p class="text-muted">
                    Your answers have been submitted successfully.
                </p>

                @if($exam->results_published)
                    <h2 class="fw-bold mt-4" style="color: #0b3281;">
                        {{ number_format((float) $attempt->score, 2) }}
                    </h2>

                    <p class="text-muted">Your Score</p>

                    @if((float) $attempt->score >= (float) $exam->passing_mark)
                        <span class="badge bg-success p-2">Passed</span>
                    @else
                        <span class="badge bg-danger p-2">Not Passed</span>
                    @endif
                @else
                    <div class="alert alert-info mt-4">
                        Your results have not been published yet.
                    </div>
                @endif

                <a href="{{ route('exams.index') }}"
                   class="btn text-white mt-4"
                   style="background: #0b3281;">
                    Back to Exams
                </a>

            </div>
        </div>

    @else

        <div class="row g-4">

            {{-- Main Question Area --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="text-muted">
                                Question <span id="currentQuestionNumber">1</span>
                                of {{ $totalQuestions }}
                            </span>

                            <span class="badge"
                                  style="background: #fff0e3; color: #ff7a00;">
                                <span id="currentQuestionMarks">
                                    {{ $questions->first()->marks ?? 0 }}
                                </span>
                                Marks
                            </span>
                        </div>

                        @foreach($questions as $index => $question)

                            <div class="question-panel"
                                 data-index="{{ $index }}"
                                 data-question-id="{{ $question->id }}"
                                 data-type="{{ $question->type }}"
                                 style="{{ $index === 0 ? '' : 'display:none;' }}">

                                <h5 class="fw-bold mb-4" style="color: #0b3281;">
                                    {{ $question->question }}
                                </h5>

                                {{-- True / False --}}
                                @if($question->type === 'true_false')

                                    @foreach(['true' => 'True', 'false' => 'False'] as $value => $label)

                                        <label class="answer-option d-flex align-items-center p-3 mb-3 rounded-3"
                                               style="border: 1px solid #dee2e6; cursor: pointer;">

                                            <input
                                                type="radio"
                                                name="answer_{{ $question->id }}"
                                                value="{{ $value }}"
                                                class="form-check-input me-3 answer-input"
                                                {{ ($answers[$question->id] ?? '') === $value ? 'checked' : '' }}
                                                {{ $attempt->status === 'submitted' ? 'disabled' : '' }}
                                            >

                                            <span class="fw-semibold">
                                                {{ $label }}
                                            </span>

                                        </label>

                                    @endforeach

                                {{-- Multiple Choice --}}
                                @elseif($question->type === 'multiple_choice')

                                    @foreach(($question->options ?? []) as $optionKey => $option)

                                        @php
                                            $optionValue = is_int($optionKey)
                                                ? (string) $option
                                                : (string) $optionKey;

                                            $optionLabel = is_scalar($option)
                                                ? $option
                                                : $optionValue;
                                        @endphp

                                        <label class="answer-option d-flex align-items-center p-3 mb-3 rounded-3"
                                               style="border: 1px solid #dee2e6; cursor: pointer;">

                                            <input
                                                type="radio"
                                                name="answer_{{ $question->id }}"
                                                value="{{ $optionValue }}"
                                                class="form-check-input me-3 answer-input"
                                                {{ ($answers[$question->id] ?? '') === $optionValue ? 'checked' : '' }}
                                                {{ $attempt->status === 'submitted' ? 'disabled' : '' }}
                                            >

                                            <span class="fw-semibold">
                                                {{ $optionLabel }}
                                            </span>

                                        </label>

                                    @endforeach

                                @else

                                    {{-- Text Answer --}}
                                    <textarea
                                        class="form-control answer-input"
                                        name="answer_{{ $question->id }}"
                                        rows="4"
                                        placeholder="Write your answer here..."
                                        {{ $attempt->status === 'submitted' ? 'disabled' : '' }}
                                    >{{ $answers[$question->id] ?? '' }}</textarea>

                                @endif

                            </div>

                        @endforeach

                        {{-- Save Status --}}
                        <div class="small text-muted mt-3" id="saveStatus">
                            <i class="fas fa-cloud me-1"></i>
                            Answers are saved automatically.
                        </div>

                        <hr class="my-4">

                        {{-- Navigation --}}
                        <div class="d-flex justify-content-between">

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    id="previousButton"
                                    disabled>
                                <i class="fas fa-arrow-left me-2"></i>
                                Previous
                            </button>

                            <button type="button"
                                    class="btn text-white"
                                    id="nextButton"
                                    style="background: #0b3281;">
                                Next
                                <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                        </div>

                    </div>
                </div>

            </div>

            {{-- Question Navigator --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3" style="color: #0b3281;">
                            Question Navigator
                        </h5>

                        <div class="d-flex flex-wrap gap-2 mb-4">

                            @foreach($questions as $index => $question)

                                <button type="button"
                                        class="question-nav-btn {{ isset($answers[$question->id]) && trim((string) $answers[$question->id]) !== '' ? 'answered' : '' }}"
                                        data-index="{{ $index }}">
                                    {{ $index + 1 }}
                                </button>

                            @endforeach

                        </div>

                        <div class="small mb-2">
                            <span class="legend-dot answered-dot"></span>
                            Answered
                        </div>

                        <div class="small mb-4">
                            <span class="legend-dot unanswered-dot"></span>
                            Not answered
                        </div>

                        <div class="border-top pt-3">

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Total questions</span>
                                <strong>{{ $totalQuestions }}</strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Answered</span>
                                <strong id="answeredCount">{{ $answeredCount }}</strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Remaining</span>
                                <strong id="remainingCount">
                                    {{ $totalQuestions - $answeredCount }}
                                </strong>
                            </div>

                        </div>

                        <form method="POST"
                              action="{{ route('exams.submit', $exam) }}"
                              id="submitExamForm"
                              class="mt-4">

                            @csrf

                            <button type="submit"
                                    class="btn btn-success w-100 fw-semibold py-2">
                                <i class="fas fa-paper-plane me-2"></i>
                                Submit Exam
                            </button>

                        </form>

                    </div>
                </div>

            </div>

        </div>

    @endif

</div>

<style>
    .question-nav-btn {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        background: #fff;
        color: #333;
        font-weight: 600;
    }

    .question-nav-btn.active {
        background: #0b3281;
        border-color: #0b3281;
        color: #fff;
    }

    .question-nav-btn.answered:not(.active) {
        background: #e7f6ec;
        border-color: #28a745;
        color: #198754;
    }

    .answer-option:has(input:checked) {
        background: #eaf0ff;
        border-color: #0b3281 !important;
    }

    .legend-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 7px;
    }

    .answered-dot {
        background: #28a745;
    }

    .unanswered-dot {
        background: #dee2e6;
    }
</style>

@if($attempt->status !== 'submitted')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const panels = Array.from(document.querySelectorAll('.question-panel'));
    const navButtons = Array.from(document.querySelectorAll('.question-nav-btn'));

    const previousButton = document.getElementById('previousButton');
    const nextButton = document.getElementById('nextButton');

    const currentNumber = document.getElementById('currentQuestionNumber');
    const currentMarks = document.getElementById('currentQuestionMarks');

    const answeredCountElement = document.getElementById('answeredCount');
    const remainingCountElement = document.getElementById('remainingCount');

    const saveStatus = document.getElementById('saveStatus');
    const submitForm = document.getElementById('submitExamForm');

    const saveUrl = @json(route('exams.answer', $exam));
    const csrfToken = @json(csrf_token());

    let currentIndex = 0;
    let savingRequests = [];
    let textTimers = {};

    const answeredQuestions = new Set();

    panels.forEach((panel, index) => {
        const inputs = panel.querySelectorAll('.answer-input');

        let hasAnswer = false;

        inputs.forEach(input => {
            if (
                (input.type === 'radio' && input.checked) ||
                (input.type !== 'radio' && input.value.trim() !== '')
            ) {
                hasAnswer = true;
            }
        });

        if (hasAnswer) {
            answeredQuestions.add(index);
        }
    });

    function updateCounts() {
        const answered = answeredQuestions.size;

        answeredCountElement.textContent = answered;
        remainingCountElement.textContent = panels.length - answered;

        navButtons.forEach((button, index) => {
            button.classList.toggle(
                'answered',
                answeredQuestions.has(index)
            );
        });
    }

    function showQuestion(index) {
        if (index < 0 || index >= panels.length) {
            return;
        }

        currentIndex = index;

        panels.forEach((panel, i) => {
            panel.style.display = i === index ? 'block' : 'none';
        });

        navButtons.forEach((button, i) => {
            button.classList.toggle('active', i === index);
        });

        currentNumber.textContent = index + 1;

        const marks = panels[index].querySelector('[data-marks]');
        const questionId = panels[index].dataset.questionId;

        // Update the marks from the corresponding question card.
        currentMarks.textContent =
            panels[index].dataset.marks || currentMarks.textContent;

        previousButton.disabled = index === 0;

        nextButton.innerHTML = index === panels.length - 1
            ? 'Last Question <i class="fas fa-check ms-2"></i>'
            : 'Next <i class="fas fa-arrow-right ms-2"></i>';
    }

    function saveAnswer(panel) {
        const questionId = panel.dataset.questionId;
        const inputs = panel.querySelectorAll('.answer-input');

        let answer = '';

        const radio = panel.querySelector('input[type="radio"]:checked');

        if (radio) {
            answer = radio.value;
        } else {
            const textInput = panel.querySelector('textarea.answer-input');

            if (textInput) {
                answer = textInput.value;
            }
        }

        saveStatus.innerHTML =
            '<i class="fas fa-spinner fa-spin me-1"></i> Saving answer...';

        const request = fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                question_id: questionId,
                answer: answer,
            }),
        })
        .then(async response => {
            if (!response.ok) {
                throw new Error('Unable to save answer.');
            }

            return response.json();
        })
        .then(() => {
            if (answer.trim() !== '') {
                answeredQuestions.add(currentIndexForPanel(panel));
            } else {
                answeredQuestions.delete(currentIndexForPanel(panel));
            }

            updateCounts();

            saveStatus.innerHTML =
                '<i class="fas fa-check-circle text-success me-1"></i> Answer saved';
        })
        .catch(() => {
            saveStatus.innerHTML =
                '<i class="fas fa-exclamation-circle text-danger me-1"></i> Could not save. Please try again.';
            throw new Error('Answer save failed.');
        });

        savingRequests.push(request);

        request.finally(() => {
            savingRequests = savingRequests.filter(item => item !== request);
        });

        return request;
    }

    function currentIndexForPanel(panel) {
        return Number(panel.dataset.index);
    }

    panels.forEach(panel => {

        panel.querySelectorAll('.answer-input').forEach(input => {

            input.addEventListener('change', function () {
                saveAnswer(panel);
            });

            if (input.tagName === 'TEXTAREA') {
                input.addEventListener('input', function () {
                    clearTimeout(textTimers[panel.dataset.questionId]);

                    textTimers[panel.dataset.questionId] = setTimeout(() => {
                        saveAnswer(panel);
                    }, 600);
                });
            }

        });

    });

    navButtons.forEach(button => {
        button.addEventListener('click', function () {
            showQuestion(Number(this.dataset.index));
        });
    });

    previousButton.addEventListener('click', function () {
        showQuestion(currentIndex - 1);
    });

    nextButton.addEventListener('click', function () {
        showQuestion(currentIndex + 1);
    });

    submitForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        const unanswered = panels.length - answeredQuestions.size;

        const message = unanswered > 0
            ? `You have ${unanswered} unanswered question(s). Are you sure you want to submit? You cannot change your answers afterwards.`
            : 'Are you sure you want to submit your exam? You cannot change your answers afterwards.';

        if (!confirm(message)) {
            return;
        }

        try {
            await Promise.all(savingRequests);

            this.submit();
        } catch (error) {
            alert('Some answers could not be saved. Please try again before submitting.');
        }
    });

    updateCounts();
    showQuestion(0);

});
</script>

@endif

@endsection
