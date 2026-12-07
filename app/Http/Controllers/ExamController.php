<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExamController extends Controller
{
    /**
     * Only allow students to access exams belonging to their purchased courses.
     */
    private function eligibleExam(Exam $exam): Exam
    {
        $user = auth()->user();

        return Exam::whereKey($exam->id)
            ->whereIn('course_id', $user->courses()->select('courses.id'))
            ->firstOrFail();
    }

    /**
     * Display available exams.
     */
    public function index()
    {
        $user = auth()->user();

        $exams = Exam::with(['course', 'questions'])
            ->whereIn(
                'course_id',
                $user->courses()->select('courses.id')
            )
            ->latest()
            ->paginate(12);

        return view('exams.index', compact('exams'));
    }

    /**
     * Start an exam or return to an existing attempt.
     */
    public function start(Exam $exam)
    {
        $exam = $this->eligibleExam($exam);

        $window = $this->examWindowStatus($exam);

        if ($window['status'] !== 'open') {
            return redirect()
                ->route('exams.index')
                ->with('error', $window['message']);
        }

        if ($exam->questions()->count() === 0) {
            return redirect()
                ->route('exams.index')
                ->with('error', 'This exam has no questions yet.');
        }

        ExamAttempt::firstOrCreate(
            [
                'exam_id' => $exam->id,
                'user_id' => auth()->id(),
            ],
            [
                'status' => 'in_progress',
                'started_at' => now(),
            ]
        );

        return redirect()->route('exams.take', $exam);
    }

    /**
     * Display the actual exam-taking page.
     */
    public function take(Exam $exam)
{
    $exam = $this->eligibleExam($exam);

    $attempt = ExamAttempt::where('exam_id', $exam->id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    // Submitted attempts can still be viewed after the exam closes.
    if ($attempt->status === 'in_progress') {
        $window = $this->examWindowStatus($exam);

        if ($window['status'] !== 'open') {
            return redirect()
                ->route('exams.index')
                ->with('error', $window['message']);
        }
    }

    $questions = $exam->questions()->get();

    $answers = $attempt->answers()
        ->pluck('answer', 'exam_question_id');

    return view('exams.take', compact(
        'exam',
        'attempt',
        'questions',
        'answers'
    ));
}

    /**
     * Save an individual answer.
     */
    public function saveAnswer(Request $request, Exam $exam)
    {
        $exam = $this->eligibleExam($exam);

        $request->validate([
            'question_id' => ['required', 'integer'],
            'answer' => ['nullable', 'string', 'max:10000'],
        ]);

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        $question = ExamQuestion::where('exam_id', $exam->id)
            ->where('id', $request->question_id)
            ->firstOrFail();

        $attempt->answers()->updateOrCreate(
            [
                'exam_question_id' => $question->id,
            ],
            [
                'answer' => $request->answer,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Answer saved.',
        ]);
    }

    /**
     * Submit the exam and calculate the score.
     */
    public function submit(Exam $exam)
    {
        $exam = $this->eligibleExam($exam);

        DB::transaction(function () use ($exam) {
            $attempt = ExamAttempt::where('exam_id', $exam->id)
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($attempt->status === 'submitted') {
                return;
            }

            $questions = $exam->questions()->get();

            $answers = $attempt->answers()
                ->get()
                ->keyBy('exam_question_id');

            $score = 0;

            foreach ($questions as $question) {
                $answer = $answers->get($question->id);

                $isCorrect = false;

                if (
                    $answer &&
                    $answer->answer !== null &&
                    $question->correct_answer !== null
                ) {
                    $studentAnswer = mb_strtolower(trim($answer->answer));
                    $correctAnswer = mb_strtolower(trim($question->correct_answer));

                    $isCorrect = $studentAnswer === $correctAnswer;
                }

                if ($answer) {
                    $answer->update([
                        'is_correct' => $isCorrect,
                    ]);
                }

                if ($isCorrect) {
                    $score += (float) $question->marks;
                }
            }

            $attempt->update([
                'score' => $score,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
        });

        return redirect()
            ->route('exams.take', $exam)
            ->with('success', 'Your exam has been submitted.');
    }

    /**
     * Check whether an exam is currently available.
     */
    private function examWindowStatus(Exam $exam): array
    {
        if (!$exam->exam_date) {
            return [
                'status' => 'open',
                'message' => 'Available',
            ];
        }

        $date = $exam->exam_date->format('Y-m-d');

        $startAt = Carbon::parse(
            $date . ' ' . ($exam->start_time ?: '00:00:00'),
            config('app.timezone')
        );

        $endAt = Carbon::parse(
            $date . ' ' . ($exam->end_time ?: '23:59:59'),
            config('app.timezone')
        );

        $now = now(config('app.timezone'));

        if ($now->lt($startAt)) {
            return [
                'status' => 'upcoming',
                'message' => 'This exam has not started yet.',
            ];
        }

        if ($now->gt($endAt)) {
            return [
                'status' => 'closed',
                'message' => 'This exam is now closed.',
            ];
        }

        return [
            'status' => 'open',
            'message' => 'Available',
        ];
    }
}