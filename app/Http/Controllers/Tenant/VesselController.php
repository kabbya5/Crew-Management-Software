<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\Vessel;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VesselController extends Controller
{
  private function tenant(Request $request): TenantContext
  {
    return $request->attributes->get('tenantContext');
  }

  public function index(Request $request)
  {
    $agent_id = auth()->id();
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
      ->where('agency_id', $agent_id)
      ->paginate(15)
      ->appends($request->query());

    $vessel_types = Vessel::whereNotNull('vessel_type')
      ->where('vessel_type', '!=', '')
      ->where('agency_id', $agent_id)
      ->distinct()
      ->orderBy('vessel_type')
      ->pluck('vessel_type');

    return view('tenants.vessels', compact(
      'vessels',
      'vessel_types'
    ));
  }
  public function store(Request $request)
  {
    $t = $this->tenant($request);

    $data = $request->validate([
      'name' => ['required', 'string', 'max:180'],
      'imo_number' => ['nullable', 'digits:7', 'unique:vessels,imo_number'],
      'vessel_type' => ['required', 'string', 'max:180'],
      'flag' => ['nullable', 'string', 'max:120']
    ]);
    $row = Vessel::create($data + ['agency_id' => auth()->id(), 'status' => true]);
    $t->audit('vessel.created', 'vessel', $row->id);
    return back()->with('success', 'Vessel created.');
  }
  public function update(Request $request, Vessel $vessel)
  {
    $t = $this->tenant($request);

    $data = $request->validate([
      'name' => ['required', 'string', 'max:180'],
      'imo_number' => ['nullable', 'digits:7', Rule::unique('vessels', 'imo_number')->ignore($vessel->id)],
      'vessel_type' => ['required', 'string', 'max:180'],
      'flag' => ['nullable', 'string', 'max:120'],
      'status' => ['nullable', 'boolean']
    ]);
    $vessel->update($data);
    $t->audit('vessel.updated', 'vessel', $vessel->id);
    return back()->with('success', 'Vessel updated.');
  }
  public function destroy(Request $request, int $id)
  {
    $t = $this->tenant($request);
    $t->authorize('vessels.manage');
    $row = $t->vessels()->findOrFail($id);
    abort_if($row->vacancies()->exists(), 422, 'This vessel has vacancy history; mark inactive instead.');
    $row->delete();
    $t->audit('vessel.deleted', 'vessel', $id);
    return back()->with('success', 'Vessel removed.');
  }
}
