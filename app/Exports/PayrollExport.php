<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PayrollExport implements Export, WithMultipleSheets
{
    protected $salaries;
    protected $total;
    protected $monthName;
    protected $year;
    protected $vesselName;

    public function __construct(
        $salaries,
        $total,
        $monthName,
        $year,
        $vesselName,
        $company,
    ) {
        $this->salaries = $salaries;
        $this->total = $total;
        $this->monthName = $monthName;
        $this->year = $year;
        $this->vesselName = $vesselName;
        $this->company = $company;
    }

    public function sheets(): array
    {
        return [
            new PayrollDetailsSheet(
                $this->salaries,
                $this->total,
                $this->monthName,
                $this->year,
                $this->vesselName,
                $this->company,
            ),
        ];
    }
}