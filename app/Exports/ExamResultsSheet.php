<?php

namespace App\Exports;

use App\Models\Exam;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class ExamResultsSheet extends DefaultValueBinder implements
    FromArray, WithHeadings, WithTitle, WithEvents, WithColumnWidths,
    WithCustomStartCell, WithCustomValueBinder, WithStrictNullComparison
{
    public function __construct(
        protected Exam $exam,
        protected Collection $results,
        protected string $name,
        protected string $color
    ) {}

    // Keep text as text, so a name starting with "=" is never run as a formula.
    public function bindValue(Cell $cell, $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function title(): string
    {
        return $this->name;
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function headings(): array
    {
        return ['No.', 'Student Name', 'NRC', 'Email', 'Exam', 'Score', 'Passing Mark', 'Result', 'Submitted At'];
    }

    public function array(): array
    {
        return $this->results->values()->map(fn ($row, $index) => [
            $index + 1,
            $row['name'],
            $row['nrc'],
            $row['email'],
            $this->exam->title,
            $row['score'],
            $this->exam->passing_mark !== null ? (float) $this->exam->passing_mark : 'N/A',
            $row['passed'] ? 'PASSED' : 'FAILED',
            $row['submitted'],
        ])->all();
    }

    public function columnWidths(): array
    {
        return ['A' => 7, 'B' => 26, 'C' => 24, 'D' => 32, 'E' => 32, 'F' => 11, 'G' => 15, 'H' => 12, 'I' => 23];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $rows = $this->results->values();
                $last = 4 + $rows->count();

                $fill = fn (string $rgb) => ['fillType' => 'solid', 'startColor' => ['rgb' => $rgb]];

                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Calibri');
                $sheet->getTabColor()->setRGB($this->color);

                // Title and summary
                $sheet->mergeCells('A1:I1')->mergeCells('A2:I2');
                $sheet->setCellValueExplicit('A1', 'MIFFA Exam Results: ' . $this->exam->title, DataType::TYPE_STRING);
                $sheet->setCellValue('A2', "{$this->name} list | Students: {$rows->count()} | Exported: " . now()->format('d M Y'));
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => $fill($this->color),
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                ]);
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'color' => ['rgb' => '555555']],
                    'alignment' => ['horizontal' => 'center'],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(34);

                // Header row
                $sheet->getStyle('A4:I4')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => $fill('0B3281'),
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(24);
                $sheet->freezePane('C5');

                if ($rows->isEmpty()) {
                    $sheet->mergeCells('A5:I5');
                    $sheet->setCellValue('A5', 'No students in this list.');
                    $sheet->getStyle('A5')->getAlignment()->setHorizontal('center');
                    $last = 5;
                } else {
                    $sheet->setAutoFilter("A4:I{$last}");
                    $sheet->getStyle("F5:G{$last}")->getNumberFormat()->setFormatCode('0.00');

                    foreach ($rows as $index => $row) {
                        $line = $index + 5;

                        if ($index % 2 === 1) {
                            $sheet->getStyle("A{$line}:I{$line}")->applyFromArray(['fill' => $fill('F3F6FC')]);
                        }

                        $sheet->getStyle("H{$line}")->applyFromArray([
                            'font' => ['bold' => true, 'color' => ['rgb' => $row['passed'] ? '1E7E34' : 'C82333']],
                            'fill' => $fill($row['passed'] ? 'E8F5E9' : 'FCE8E6'),
                        ]);
                        $sheet->getRowDimension($line)->setRowHeight(20);
                    }
                }

                $sheet->getStyle("A4:I{$last}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => 'thin', 'color' => ['rgb' => 'D5DCEB']]],
                    'alignment' => ['vertical' => 'center'],
                ]);

                foreach (['A', 'F', 'G', 'H'] as $column) {
                    $sheet->getStyle("{$column}5:{$column}{$last}")->getAlignment()->setHorizontal('center');
                }

                // Printing: landscape, one page wide, repeat the header
                $setup = $sheet->getPageSetup();
                $setup->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
                $setup->setFitToWidth(1)->setFitToHeight(0);
                $setup->setRowsToRepeatAtTopByStartAndEnd(4, 4);
            },
        ];
    }
}