<?php

namespace App\Exports;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ExamResultsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $exam;

    public function __construct(Exam $exam)
    {
        $this->exam = $exam;
    }

    public function collection()
    {
        return ExamAttempt::with('user')
            ->where('exam_id', $this->exam->id)
            ->where('status', 'submitted')
            ->orderBy('submitted_at')
            ->get()
            ->map(function ($attempt, $index) {
                $passed = $this->exam->passing_mark !== null
                    && $attempt->score >= $this->exam->passing_mark;

                return [
                    $index + 1,
                    $attempt->user->name ?? 'Unknown Student',
                    $attempt->user->email ?? 'N/A',
                    $this->exam->title,
                    number_format((float) $attempt->score, 2),
                    $this->exam->passing_mark ?? 'N/A',
                    $passed ? 'PASSED' : 'FAILED',
                    $attempt->submitted_at
                        ? $attempt->submitted_at->format('d M Y, h:i A')
                        : 'N/A',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No.',
            'Student Name',
            'Email',
            'Exam',
            'Score',
            'Passing Mark',
            'Result',
            'Submitted At',
        ];
    }
}