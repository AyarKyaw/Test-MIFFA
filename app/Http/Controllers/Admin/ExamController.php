<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use App\Exports\ExamResultsExport;
use Maatwebsite\Excel\Facades\Excel;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exams = Exam::with('course')
            ->latest()
            ->paginate(15);

        return view('dashboard.exams.index', compact('exams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::orderBy('title')->get();

        return view('dashboard.exams.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'exam_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'passing_mark' => ['nullable', 'numeric', 'min:0'],

            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question' => ['required', 'string'],
            'questions.*.type' => [
                'required',
                'in:fill_blank,multiple_choice,text_answer,true_false',
            ],
            'questions.*.options' => ['nullable', 'array'],
            'questions.*.options.*' => ['nullable', 'string', 'max:255'],
            'questions.*.correct_answer' => ['nullable', 'string'],
        ]);

        // Validate answers according to each question type.
        foreach ($validated['questions'] as $index => $question) {
            $type = $question['type'];
            $answer = $question['correct_answer'] ?? null;

            if ($type === 'fill_blank' && blank($answer)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "questions.$index.correct_answer" => 'Please enter the correct answer.',
                ]);
            }

            if ($type === 'multiple_choice') {
                $options = $question['options'] ?? [];

                if (count($options) !== 4 || collect($options)->contains(fn ($option) => blank($option))) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "questions.$index.options" => 'Please provide all four options.',
                    ]);
                }

                if (!in_array((string) $answer, ['0', '1', '2', '3'], true)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "questions.$index.correct_answer" => 'Please select the correct option.',
                    ]);
                }
            }

            if ($type === 'true_false' && !in_array($answer, ['true', 'false'], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "questions.$index.correct_answer" => 'Please select True or False.',
                ]);
            }
        }

        DB::transaction(function () use ($validated) {
            $exam = Exam::create([
                'course_id' => $validated['course_id'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'exam_date' => $validated['exam_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'] ?? null,
                'passing_mark' => $validated['passing_mark'] ?? null,
            ]);

            foreach ($validated['questions'] as $index => $question) {
                $options = null;
                $correctAnswer = $question['correct_answer'] ?? null;

                if ($question['type'] === 'multiple_choice') {
                    $options = array_values($question['options']);

                    // Store the selected option's actual text.
                    $correctAnswer = $options[(int) $correctAnswer];
                }

                $exam->questions()->create([
                    'question' => $question['question'],
                    'type' => $question['type'],
                    'options' => $options,
                    'correct_answer' => $correctAnswer,
                    'order' => $index,
                ]);
            }
        });

        return redirect()
            ->route('admin.exams.index')
            ->with('success', 'Exam created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function results(string $id)
    {
        $exam = Exam::with([
            'course',
            'attempts.user',
        ])->findOrFail($id);

        $attempts = $exam->attempts()
            ->with('user')
            ->where('status', 'submitted')
            ->latest('submitted_at')
            ->paginate(20);

        return view('dashboard.exams.results', compact('exam', 'attempts'));
    }

    public function viewAttempt(ExamAttempt $attempt)
    {
        $attempt->load([
            'user',
            'exam.course',
            'answers.question',
        ]);

        // Only show submitted attempts.
        abort_unless($attempt->status === 'submitted', 404);

        $exam = $attempt->exam;

        $passed = $exam->passing_mark !== null
            && $attempt->score >= $exam->passing_mark;

        return view('dashboard.exams.view-attempt', compact(
            'attempt',
            'exam',
            'passed'
        ));
    }

    public function toggleResults(Exam $exam)
    {
        $exam->results_published = !$exam->results_published;
        $exam->save();

        return redirect()
            ->route('admin.exams.results', $exam->id)
            ->with(
                'success',
                $exam->results_published
                    ? 'Exam results are now visible to students.'
                    : 'Exam results are now hidden from students.'
            );
    }

    public function exportResults(Exam $exam)
    {
        return Excel::download(
            new ExamResultsExport($exam),
            'exam-results-' . $exam->id . '.xlsx'
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $exam = Exam::with('questions')->findOrFail($id);
        $courses = Course::orderBy('title')->get();

        return view('dashboard.exams.edit', compact('exam', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
        $exam = Exam::findOrFail($id);

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'exam_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'passing_mark' => ['nullable', 'numeric', 'min:0'],

            'questions' => ['required', 'array', 'min:1'],
            'questions.*.id' => ['nullable', 'integer', 'distinct', 'exists:exam_questions,id'],
            'questions.*.question' => ['required', 'string'],
            'questions.*.type' => [
                'required',
                'in:fill_blank,multiple_choice,text_answer,true_false',
            ],
            'questions.*.options' => ['nullable', 'array'],
            'questions.*.options.*' => ['nullable', 'string', 'max:255'],
            'questions.*.correct_answer' => ['nullable', 'string'],
        ]);

        // Validate that submitted question IDs belong to this exam.
        foreach ($validated['questions'] as $index => $question) {
            if (!empty($question['id'])) {
                $belongsToExam = $exam->questions()
                    ->whereKey($question['id'])
                    ->exists();

                if (!$belongsToExam) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "questions.$index.id" => 'Invalid question for this exam.',
                    ]);
                }
            }

            $type = $question['type'];
            $answer = $question['correct_answer'] ?? null;

            if ($type === 'fill_blank' && blank($answer)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "questions.$index.correct_answer" => 'Please enter the correct answer.',
                ]);
            }

            if ($type === 'multiple_choice') {
                $options = $question['options'] ?? [];

                if (
                    count($options) !== 4 ||
                    collect($options)->contains(fn ($option) => blank($option))
                ) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "questions.$index.options" => 'Please provide all four options.',
                    ]);
                }

                if (!in_array((string) $answer, ['0', '1', '2', '3'], true)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "questions.$index.correct_answer" => 'Please select the correct option.',
                    ]);
                }
            }

            if (
                $type === 'true_false' &&
                !in_array($answer, ['true', 'false'], true)
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "questions.$index.correct_answer" => 'Please select True or False.',
                ]);
            }
        }

        DB::transaction(function () use ($validated, $exam) {

            // Update exam information.
            $exam->update([
                'course_id' => $validated['course_id'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'exam_date' => $validated['exam_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'] ?? null,
                'passing_mark' => $validated['passing_mark'] ?? null,
            ]);

            $keptQuestionIds = [];

            foreach ($validated['questions'] as $index => $question) {
                $options = null;
                $correctAnswer = $question['correct_answer'] ?? null;

                if ($question['type'] === 'multiple_choice') {
                    $options = array_values($question['options']);

                    // Convert selected option index into its actual text.
                    $correctAnswer = $options[(int) $correctAnswer];
                }

                $questionData = [
                    'question' => $question['question'],
                    'type' => $question['type'],
                    'options' => $options,
                    'correct_answer' => $question['type'] === 'text_answer'
                        ? null
                        : $correctAnswer,
                    'order' => $index,
                ];

                if (!empty($question['id'])) {
                    // Update an existing question.
                    $existingQuestion = $exam->questions()
                        ->whereKey($question['id'])
                        ->firstOrFail();

                    $existingQuestion->update($questionData);

                    $keptQuestionIds[] = $existingQuestion->id;
                } else {
                    // Create a new question.
                    $newQuestion = $exam->questions()->create($questionData);

                    $keptQuestionIds[] = $newQuestion->id;
                }
            }

            // Delete questions removed from the edit form.
            $exam->questions()
                ->whereNotIn('id', $keptQuestionIds)
                ->delete();
        });

        return redirect()
            ->route('admin.exams.index')
            ->with('success', 'Exam updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $exam = Exam::findOrFail($id);

        DB::transaction(function () use ($exam) {
            $exam->questions()->delete();
            $exam->delete();
        });

        return redirect()
            ->route('admin.exams.index')
            ->with('success', 'Exam deleted successfully.');
    }
}
