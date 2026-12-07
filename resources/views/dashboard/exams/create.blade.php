
@extends('dashboard.layouts.master')

@section('title', 'Create Exam - MIFFA')

@section('content')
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

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<main class="main-content" id="main-content">
    <div class="section__content section__content--p30">
        <div class="row row-tight" style="margin-top: 16px;">
            <div class="col-md-12">

                <section class="m-card" aria-labelledby="create-exam-title">

                    {{-- Header --}}
                    <header class="m-card__header d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="m-card__title" id="create-exam-title">Create Exam</h2>
                            <p class="m-card__subtitle">
                                Set up an examination and add its questions.
                            </p>
                        </div>

                        <div>
                            <a href="{{ route('admin.exams.index') }}"
                               class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                                <i class="fa-solid fa-arrow-left"></i> Back to Exams
                            </a>
                        </div>
                    </header>

                    <div class="m-card__body p-4">

                        <form action="{{ route('admin.exams.store') }}" method="POST">
                            @csrf

                            {{-- Exam Information --}}
                            <div class="mb-4">
                                <h5 class="fw-semibold mb-3">
                                    <i class="fa-solid fa-file-circle-check me-2"></i>
                                    Exam Information
                                </h5>

                                <div class="row g-3">

                                    {{-- Course --}}
                                    <div class="col-md-12">
                                        <label for="course_id" class="form-label fw-semibold">
                                            Course <span class="text-danger">*</span>
                                        </label>

                                        <select name="course_id"
                                                id="course_id"
                                                class="form-select @error('course_id') is-invalid @enderror"
                                                required>
                                            <option value="" disabled
                                                {{ old('course_id') ? '' : 'selected' }}>
                                                Select Course
                                            </option>

                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}"
                                                    {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                    {{ $course->title }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('course_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Title --}}
                                    <div class="col-md-12">
                                        <label for="title" class="form-label fw-semibold">
                                            Exam Title <span class="text-danger">*</span>
                                        </label>

                                        <input type="text"
                                               name="title"
                                               id="title"
                                               class="form-control @error('title') is-invalid @enderror"
                                               value="{{ old('title') }}"
                                               placeholder="e.g. Final Examination"
                                               required>

                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-12">
                                        <label for="description" class="form-label fw-semibold">
                                            Description
                                        </label>

                                        <textarea name="description"
                                                  id="description"
                                                  rows="3"
                                                  class="form-control @error('description') is-invalid @enderror"
                                                  placeholder="Enter exam instructions or description...">{{ old('description') }}</textarea>

                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Date --}}
                                    <div class="col-md-4">
                                        <label for="exam_date" class="form-label fw-semibold">
                                            Exam Date <span class="text-danger">*</span>
                                        </label>

                                        <input type="date"
                                               name="exam_date"
                                               id="exam_date"
                                               class="form-control @error('exam_date') is-invalid @enderror"
                                               value="{{ old('exam_date') }}"
                                               required>

                                        @error('exam_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Start Time --}}
                                    <div class="col-md-4">
                                        <label for="start_time" class="form-label fw-semibold">
                                            Start Time <span class="text-danger">*</span>
                                        </label>

                                        <input type="time"
                                               name="start_time"
                                               id="start_time"
                                               class="form-control @error('start_time') is-invalid @enderror"
                                               value="{{ old('start_time') }}"
                                               required>

                                        @error('start_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- End Time --}}
                                    <div class="col-md-4">
                                        <label for="end_time" class="form-label fw-semibold">
                                            End Time
                                        </label>

                                        <input type="time"
                                               name="end_time"
                                               id="end_time"
                                               class="form-control @error('end_time') is-invalid @enderror"
                                               value="{{ old('end_time') }}">

                                        <div class="form-text">Optional</div>

                                        @error('end_time')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Passing Mark --}}
                                    <div class="col-md-4">
                                        <label for="passing_mark" class="form-label fw-semibold">
                                            Passing Mark
                                        </label>

                                        <input type="number"
                                               name="passing_mark"
                                               id="passing_mark"
                                               min="0"
                                               step="0.5"
                                               class="form-control @error('passing_mark') is-invalid @enderror"
                                               value="{{ old('passing_mark') }}"
                                               placeholder="e.g. 50">

                                        <div class="form-text">Optional</div>

                                        @error('passing_mark')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- Questions --}}
                            <div class="mb-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h5 class="fw-semibold mb-1">
                                            <i class="fa-solid fa-list-check me-2"></i>
                                            Exam Questions
                                        </h5>
                                        <p class="text-muted small mb-0">
                                            Add questions and select their answer types.
                                        </p>
                                    </div>

                                    <button type="button"
                                            class="au-btn au-btn--green au-btn--small border-0"
                                            id="addQuestion">
                                        <i class="fa-solid fa-plus"></i> Add Question
                                    </button>
                                </div>

                                <div id="questionsContainer">

                                    <div class="text-center text-muted py-5 border rounded"
                                         id="emptyQuestions">
                                        <i class="fa-solid fa-clipboard-question fa-2x mb-2"></i>
                                        <p class="mb-0">No questions added yet.</p>
                                        <small>Click "Add Question" to get started.</small>
                                    </div>

                                </div>
                            </div>

                            {{-- Buttons --}}
                            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.exams.index') }}"
                                   class="btn btn-light border">
                                    Cancel
                                </a>

                                <button type="submit"
                                        class="au-btn au-btn--green au-btn--small d-inline-flex align-items-center gap-1 border-0">
                                    <i class="fa-solid fa-save"></i> Save Exam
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

    let questionCount = 0;

    function createQuestion() {

        const index = questionCount++;

        const card = document.createElement('div');
        card.className = 'border rounded p-3 mb-3 question-card';

        card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="question-heading fw-semibold mb-0">
                    Question ${container.querySelectorAll('.question-card').length + 1}
                </h6>

                <button type="button"
                        class="btn btn-outline-danger btn-sm remove-question">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>

            <div class="row g-3">

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Question *</label>

                    <textarea name="questions[${index}][question]"
                              class="form-control"
                              rows="3"
                              placeholder="Enter your question..."
                              required></textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Question Type *</label>

                    <select name="questions[${index}][type]"
                            class="form-select question-type"
                            required>
                        <option value="fill_blank">Fill in the Blank</option>
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="text_answer">Text Answer</option>
                        <option value="true_false">True / False</option>
                    </select>
                </div>

            </div>

            <div class="question-options mt-3"></div>
        `;

        container.appendChild(card);

        const emptyMessage = container.querySelector('#emptyQuestions');
        if (emptyMessage) {
            emptyMessage.remove();
        }

        const typeSelect = card.querySelector('.question-type');
        const optionsContainer = card.querySelector('.question-options');

        function updateOptions() {

            const type = typeSelect.value;

            if (type === 'fill_blank') {

                optionsContainer.innerHTML = `
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">
                                Correct Answer *
                            </label>

                            <input type="text"
                                   name="questions[${index}][correct_answer]"
                                   class="form-control"
                                   placeholder="Enter the correct answer"
                                   required>
                        </div>
                    </div>
                `;

            } else if (type === 'multiple_choice') {

                optionsContainer.innerHTML = `
                    <label class="form-label fw-semibold">
                        Answer Options *
                    </label>

                    <div class="row g-3">
                        ${[0, 1, 2, 3].map(i => `
                            <div class="col-md-6">
                                <input type="text"
                                       name="questions[${index}][options][${i}]"
                                       class="form-control"
                                       placeholder="Option ${i + 1}"
                                       required>
                            </div>
                        `).join('')}
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Correct Option *
                            </label>

                            <select name="questions[${index}][correct_answer]"
                                    class="form-select"
                                    required>
                                <option value="">Select Correct Option</option>
                                <option value="0">Option 1</option>
                                <option value="1">Option 2</option>
                                <option value="2">Option 3</option>
                                <option value="3">Option 4</option>
                            </select>
                        </div>
                    </div>
                `;

            } else if (type === 'text_answer') {

                optionsContainer.innerHTML = `
                    <div class="alert alert-light border mb-0">
                        <i class="fa-solid fa-pen-to-square me-2"></i>
                        Students will write their own answers.
                        These questions can be graded manually.
                    </div>
                `;

            } else if (type === 'true_false') {

                optionsContainer.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Correct Answer *
                            </label>

                            <select name="questions[${index}][correct_answer]"
                                    class="form-select"
                                    required>
                                <option value="">Select Answer</option>
                                <option value="true">True</option>
                                <option value="false">False</option>
                            </select>
                        </div>
                    </div>
                `;
            }
        }

        typeSelect.addEventListener('change', updateOptions);
        updateOptions();

        // Remove question
        card.querySelector('.remove-question').addEventListener('click', function () {

            card.remove();

            container.querySelectorAll('.question-card').forEach((item, i) => {
                item.querySelector('.question-heading').textContent =
                    `Question ${i + 1}`;
            });

            if (!container.querySelector('.question-card')) {
                container.innerHTML = `
                    <div class="text-center text-muted py-5 border rounded"
                         id="emptyQuestions">
                        <i class="fa-solid fa-clipboard-question fa-2x mb-2"></i>
                        <p class="mb-0">No questions added yet.</p>
                        <small>Click "Add Question" to get started.</small>
                    </div>
                `;
            }
        });
    }

    addButton.addEventListener('click', createQuestion);

});
</script>
@endpush
