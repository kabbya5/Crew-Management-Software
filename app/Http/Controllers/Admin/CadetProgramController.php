<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CadetProgram;
use Illuminate\Http\Request;

class CadetProgramController extends Controller
{
    public function active(){
        $cadet = CadetProgram::where('status', 'active')->first();
        if(!$cadet){
            $cadet = CadetProgram::orderBy('id','desc')->first();
        }

        if (!$cadet) return redirect()->route('admin.cadet.program.index')->with('info','Create your first Cadet Program using Register Cadet Program.');
        return redirect()->route('admin.cadet.program.view', $cadet->id);
    }

    public function index(Request $request){
        $query = CadetProgram::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('city', 'LIKE', "%{$search}%")
                ->orWhere('institute', 'LIKE', "%{$search}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cadets = $query->latest()->paginate(20)->withQueryString();

        if ($request->ajax()) {
            return view('admin.cadet_program._cadet_list', compact('cadets'))->render();
        }
        return view('admin.cadet_program.index', compact('cadets'));
    }

    public function create()
    {
        // Existing cadet index already provides the validated New Batch modal.
        return redirect()->route('admin.cadet.program.index');
    }

    public function destroy(CadetProgram $cadet)
    {
        // Keep historical enrolments and payment references; archive rather than destroy.
        $cadet->update(['status'=>'finished']);
        return redirect()->route('admin.cadet.program.index')->with('success','Cadet program archived without deleting history.');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'city'           => 'required|string|max:255',
            'institute'      => 'required|string|max:255',
            'description'    => 'nullable|string',
            'capacity'       => 'required|integer|min:1',
            'deck_seats'     => 'required|integer|min:0',
            'engine_seats'   => 'required|integer|min:0',
            'package_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $validated['capacity'] = $validated['deck_seats'] + $validated['engine_seats'];

        
        try {
            CadetProgram::create($validated);

            return back()->with('success', 'Cadet program created successfully.');

        } catch (\Exception $e) {

            return back()
                ->with('error', 'Something went wrong while saving the cadet program.')
                ->withInput();
        }
    }

    public function update(Request $request, CadetProgram $cadet)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'city'           => 'required|string|max:255',
            'institute'      => 'required|string|max:255',
            'description'    => 'nullable|string',
            'deck_seats'     => 'required|integer|min:0',
            'engine_seats'   => 'required|integer|min:0',
            'package_amount' => 'required|numeric|min:0',
            'status'         => 'required|in:new,active,finished',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        try {
            $cadet->update($validated);

            return redirect()
                ->back()
                ->with('success', 'Cadet program updated successfully.');

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Failed to update cadet program. Please try again.')
                ->withInput();
        }
    }

    public function view(CadetProgram $cadet){
        return view('admin.cadet_program.view', compact('cadet'));
    }
}
