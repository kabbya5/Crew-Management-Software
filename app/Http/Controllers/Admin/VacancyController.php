<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\Crew;
use App\Models\Vessel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VacancyController extends Controller
{
    public function index()
    {
        $vessels = Vessel::orderBy('id', 'desc')->limit(20)->get();
        $vacancies = Vacancy::latest()->paginate(15);

        return view('admin.vacancies.index', compact('vacancies', 'vessels'));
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

        // Do not allow editing joined positions through this form.
        $validated['slots'] = max(
            (int) $validated['slots'],
            $vacancy->joined
        );

        $vacancy->update($validated);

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
            'title' => ['required', 'string', 'max:255'],
            'client' => ['required', 'string', 'max:255'],
            'vessel_id' => ['required', 'string', 'max:255'],

            'rank_id' => ['required', 'exists:ranks,id'],
            'nationality' => ['nullable', 'string', 'max:100'],

            'min_months' => ['nullable', 'numeric', 'min:0'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'slots' => ['required', 'numeric', 'min:1'],

            'joining' => ['nullable', 'date'],
            'contract_months' => ['nullable', 'numeric', 'min:1'],
            'port' => ['nullable', 'string', 'max:255'],

            'status' => [
                'required',
                Rule::in(['Open', 'On hold', 'Closed']),
            ],

            'notes' => ['nullable', 'string'],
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

        if ($request->filled('rank')) {
            $query->where('rank_id', $request->rank);
        }

        if ($request->filled('nation')) {
            $query->where('nationality', $request->nation);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
                
        $crews = $query->where('rank_id', $vacancy->rank_id)
            ->when($vacancy->nationality !== 'Any', function ($query) use ($vacancy) {
                $query->where('nationality', $vacancy->nationality);
            })
            ->where('available_from', '<=', $vacancy->joining)
            ->where('status', 'available_for_interview')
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
        ]);

        $crew->update(['status' => 'applied']);

        return redirect()
            ->back()
            ->with('success', 'Crew successfully applied for the vacancy.');
    }
}