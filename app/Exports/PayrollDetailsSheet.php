<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PayrollDetailsSheet implements
    FromArray,
    ShouldAutoSize,
    WithStyles,
    WithTitle
{
    protected $salaries;
    protected $total;
    protected $monthName;
    protected $year;
    protected $vesselName;

    protected $headerRow;
    protected $totalRow;

    public function __construct(
        $salaries,
        $total,
        $monthName,
        $year,
        $vesselName
    ) {
        $this->salaries = $salaries;
        $this->total = $total;
        $this->monthName = $monthName;
        $this->year = $year;
        $this->vesselName = $vesselName;
    }

    public function title(): string
    {
        return 'Payroll Report';
    }

    public function array(): array
    {
        $rows = [];

        // Report heading
        $rows[] = ['CREW PAYROLL REPORT'];

        // Payroll period
        $rows[] = [
            'Payroll Month',
            $this->monthName,
            'Year',
            $this->year,
        ];

        // Show vessel only when a specific vessel is selected
        if ($this->vesselName !== 'All Vessels') {
            $rows[] = ['Vessel', $this->vesselName];
        }

        // Generated date
        $rows[] = [
            'Generated Date',
            now()->format('d M Y'),
        ];

        $rows[] = [];

        // Table heading row
        $rows[] = [
            'SL',
            'Crew Id',
            'Crew Name',
            'Vessel',
            'Basic Salary',
            'Allowance',
            'Bonus',
            'Overtime',
            'Gross Salary',
            'Deduction',
            'Net Salary',
            'Paid Amount',
            'Due Amount',
            'Currency',
            'Status',
        ];

        $this->headerRow = count($rows);

        // Individual salary records
        foreach ($this->salaries as $key => $salary) {
            $rows[] = [
                $key + 1,
                $salary->crew?->crew_id ?? 'N/A',
                $salary->crew?->full_name
                    ?? $salary->crew?->name
                    ?? 'N/A',
                $salary->vessel?->name
                    ?? $salary->vessel?->name
                    ?? 'N/A',
                $salary->basic_salary,
                $salary->allowance,
                $salary->bonus,
                $salary->overtime,
                $salary->gross_salary,
                $salary->deduction,
                $salary->net_salary,
                $salary->paid_amount,
                max(
                    0,
                    $salary->net_salary - $salary->paid_amount
                ),
                $salary->currency,
                ucfirst($salary->status),
            ];
        }

        // Empty row before total
        $rows[] = [];

        // Grand total
        $rows[] = [
            '',
            '',
            'GRAND TOTAL',
            '',
            $this->total['basic_salary'],
            $this->total['allowance'],
            $this->total['bonus'],
            $this->total['overtime'],
            $this->total['gross_salary'],
            $this->total['deduction'],
            $this->total['net_salary'],
            $this->total['paid_amount'],
            $this->total['due_amount'],
            '',
            '',
        ];

        $this->totalRow = count($rows);

        return $rows;
    }

    public function styles(Worksheet $sheet): ?array
    {
        // Merge report title
        $sheet->mergeCells('A1:S1');

        // Report title
        $sheet->getStyle('A1:S1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 18,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '1F2937'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        // Report heading height
        $sheet->getRowDimension(1)->setRowHeight(32);

        // Header styling
        $sheet->getStyle(
            "A{$this->headerRow}:S{$this->headerRow}"
        )->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '2563EB'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        // Grand total styling
        $sheet->getStyle(
            "A{$this->totalRow}:S{$this->totalRow}"
        )->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '1F2937'],
            ],
        ]);

        // Borders
        $sheet->getStyle(
            "A{$this->headerRow}:S{$this->totalRow}"
        )->getBorders()->getAllBorders()->setBorderStyle(
            \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
        );

        // Freeze table header
        $sheet->freezePane('A' . ($this->headerRow + 1));

        return [];
    }
}
