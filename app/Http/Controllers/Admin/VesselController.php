<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vessel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VesselController extends Controller
{
    public function index(Request $request)
    {
        $query = Vessel::query();

        // Text search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('imo_number', 'like', "%{$search}%")
                    ->orWhere('flag', 'like', "%{$search}%");
            });
        }

        // Vessel type filter
        if ($request->filled('vessel_type')) {
            $query->where('vessel_type', $request->vessel_type);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $vessels = $query
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        // Dropdown vessel types
        $vessel_types = Vessel::whereNotNull('vessel_type')
            ->where('vessel_type', '!=', '')
            ->distinct()
            ->orderBy('vessel_type')
            ->pluck('vessel_type');

        return view('admin.vessels.index', compact(
            'vessels',
            'vessel_types'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'imo_number' => [
                'nullable',
                'string',
                'max:20',
                'unique:vessels,imo_number',
            ],
            'vessel_type' => ['nullable', 'string', 'max:100'],
            'flag' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'boolean'],
        ]);

        $validated['vessel_type'] = $request->vessel_type === 'Other'
                        ? $request->other_vessel_type
                        : $request->vessel_type;

        Vessel::create($validated);

        return back()->with('success', 'Vessel created successfully.');
    }

    public function update(Request $request, Vessel $vessel)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'imo_number' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('vessels', 'imo_number')
                    ->ignore($vessel->id),
            ],
            'vessel_type' => ['nullable', 'string', 'max:100'],
            'flag' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'boolean'],
        ]);

        $validated['vessel_type'] = $request->vessel_type === 'Other'
                        ? $request->other_vessel_type
                        : $request->vessel_type;


        $vessel->update($validated);

        return back()->with('success', 'Vessel updated successfully.');
    }

    public function destroy(Vessel $vessel)
    {
        $vessel->delete();

        return back()->with('success', 'Vessel deleted successfully.');
    }

    public function search(Request $request)
{
    $vessels = Vessel::query()
        ->when($request->q, function ($query, $search) {
            $query->where('name', 'LIKE', "%{$search}%");
        })
        ->orderBy('name')
        ->paginate(20);

    return response()->json([
        'results' => $vessels->map(function ($vessel) {
            return [
                'id' => $vessel->id,
                'text' => $vessel->name,
            ];
        }),

        'pagination' => [
            'more' => $vessels->hasMorePages()
        ]
    ]);
}
}
