<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\Crew;
use App\Models\Salary;
use App\Models\Vessel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $vessels = Vessel::orderByDesc('id')->limit(200)->get();
        $status = $request->status ?? 'Open';

        $vacancies = Vacancy::query()
            ->when($request->filled('rank_id'), function ($query) use ($request) {
                $query->where('rank_id', $request->rank_id);
            })
            ->when($request->filled('vessel_id'), function ($query) use ($request) {
                $query->where('vessel_id', $request->vessel_id);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('is_pinned', 'desc')->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.vacancies.index', compact('vacancies', 'vessels', 'status'));
    }

    public function create()
    {
        return view('admin.vacancies.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateVacancy($request);

        $validated['vacancy_code'] = 'VAC-' . strtoupper(Str::random(8));

        Vacancy::create($validated);

        return redirect()
            ->route('admin.vacancies.index')
            ->with('success', 'Vacancy created successfully.');
    }

    public function edit(Vacancy $vacancy)
    {
        return view('admin.vacancies.edit', compact('vacancy'));
    }

    public function update(Request $request, Vacancy $vacancy)
    {
        $validated = $this->validateVacancy($request);

        $validated['slots'] = max(
            (int) $validated['slots'],
            $vacancy->joined
        );

        $validated['is_pinned'] = $request->is_pinned ? 1 : 0;

        DB::transaction(function () use ($validated, $vacancy) {

            // Update vacancy first
            $vacancy->update($validated);

            // Generate salaries only when vacancy becomes Closed
            if ($validated['status'] === 'Closed') {

                $applications = $vacancy->applications()
                    ->where('status', 'onboarded')
                    ->with('crew')
                    ->get();
                foreach ($applications as $application) {

                    if (!$application->crew) {
                        continue;
                    }

                    if($application->salary){
                        continue;
                    }
                }
            }
        });

        return redirect()
            ->route('admin.vacancies.index')
            ->with('success', 'Vacancy updated successfully.');
    }

    public function destroy(Vacancy $vacancy)
    {
        $vacancy->delete();

        return redirect()
            ->route('admin.vacancies.index')
            ->with('success', 'Vacancy deleted successfully.');
    }

    private function validateVacancy(Request $request): array
    {
        return $request->validate([
            'client' => ['required', 'string', 'max:255'],
            'vessel_id' => ['required', 'string', 'max:255'],

            'rank_id' => ['required', 'exists:ranks,id'],

            'min_months' => ['nullable', 'numeric', 'min:0'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'slots' => ['required', 'numeric', 'min:1'],

            'deadline' => ['nullable', 'date'],
            'contract_months' => ['nullable', 'min:1'],
            'port' => ['nullable', 'string', 'max:255'],

            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowance' => ['nullable', 'numeric', 'min:0'],
            'leave_pay' => ['nullable', 'numeric', 'min:0'],
            'overtime' => ['nullable', 'numeric', 'min:0'],

            'status' => [
                'required',
                Rule::in(['Open', 'On hold', 'Closed']),
            ],

            'notes' => ['nullable', 'string'],
            'is_pinned' => ['nullable', 'integer'],
        ]);
    }

    public function applications(Vacancy $vacancy)
    {
        $applications = $vacancy->applications()->paginate(15);

        return view('admin.vacancies.applications', compact('vacancy', 'applications'));
    }

    public function match(Vacancy $vacancy, Request $request)
    {

        $query = Crew::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('mobile', 'LIKE', "%{$search}%")
                    ->orWhere('crew_id', 'LIKE', "%{$search}%")
                    ->orWhere('rank_id', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }else{
            $query->whereIn('status', ['available', 'available_for_rejoining']);
        }

        $crews = $query->where('rank_id', $vacancy->rank_id)
            ->where('available_from', '<=', $vacancy->deadline)
            ->whereDoesntHave('applications', function ($q) use ($vacancy) {
                $q->where('vacancy_id', $vacancy->id);
            })
            ->orderBy('total_service_days', 'desc')
            ->paginate(20);

        if ($request->ajax()) {
            return view(
                'admin.vacancies._crew_list',
                compact('vacancy', 'crews')
            )->render();
        }

        return view('admin.vacancies.match', compact('vacancy', 'crews'));
    }

    public function apply(Vacancy $vacancy, Crew $crew)
    {
        // Check if the crew is already applied to this vacancy
        if ($vacancy->applications()->where('crew_id', $crew->id)->exists()) {
            return redirect()
                ->back()
                ->with('error', 'This crew has already applied for this vacancy.');
        }

        // Create a new application for the crew
        $vacancy->applications()->create([
            'crew_id' => $crew->id,
            'status' => 'applied',
            'basic_salary' => $vacancy->basic_salary,
            'allowance' => $vacancy->allowance,
            'leave_pay' => $vacancy->leave_pay,
            'overtime' => $vacancy->overtime,
            'salary' => $vacancy->salary,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Crew successfully applied for the vacancy.');
    }
}
