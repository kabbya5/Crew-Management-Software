<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Crew;
use App\Models\CrewApplication;
use App\Models\CrewDocument;
use App\Models\Salary;
use App\Models\Vessel;
use App\Models\Vacancy;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkspaceController extends Controller
{
    private function context(Request $request): TenantContext
    {
      
        $context = $request->attributes->get('tenantContext');

        return new TenantContext(
            type: auth()->user()->role,
            id: $context->id,
            organization: $context->organization,
            user: $context->user,
            owner: $context->owner,
            roleId: $context->roleId,
        );
    }

    public function dashboard(Request $request)
    {
        $t = $this->context($request);
  
        $crewCount = $t->type === 'agency' ? $t->crew()->count() : null;
        $stats = [
            'vacancies' => $t->vacancies()->count(),
            'openVacancies' => $t->vacancies()->where('status', 'Open')->count(),
            'applications' => $t->applications()->count(),
            'vessels' => $t->type === 'shipowner' ? $t->vessels()->count() : null,
            'ownCrew' => $crewCount,
            'payroll' => $t->payroll()->where('year', now()->year)->where('month', now()->month)->sum('net_salary'),
            'documentAlerts' => $t->type === 'agency' ? CrewDocument::whereIn('crew_id', $t->crew()->select('id'))
                ->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDays(90))->count() : null,
        ];
        // Two database-backed charts; no illustrative numbers.
        $statusChart = $t->applications()->selectRaw('status,COUNT(*) AS total')
            ->groupBy('status')->orderByDesc('total')->limit(8)->get();
        $trend = collect(range(5, 0))->map(function (int $offset) use ($t) {
            $month = now()->startOfMonth()->subMonths($offset);
            $count = ($t->type === 'agency' ? $t->crew() : $t->vacancies())
                ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->count();
            return (object)['label' => $month->format('M Y'), 'total' => $count];
        });
        return view('tenants.dashboard', [
            'statusChart' => $statusChart,
            'registrationTrend' => $trend,
            'tenant' => $t,
            'tenantRole' => $t->type,
            'tenantName' => $t->organization->company,
            'stats' => $stats,
            'vacancies' => $t->vacancies()->with(['rank', 'vessel'])->orderByDesc('id')->limit(6)->get(),
            'applications' => $t->applications()->with(['crew.rank', 'vacancy.rank'])->orderByDesc('id')->limit(6)->get(),
            'crews' => $t->type === 'agency' ? $t->crew()->with('rank')->orderByDesc('id')->limit(6)->get() : collect(),
        ]);
    }
    public function profile(Request $request)
    {
        $t = $this->context($request);
        $docs = DB::table('organization_documents')->where('organization_type', $t->type)
            ->where('organization_id', $t->id)->orderByDesc('id')->get();
        return view('tenants.profile', [
            'tenant' => $t,
            'docs' => $docs,
            'tenantRole' => $t->type,
            'tenantName' => $t->organization->company
        ]);
    }
    public function updateProfile(Request $request)
    {
        $t = $this->context($request);
        abort_unless($t->owner || $t->permits('profile.update'), 403);
        $data = $request->validate([
            'company' => ['required', 'string', 'max:180'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:180'],
            'country' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:3000'],
            'licence' => $t->type === 'agency' ? ['required', 'string', 'max:100', 'unique:agencies,licence,' . $t->id] : ['nullable', 'string', 'max:100']
        ]);
        if ($t->type === 'agency') unset($data['address']);
        else unset($data['licence']);
        $t->organization->update($data);
        $t->audit('organization.profile_updated', $t->type, $t->id);
        return back()->with('success', 'Company profile saved. Verification status remains unchanged.');
    }
}
