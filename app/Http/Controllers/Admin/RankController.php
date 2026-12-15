<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rank;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RankController extends Controller
{
    public function index()
    {
        $all_ranks = Rank::latest()->paginate(15);

        return view('admin.ranks.index', compact('all_ranks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:ranks,name'],
            'status' => ['nullable', 'boolean'],
        ]);

        Rank::create([
            'name' => $validated['name'],
            'status' => $request->boolean('status'),
        ]);

        return back()->with('success', 'Rank created successfully.');
    }

    public function update(Request $request, Rank $rank)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ranks', 'name')->ignore($rank->id),
            ],
            'status' => ['nullable', 'boolean'],
        ]);

        $rank->update([
            'name' => $validated['name'],
            'status' => $request->boolean('status'),
        ]);

        return back()->with('success', 'Rank updated successfully.');
    }

    public function destroy(Rank $rank)
    {
        $rank->delete();

        return back()->with('success', 'Rank deleted successfully.');
    }
}