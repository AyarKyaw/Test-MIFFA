
@extends('dashboard.layouts.master')

@section('title', 'Edit Exam - MIFFA')

@section('content')
<main class="main-content" id="main-content">
    <div class="section__content section__content--p30">
        <div class="row row-tight" style="margin-top: 16px;">
            <div class="col-md-12">

                <section class="m-card">
                    <header class="m-card__header d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="m-card__title">Edit Exam</h2>
                            <p class="m-card__subtitle">
                                Update examination details and questions
                            </p>
                        </div>

                        <a href="{{ route('admin.exams.index') }}"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="fa-solid fa-arrow-left"></i> Back
                        </a>
                    </header>

                    <div class="m-card__body p-4">

                        {{-- Validation errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.exams.update', $exam->id) }}"
                              method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Exam Information --}}
                            <h5 class="fw-bold mb-3">Exam Information</h5>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Course <span class="text-danger">*</span>
                                    </label>

                                    <select name="course_id" class="form-select" required>
                                        <option value="">Select Course</option>

                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}"
                                                {{ old('course_id', $exam->course_id) == $course->id ? 'selected' : '' }}>
                                                {{ $course->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Exam Title <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           name="title"
                                           class="form-control"
                                           value="{{ old('title', $exam->title) }}"
                                           required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        Description
                                    </label>

                                    <textarea name="description"
                                              class="form-control"
                                              rows="3">{{ old('description', $exam->description) }}</textarea>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Exam Date <span class="text-danger">*</span>
                                    </label>

                                    <input type="date"
                                           name="exam_date"
                                           class="form-control"
                                           value="{{ old('exam_date', $exam->exam_date?->format('Y-m-d')) }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Start Time <span class="text-danger">*</span>
                                    </label>

                                    <input type="time"
                                           name="start_time"
                                           class="form-control"
                                           value="{{ old('start_time', $exam->start_time ? \Carbon\Carbon::parse($exam->start_time)->format('H:i') : '') }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        End Time
                                    </label>

                                    <input type="time"
                                           name="end_time"
                                           class="form-control"
                                           value="{{ old('end_time', $exam->end_time ? \Carbon\Carbon::parse($exam->end_time)->format('H:i') : '') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Passing Mark
                                    </label>

                                    <input type="number"
                                           name="passing_mark"
                                           class="form-control"
                                           min="0"
                                           step="0.01"
                                           value="{{ old('passing_mark', $exam->passing_mark) }}">
                                </div>

                            </div>

                            <hr class="my-4">

                            {{-- Questions --}}
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1">Exam Questions</h5>
                                    <p class="text-muted mb-0">
                                        Edit existing questions or add new ones.
                                    </p>
                                </div>

                                <button type="button"
                                        class="btn btn-outline-primary btn-sm"
                                        id="addQuestion">
                                    <i class="fa-solid fa-plus"></i> Add Question
                                </button>
                            </div>

                            <div id="questionsContainer">

                                @foreach ($exam->questions as $index => $question)
                                    @php
                                        $options = $question->options ?? [];

                                        $correctOptionIndex = $question->type === 'multiple_choice'
                                            ? array_search($question->correct_answer, $options, true)
                                            : null;
                                    @endphp

                                    <input type="hidden"
                                        name="questions[{{ $index }}][id]"
                                        value="{{ $question->id }}">

                                    <div class="question-card border rounded p-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="fw-bold mb-0 question-heading">
                                                Question {{ $index + 1 }}
                                            </h6>

                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm remove-question">
                                                <i class="fa-solid fa-trash"></i> Remove
                                            </button>
                                        </div>

                                        <div class="row g-3">

                                            <div class="col-md-8">
                                                <label class="form-label fw-semibold">
                                                    Question <span class="text-danger">*</span>
                                                </label>

                                                <textarea name="questions[{{ $index }}][question]"
                                                          class="form-control"
                                                          rows="2"
                                                          required>{{ $question->question }}</textarea>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">
                                                    Question Type <span class="text-danger">*</span>
                                                </label>

                                                <select name="questions[{{ $index }}][type]"
                                                        class="form-select question-type"
                                                        required>
                                                    <option value="fill_blank" {{ $question->type === 'fill_blank' ? 'selected' : '' }}>
                                                        Fill in the Blank
                                                    </option>
                                                    <option value="multiple_choice" {{ $question->type === 'multiple_choice' ? 'selected' : '' }}>
                                                        Multiple Choice
                                                    </option>
                                                    <option value="text_answer" {{ $question->type === 'text_answer' ? 'selected' : '' }}>
                                                        Text Answer
                                                    </option>
                                                    <option value="true_false" {{ $question->type === 'true_false' ? 'selected' : '' }}>
                                                        True / False
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="col-12 question-fields">

                                                <div class="type-field fill_blank-field"
                                                     style="{{ $question->type === 'fill_blank' ? '' : 'display:none;' }}">
                                                    <label class="form-label fw-semibold">
                                                        Correct Answer
                                                    </label>

                                                    <input type="text"
                                                           name="questions[{{ $index }}][correct_answer]"
                                                           class="form-control"
                                                           value="{{ $question->type === 'fill_blank' ? $question->correct_answer : '' }}"
                                                           {{ $question->type === 'fill_blank' ? 'required' : 'disabled' }}>
                                                </div>

                                                <div class="type-field multiple_choice-field"
                                                     style="{{ $question->type === 'multiple_choice' ? '' : 'display:none;' }}">

                                                    <label class="form-label fw-semibold">
                                                        Answer Options
                                                    </label>

                                                    <div class="row g-2">
                                                        @for ($i = 0; $i < 4; $i++)
                                                            <div class="col-md-6">
                                                                <input type="text"
                                                                       name="questions[{{ $index }}][options][]"
                                                                       class="form-control"
                                                                       placeholder="Option {{ $i + 1 }}"
                                                                       value="{{ $options[$i] ?? '' }}"
                                                                       {{ $question->type === 'multiple_choice' ? 'required' : 'disabled' }}>
                                                            </div>
                                                        @endfor
                                                    </div>

                                                    <div class="mt-3">
                                                        <label class="form-label fw-semibold">
                                                            Correct Option
                                                        </label>

                                                        <select name="questions[{{ $index }}][correct_answer]"
                                                                class="form-select"
                                                                {{ $question->type === 'multiple_choice' ? 'required' : 'disabled' }}>
                                                            <option value="">Select Correct Option</option>

                                                            @for ($i = 0; $i < 4; $i++)
                                                                <option value="{{ $i }}"
                                                                    {{ (string) $correctOptionIndex === (string) $i ? 'selected' : '' }}>
                                                                    Option {{ $i + 1 }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="type-field text_answer-field"
                                                     style="{{ $question->type === 'text_answer' ? '' : 'display:none;' }}">
                                                    <p class="text-muted mb-0">
                                                        Students will write their own answers. These answers can be graded manually.
                                                    </p>
                                                </div>

                                                <div class="type-field true_false-field"
                                                     style="{{ $question->type === 'true_false' ? '' : 'display:none;' }}">
                                                    <label class="form-label fw-semibold">
                                                        Correct Answer
                                                    </label>

                                                    <select name="questions[{{ $index }}][correct_answer]"
                                                            class="form-select"
                                                            {{ $question->type === 'true_false' ? 'required' : 'disabled' }}>
                                                        <option value="">Select Answer</option>
                                                        <option value="true" {{ $question->correct_answer === 'true' ? 'selected' : '' }}>
                                                            True
                                                        </option>
                                                        <option value="false" {{ $question->correct_answer === 'false' ? 'selected' : '' }}>
                                                            False
                                                        </option>
                                                    </select>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('admin.exams.index') }}"
                                   class="btn btn-outline-secondary btn-sm">
                                    Cancel
                                </a>

                                <button type="submit"
                                        class="au-btn au-btn--green au-btn--small">
                                    <i class="fa-solid fa-save"></i> Update Exam
                                </button>
                            </div>

                        </form>
                    </div>
                </section>

            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('questionsContainer');
    const addButton = document.getElementById('addQuestion');

    let questionCount = {{ $exam->questions->count() }};

    function updateQuestionNumbers() {
        container.querySelectorAll('.question-card').forEach((card, index) => {
            card.querySelector('.question-heading').textContent =
                'Question ' + (index + 1);
        });
    }

    function toggleQuestionFields(card) {
        const typeSelect = card.querySelector('.question-type');
        const selectedType = typeSelect.value;

        card.querySelectorAll('.type-field').forEach(field => {
            const active = field.classList.contains(selectedType + '-field');

            field.style.display = active ? '' : 'none';

            field.querySelectorAll('input, select, textarea').forEach(input => {
                input.disabled = !active;
                input.required = active;
            });
        });

        // Text-answer questions do not require a correct answer.
        if (selectedType === 'text_answer') {
            card.querySelectorAll('.type-field input, .type-field select').forEach(input => {
                input.required = false;
            });
        }
    }

    function createQuestion(index) {
        const card = document.createElement('div');
        card.className = 'question-card border rounded p-3 mb-3';

        card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 question-heading">Question</h6>
                <button type="button" class="btn btn-outline-danger btn-sm remove-question">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Question <span class="text-danger">*</span></label>
                    <textarea name="questions[${index}][question]" class="form-control" rows="2" required></textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Question Type <span class="text-danger">*</span></label>
                    <select name="questions[${index}][type]" class="form-select question-type" required>
                        <option value="fill_blank">Fill in the Blank</option>
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="text_answer">Text Answer</option>
                        <option value="true_false">True / False</option>
                    </select>
                </div>

                <div class="col-12 question-fields">

                    <div class="type-field fill_blank-field">
                        <label class="form-label fw-semibold">Correct Answer</label>
                        <input type="text" name="questions[${index}][correct_answer]" class="form-control" required>
                    </div>

                    <div class="type-field multiple_choice-field" style="display:none;">
                        <label class="form-label fw-semibold">Answer Options</label>
                        <div class="row g-2">
                            ${[0, 1, 2, 3].map(i => `
                                <div class="col-md-6">
                                    <input type="text"
                                           name="questions[${index}][options][]"
                                           class="form-control"
                                           placeholder="Option ${i + 1}"
                                           disabled
                                           required>
                                </div>
                            `).join('')}
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-semibold">Correct Option</label>
                            <select name="questions[${index}][correct_answer]" class="form-select" disabled required>
                                <option value="">Select Correct Option</option>
                                <option value="0">Option 1</option>
                                <option value="1">Option 2</option>
                                <option value="2">Option 3</option>
                                <option value="3">Option 4</option>
                            </select>
                        </div>
                    </div>

                    <div class="type-field text_answer-field" style="display:none;">
                        <p class="text-muted mb-0">
                            Students will write their own answers. These answers can be graded manually.
                        </p>
                    </div>

                    <div class="type-field true_false-field" style="display:none;">
                        <label class="form-label fw-semibold">Correct Answer</label>
                        <select name="questions[${index}][correct_answer]" class="form-select" disabled required>
                            <option value="">Select Answer</option>
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </select>
                    </div>

                </div>
            </div>
        `;

        return card;
    }

    addButton.addEventListener('click', function () {
        const card = createQuestion(questionCount++);
        container.appendChild(card);
        toggleQuestionFields(card);
        updateQuestionNumbers();
    });

    container.addEventListener('change', function (event) {
        if (event.target.classList.contains('question-type')) {
            toggleQuestionFields(event.target.closest('.question-card'));
        }
    });

    container.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-question');

        if (removeButton) {
            const cards = container.querySelectorAll('.question-card');

            if (cards.length <= 1) {
                alert('An exam must have at least one question.');
                return;
            }

            removeButton.closest('.question-card').remove();
            updateQuestionNumbers();
        }
    });

    // Initialize existing questions.
    container.querySelectorAll('.question-card').forEach(card => {
        toggleQuestionFields(card);
    });

    updateQuestionNumbers();
});
</script>
@endpush
