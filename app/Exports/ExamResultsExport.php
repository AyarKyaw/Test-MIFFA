<?php

namespace App\Exports;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ExamResultsExport implements WithMultipleSheets
{
    protected $exam;

    public function __construct(Exam $exam)
    {
        $this->exam = $exam;
    }

    public function sheets(): array
    {
        $results = ExamAttempt::with('user.studentProfile')
            ->where('exam_id', $this->exam->id)
            ->where('status', 'submitted')
            ->orderBy('submitted_at')
            ->get()
            ->map(function ($attempt) {
                $passed = $this->exam->passing_mark !== null
                    && $attempt->score >= $this->exam->passing_mark;

                return [
                    'name'      => $attempt->user->name ?? 'Unknown Student',
                    'nrc'       => $attempt->user?->studentProfile?->nrc_number ?: 'N/A',
                    'email'     => $attempt->user->email ?? 'N/A',
                    'score'     => (float) $attempt->score,
                    'passed'    => $passed,
                    'submitted' => $attempt->submitted_at?->format('d M Y, h:i A') ?? 'N/A',
                ];
            });

        return [
            new ExamResultsSheet($this->exam, $results, 'All', '0B3281'),
            new ExamResultsSheet($this->exam, $results->where('passed', true), 'Pass', '1E7E34'),
            new ExamResultsSheet($this->exam, $results->where('passed', false), 'Fail', 'C82333'),
        ];
    }
}