<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VacancyController extends Controller
{
    public function index()
    {
        $vacancies = Vacancy::latest()->paginate(15);

        return view('admin.vacancies.index', compact('vacancies'));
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
            'vessel' => ['required', 'string', 'max:255'],
            'imo' => ['nullable', 'digits:7'],

            'rank' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'nationality' => ['nullable', 'string', 'max:100'],

            'min_months' => ['nullable', 'numeric', 'min:0'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'slots' => ['required', 'integer', 'min:1'],

            'joining' => ['nullable', 'date'],
            'contract_months' => ['nullable', 'integer', 'min:1'],
            'port' => ['nullable', 'string', 'max:255'],

            'status' => [
                'required',
                Rule::in(['Open', 'On hold', 'Closed']),
            ],

            'notes' => ['nullable', 'string'],
        ]);
    }
}