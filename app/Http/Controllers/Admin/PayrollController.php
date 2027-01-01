<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salary;
use App\Models\Crew;
use App\Models\CrewApplication;
use App\Models\Vacancy;
use App\Models\Vessel;
use Carbon\Carbon;
use App\Exports\PayrollExport;
use App\Models\Company;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $selected_month = $request->month ?? now()->month;
        $selected_year = $request->year ?? now()->year;

        // Get salary records
        $salaries = Salary::with([
            'crew',
            'application',
            'vacancy',
            'vessel',
            'draft_user',
        ])
            ->where('month', $selected_month)
            ->where('year', $selected_year)
            ->latest()
            ->get();

        // Vessel-wise payroll summary
        $vesselSalaries = $salaries
            ->groupBy('vessel_id')
            ->map(function ($items) {
                return [
                    'vessel' => $items->first()->vessel,
                    'total_salary' => $items->sum('net_salary'),
                    'total_records' => $items->count(),
                    'confirmed_records' => $items->where('status', 'confirm')->count(),
                ];
            })
            ->values();

        // Payroll status counts
        $statusCounts = [
            'draft' => $salaries->where('status', 'draft')->count(),
            'authorized' => $salaries->where('status', 'authorized')->count(),
            'approved' => $salaries->where('status', 'approved')->count(),
            'dispatched' => $salaries->where('status', 'dispatched')->count(),
            'confirmed' => $salaries->where('status', 'confirmed')->count(),
        ];

        // Return dashboard
        return view('admin.payrolls.index', compact(
            'salaries',
            'vesselSalaries',
            'statusCounts',
            'selected_month',
            'selected_year'
        ));
    }

    public function lists(Request $request)
    {
        $selectedMonth = (int) ($request->month ?? now()->month);
        $selectedYear = (int) ($request->year ?? now()->year);
        $selectedCrewId = $request->crew_id;
        $selectedVessel = $request->vessel_id;
        $status = $request->status;

        // Get all onboarded crews
        $crews = Crew::where('status', 'onboarded')
            ->orderBy('full_name')
            ->get();

        $vessels = Salary::with('vessel')
            ->where('month', $selectedMonth)
            ->select('vessel_id')
            ->distinct()
            ->get();

        $salaries = Salary::with(['crew', 'vessel', 'application','draft_user'])
            ->where('month', $selectedMonth)
            ->where('year', $selectedYear)
            ->when($selectedCrewId, function ($query) use ($selectedCrewId) {
                $query->where('crew_id', $selectedCrewId);
            })
            ->when($selectedVessel, function ($query) use ($selectedVessel) {
                $query->where('vessel_id', $selectedVessel);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.payrolls.list', compact(
            'selectedMonth',
            'selectedYear',
            'selectedCrewId',
            'selectedVessel',
            'status',
            'crews',
            'vessels',
            'salaries'
        ));
    }

    public function individualPayroll(Request $request)
    {
        // Selected payroll filters
        $selectedMonth = (int) ($request->month ?? now()->month);
        $selectedYear = (int) ($request->year ?? now()->year);

        // Get all onboarded crews
        $crews = Crew::whereHas('salaries', function ($query) use ($selectedYear) {
            $query->where('year', $selectedYear);
        })
            ->orderBy('full_name')
            ->get();



        // Selected crew
        $selectedCrewId = $request->crew_id
            ?? $crews->first()?->id;

        $selectedCrew = $crews->firstWhere('id', $selectedCrewId);

        // Selected crew's salary for selected month
        $salary = Salary::with([
            'crew',
            'vessel',
            'application',
            'vacancy',
        ])
            ->where('crew_id', $selectedCrewId)
            ->where('month', $selectedMonth)
            ->where('year', $selectedYear)
            ->when($request->filled('vessel_id'), function ($query) use ($request) {
                $query->where('vessel_id', $request->vessel_id);
            })
            ->first();
        // dd($salary);

        // Individual crew payment history
        $paymentHistory = Salary::with([
            'vessel',
        ])->where('status', 'confirmed')
            ->where('crew_id', $selectedCrewId)
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        // Selected vessel
        $selectedVessel = $request->vessel_id;

        $vessels = Salary::with('vessel')
            ->where('month', $selectedMonth)
            ->select('vessel_id')
            ->distinct()
            ->get();

        return view('admin.payrolls.individual', compact(
            'crews',
            'selectedCrew',
            'selectedCrewId',
            'selectedMonth',
            'selectedYear',
            'selectedVessel',
            'salary',
            'paymentHistory',
            'vessels',
        ));
    }


    public function fleetSummary(Request $request)
    {
        $selected_month = (int) ($request->month ?? now()->month);
        $selected_year = (int) ($request->year ?? now()->year);

        // Get payroll records for selected period
        $salaries = Salary::with('vessel')
            ->where('month', $selected_month)
            ->where('year', $selected_year)
            ->where('status', '!=', 'cancelled')
            ->get();

        // Currency-wise fleet summary
        $currencySummaries = $salaries
            ->groupBy('currency')
            ->map(function ($items) {
                $net = $items->sum('net_salary');
                $paid = $items->sum('paid_amount');

                return [
                    'currency' => $items->first()->currency,
                    'net_salary' => $net,
                    'paid_amount' => $paid,
                    'outstanding' => max(0, $net - $paid),
                    'payroll_count' => $items->count(),
                    'crew_count' => $items->pluck('crew_id')->unique()->count(),
                ];
            });

        // Vessel-wise summary, separated by currency
        $vesselSummaries = $salaries
            ->groupBy(function ($salary) {
                return $salary->vessel_id . '_' . $salary->currency;
            })
            ->map(function ($items) {
                $first = $items->first();

                $net = $items->sum('net_salary');
                $paid = $items->sum('paid_amount');

                return [
                    'vessel_id' => $first->vessel_id,
                    'vessel_name' => $first->vessel?->name ?? 'Unassigned Vessel',
                    'currency' => $first->currency,
                    'crew_count' => $items->pluck('crew_id')->unique()->count(),
                    'payroll_count' => $items->count(),
                    'net_salary' => $net,
                    'paid_amount' => $paid,
                    'outstanding' => max(0, $net - $paid),
                ];
            })
            ->values();

        // Status-wise breakdown, separated by currency
        $statusBreakdown = $salaries
            ->groupBy(fn($salary) => $salary->currency . '_' . $salary->status)
            ->map(function ($items) {
                return [
                    'currency' => $items->first()->currency,
                    'status' => $items->first()->status,
                    'amount' => $items->sum('net_salary'),
                ];
            })
            ->values();

        $totalPayrollRows = $salaries->count();

        return view('admin.payrolls.fleet_summary', compact(
            'selected_month',
            'selected_year',
            'currencySummaries',
            'vesselSummaries',
            'statusBreakdown',
            'totalPayrollRows'
        ));
    }

    public function vesselSummary(Request $request)
    {
        $vacancy = Vacancy::where('status', 'Closed')
            ->orderByDesc('id')
            ->first();

        $selected_vessel = $request->vessel_id ?: $vacancy?->vessel_id;
        $selected_month = (int) ($request->month ?? now()->month);
        $selected_year = (int) ($request->year ?? now()->year);

        $vessels = Vessel::orderBy('name')->get();

        $salaries = collect();
        $currencySummaries = collect();

        if ($selected_vessel) {
            $salaries = Salary::with(['crew', 'vessel', 'draft_user', 'approve_user', 'authorize_user', 'confirm_user', 'dispatch_user'])
                ->where('vessel_id', $selected_vessel)
                ->where('month', $selected_month)
                ->where('year', $selected_year)
                ->where('status', '!=', 'cancelled')
                ->orderBy('crew_id')
                ->get();


            $currencySummaries = $salaries
                ->groupBy('currency')
                ->map(function ($items) {
                    $net = $items->sum('net_salary');
                    $paid = $items
                        ->where('status', 'confirmed')
                        ->sum('paid_amount');

                    return [
                        'currency' => $items->first()->currency,
                        'crew_count' => $items->pluck('crew_id')->unique()->count(),
                        'payroll_count' => $items->count(),
                        'net_salary' => $net,
                        'paid_amount' => $paid,
                        'outstanding' => max(0, $net - $paid),
                    ];
                });
        }

        $vacancy = Vacancy::with([
            'applications' => function ($query) {
                $query->where('status', 'onboarded');
            }
        ])
            ->where('vessel_id', $selected_vessel)
            ->where('status', 'Closed')
            ->orderBy('id', 'desc')
            ->get();

        $applications = CrewApplication::where('status', 'onboarded')
            ->whereHas('vacancy', function ($query) use ($selected_vessel) {
                $query->where('vessel_id', $selected_vessel)
                    ->where('status', 'Closed');
            })
            ->whereDoesntHave('salary', function ($query) use ($selected_month, $selected_year) {
                $query->where('month', $selected_month)
                    ->where('year', $selected_year);
            })
            ->latest('id')
            ->get();

        return view('admin.payrolls.vessel_summary', compact(
            'vessels',
            'selected_vessel',
            'selected_month',
            'selected_year',
            'salaries',
            'currencySummaries',
            'applications'
        ));
    }

    public function aplicationSubmit(Request $request, CrewApplication $application)
    {
        $monthlySalary = (float) $application->salary;
        $contractMonths = (int) $application->vacancy->contract_months;


        $joiningDate = $application->expected_joining
            ? Carbon::parse($application->expected_joining)
            : now();

        // Calculate contract salary
        $contractSalary = $monthlySalary * $contractMonths;

        $month = $request->month;
        $year = $request->year;

        $old_salary = Salary::where('application_id', $application->id)
            ->where('crew_id', $application->crew_id)
            ->first();

        $date = now();

        if ($old_salary) {
            $day = \Carbon\Carbon::parse($old_salary->day)->day;

            $date = \Carbon\Carbon::create($year, $month, $day)->format('Y-m-d');
        }

        // Prevent duplicate salary
        $sallary = Salary::firstOrCreate(
            [
                'application_id' => $application->id,
                'month' => $month,
                'year' => $year,
            ],
            [
                'user_id' => $application->crew->user_id,
                'crew_id' => $application->crew_id,
                'vacancy_id' => $application->vacancy->id,
                'vessel_id' => $application->vacancy->vessel_id,

                'contract_salary' => $contractSalary,
                'contract_months' => $contractMonths,

                'basic_salary' => $monthlySalary,
                'allowance' => 0,
                'bonus' => 0,
                'overtime' => 0,

                'gross_salary' => $monthlySalary,
                'deduction' => 0,
                'advance_deduction' => 0,
                'net_salary' => $monthlySalary,

                'paid_amount' => 0,
                'currency' => 'USD',
                'status' => 'draft',
                'day' => $date,
            ]
        );

        return back()->with('success', 'Salary generated successfully');
    }

    public function completedSalary(CrewApplication $application)
    {
        $application->update([
            'status' => 'completed',
        ]);

        $application->crew()->update([
            'status' => 'home',
        ]);

        $vacancy = Vacancy::with('applications')
            ->findOrFail($application->vacancy_id);

        $totalApplications = $vacancy->applications()->count();

        $completedApplications = $vacancy->applications()
            ->where('status', 'completed')
            ->count();



        if ($totalApplications > 0 && $totalApplications == $completedApplications) {
            $vacancy->update([
                'status' => 'Completed',
            ]);
        }

        return back()->with('success', 'Salary completed successfully.');
    }



    public function update(Request $request, Salary $salary)
    {

        $validated = $request->validate([
            'days' => ['required', 'numeric', 'min:0', 'max:31'],

            'basic_salary' => ['nullable', 'numeric', 'min:0'],
            'allowance' => ['nullable', 'numeric', 'min:0'],
            'leave_pay' => ['nullable', 'numeric', 'min:0'],
            'overtime' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'crew_incentive' => ['nullable', 'numeric', 'min:0'],

            // Form uses agency_deduction, database uses deduction
            'agency_deduction' => ['nullable', 'numeric', 'min:0'],
            'advance_deduction' => ['nullable', 'numeric', 'min:0'],

            // This is the new payment amount, not the cumulative amount
            'paid_amount' => ['nullable', 'numeric', 'min:0'],

            'payer' => ['required', 'string', 'in:Shipowner,Company'],
            'notes' => ['nullable', 'string'],

            'status' => [
                'required',
                'in:draft,authorized,approved,dispatched,confirmed'
            ],
        ]);

        $days = (int) $validated['days'] -1;

        $created_date = Carbon::now()->subDays($days);
        $validated['day'] = $created_date;
        unset($validated['days']);
        $validated['paid_amount'] += $salary->paid_amount;
        $validated['gross_salary'] =
            ($validated['basic_salary'] ?? 0) +
            ($validated['leave_pay'] ?? 0) +
            ($validated['allowance'] ?? 0) +
            ($validated['overtime'] ?? 0) +
            ($validated['bonus'] ?? 0) +
            ($validated['crew_incentive'] ?? 0);

        // Net Salary
        $validated['net_salary'] =
            $validated['gross_salary'] -
            ($validated['advance_deduction'] ?? 0) -
            ($validated['agency_deduction'] ?? 0);

        switch ($validated['status']) {

            case 'draft':
                $validated['draft_by'] = auth()->id();
                $validated['draft_at'] = now();
                $validated['approved_by'] = null;
                $validated['approved_at'] = null;
                $validated['authorized_by'] = null;
                $validated['authorized_at'] = null;
                $validated['dispatched_by'] = null;
                $validated['dispatched_at'] = null;
                break;

            case 'approved':
                $validated['approved_by'] = auth()->id();
                $validated['approved_at'] = now();
                $validated['authorized_by'] = null;
                $validated['authorized_at'] = null;
                $validated['dispatched_by'] = null;
                $validated['dispatched_at'] = null;
                break;

            case 'authorized':
                $validated['authorized_by'] = auth()->id();
                $validated['authorized_at'] = now();
                $validated['dispatched_by'] = null;
                $validated['dispatched_at'] = null;
                break;

            case 'dispatched':
                $validated['dispatched_by'] = auth()->id();
                $validated['dispatched_at'] = now();
                break;

            case 'confirmed':
                $validated['confirmed_by'] = auth()->id();
                $validated['confirmed_at'] = now();
                break;
        }

        $salary->update($validated);

        return back()->with('success', 'Payroll has been update successfully');
    }

    public function show(Request $request, Salary $salary)
    {
        $print = $request->print;
        return view('admin.payrolls.show', compact('salary', 'print'));
    }


    public function export(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'type' => ['required', 'in:excel,pdf'],
            'vessel_id' => ['nullable', 'integer', 'exists:vessels,id'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
        ]);

        // Build common query
        $query = Salary::with([
            'crew',
            'vessel',
            'application',
        ])
            ->where('month', $validated['month'])
            ->where('year', $validated['year']);

        // Optional vessel filter
        if (!empty($validated['vessel_id'])) {
            $query->where('vessel_id', $validated['vessel_id']);
        }

        $salaries = $query->orderBy('id')->get();

        // Check records
        if ($salaries->isEmpty()) {
            return back()->with('error', 'No payroll records found.');
        }

        // Calculate totals
        $total = [
            'contract_salary' => $salaries->sum('contract_salary'),
            'basic_salary' => $salaries->sum('basic_salary'),
            'allowance' => $salaries->sum('allowance'),
            'bonus' => $salaries->sum('bonus'),
            'overtime' => $salaries->sum('overtime'),
            'gross_salary' => $salaries->sum('gross_salary'),
            'deduction' => $salaries->sum('deduction'),
            'advance_deduction' => $salaries->sum('advance_deduction'),
            'net_salary' => $salaries->sum('net_salary'),
            'paid_amount' => $salaries->sum('paid_amount'),
        ];

        $total['due_amount'] = max(
            0,
            $total['net_salary'] - $total['paid_amount']
        );

        // Payroll period
        $monthName = Carbon::createFromDate(
            $validated['year'],
            $validated['month'],
            1
        )->format('F');

        // Vessel name
        $vesselName = !empty($validated['vessel_id'])
            ? (
                $salaries->first()->vessel?->name
                ?? $salaries->first()->vessel?->vessel_name
                ?? 'Vessel'
            )
            : 'All Vessels';

        // Filename
        $fileName = 'Payroll_' .
            ($validated['vessel_id'] ?? 'All_Vessels') . '_' .
            $validated['year'] . '_' .
            str_pad($validated['month'], 2, '0', STR_PAD_LEFT);

        $company = Company::where('status', '1')->first();

        // Excel export
        if ($validated['type'] === 'excel') {

            return Excel::download(
                new PayrollExport(
                    $salaries,
                    $total,
                    $monthName,
                    $validated['year'],
                    $vesselName,
                    $company
                ),
                $fileName . '.xlsx'
            );
        }

        // PDF export
        $pdf = Pdf::loadView(
            'admin.payrolls.export.pdf',
            compact(
                'salaries',
                'total',
                'monthName',
                'validated',
                'vesselName',
                'company'
            )
        )->setPaper('a4', 'landscape');

        $pdf->getDomPDF()->render();

        $canvas = $pdf->getDomPDF()->getCanvas();

        $font = $pdf->getDomPDF()
            ->getFontMetrics()
            ->getFont('DejaVu Sans', 'normal');

        $canvas->page_text(
            750,
            570,
            "Page {PAGE_NUM} of {PAGE_COUNT}",
            $font,
            8,
            [0, 0, 0]
        );

        return $pdf->download($fileName . '.pdf');
    }
}
