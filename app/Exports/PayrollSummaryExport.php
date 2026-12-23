<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PayrollSummaryExport implements FromArray, ShouldAutoSize, WithStyles
{
    protected $total;
    protected $monthName;
    protected $vesselName;

    public function __construct($total, $monthName, $vesselName)
    {
        $this->total = $total;
        $this->monthName = $monthName;
        $this->vesselName = $vesselName;
    }

    public function array(): array
    {
        return [
            ['PAYROLL SUMMARY'],
            ['Payroll Month', $this->monthName],
            ['Vessel', $this->vesselName],
            [],
            ['Salary Head', 'Total Amount'],
            ['Contract Salary', $this->total['contract_salary']],
            ['Basic Salary', $this->total['basic_salary']],
            ['Allowance', $this->total['allowance']],
            ['Bonus', $this->total['bonus']],
            ['Overtime', $this->total['overtime']],
            ['Gross Salary', $this->total['gross_salary']],
            ['Deduction', $this->total['deduction']],
            ['Advance Deduction', $this->total['advance_deduction']],
            ['Net Salary', $this->total['net_salary']],
            ['Paid Amount', $this->total['paid_amount']],
            ['Due Amount', $this->total['due_amount']],
        ];
    }

    public function styles(Worksheet $sheet): array
{
    $sheet->mergeCells('A1:B1');

    return [
        1 => [
            'font' => [
                'bold' => true,
                'size' => 16,
            ],
        ],

        5 => [
            'font' => [
                'bold' => true,
            ],
        ],
    ];
}
}