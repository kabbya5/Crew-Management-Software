<?php

namespace App\Traits;

use App\Models\Salary;
use Carbon\Carbon;

trait ApplicationSalaryTrait
{
    public function generateSalary($application)
    {


        $numbers = preg_split('/\s*[±+-]\s*/u', $application->vacancy->contract_months);

        $first = (int) ($numbers[0] ?? 0);
        $second = (int) ($numbers[1] ?? 0);
        $total_months = $first - $second;

        $joiningDate = now();

        $joiningDate = Carbon::parse($joiningDate);

        for ($i = 0; $i < $total_months; $i++) {
            $salaryDate = $joiningDate->copy()->addMonthsNoOverflow($i);
            $monthlySalary = (float) $application->salary;
            $contractMonths = (int) $i + 1;
            $contractSalary = $monthlySalary * $contractMonths;

            Salary::firstOrCreate(
                [
                    'application_id' => $application->id,
                    'month' => $salaryDate->month,
                    'year' => $salaryDate->year,
                ],
                [
                    'contract_salary' => $contractSalary,
                    'contract_months' => $contractMonths,
                    'user_id' => $application->crew->user_id,
                    'crew_id' => $application->crew_id,
                    'vacancy_id' => $application->vacancy->id,
                    'vessel_id' => $application->vacancy->vessel_id,

                    'basic_salary' => $application->basic_salary,
                    'allowance' => $application->allowance,
                    'leave_pay' => $application->leave_pay,
                    'bonus' => 0,
                    'overtime' => $application->overtime,

                    'gross_salary' => $monthlySalary,
                    'deduction' => 0,
                    'advance_deduction' => 0,
                    'net_salary' => $monthlySalary,

                    'paid_amount' => 0,
                    'currency' => 'USD',
                    'status' => 'draft',
                    'day' => $salaryDate->toDateString(),
                ]
            );
        }
    }
}
