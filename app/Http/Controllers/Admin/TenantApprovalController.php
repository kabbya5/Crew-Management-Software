<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantApprovalController extends Controller
{
  public function index(Request $request)
  {
    $status = $request->status ?? 'pending';
    $type = $request->type ?? 'shipowner';

    $organizations = Agency::where('status', $status)->where('type', $type)
      ->latest()
      ->paginate(15)
      ->withQueryString();

    return view('admin.tenants.approvals', [
      'grants' => DB::table('crew_access_grants')
        ->whereNull('revoked_at')
        ->orderByDesc('id')
        ->limit(30)
        ->get(),

      'organizations' => $organizations,
    ]);
  }

  public function decide(Request $request, string $type, int $id)
  {
    abort_unless(in_array($type, ['agency', 'shipowner'], true), 404);
    $data = $request->validate([
      'decision' => ['required', 'in:approved,rejected,suspended'],
      'reason' => ['required_if:decision,rejected,suspended', 'nullable', 'string', 'max:2000']
    ]);

    DB::transaction(function () use ($type, $id, $data, $request) {
      $org = Agency::query()->lockForUpdate()->findOrFail($id);
      $org->status = $data['decision'];
      $org->rejection_reason = $data['reason'] ?? null;
      $org->approved_by = $request->user()->id;
      $org->approved_at = $data['decision'] === 'approved' ? now() : null;
      $org->save();
      DB::table('tenant_audit_logs')->insert([
        'actor_id' => $request->user()->id,
        'organization_type' => $type,
        'organization_id' => $id,
        'action' => 'organization.' . $data['decision'],
        'subject_type' => $type,
        'subject_id' => $id,
        'metadata' => json_encode(['reason' => $data['reason'] ?? null]),
        'ip_address' => $request->ip(),
        'created_at' => now(),
        'updated_at' => now()
      ]);
    });
    return back()->with('success', 'Company verification updated.');
  }
  public function grant(Request $request)
  {
    $data = $request->validate([
      'shipowner_id' => ['required', 'exists:shipowners,id'],
      'crew_id' => ['required', 'exists:crews,id'],
      'expires_at' => ['required', 'date', 'after:now'],
      'can_download' => ['nullable', 'boolean']
    ]);
    abort_unless(Shipowner::whereKey($data['shipowner_id'])->where('approval_status', 'approved')->exists(), 422, 'Shipowner must be approved.');
    DB::table('crew_access_grants')->updateOrInsert(
      ['shipowner_id' => $data['shipowner_id'], 'crew_id' => $data['crew_id']],
      [
        'can_view' => true,
        'can_download' => $request->boolean('can_download'),
        'expires_at' => $data['expires_at'],
        'revoked_at' => null,
        'approved_by' => $request->user()->id,
        'updated_at' => now(),
        'created_at' => now()
      ]
    );
    DB::table('tenant_audit_logs')->insert([
      'actor_id' => $request->user()->id,
      'organization_type' => 'shipowner',
      'organization_id' => $data['shipowner_id'],
      'action' => 'shipowner.crew_grant_created',
      'subject_type' => 'crew',
      'subject_id' => $data['crew_id'],
      'metadata' => json_encode(['expires_at' => $data['expires_at'], 'can_download' => $request->boolean('can_download')]),
      'ip_address' => $request->ip(),
      'created_at' => now(),
      'updated_at' => now(),
    ]);
    return back()->with('success', 'Specific crew access granted.');
  }
  public function revoke(Request $request, int $grant)
  {
    $existing = DB::table('crew_access_grants')->whereKey($grant)->first();
    abort_unless($existing, 404);
    DB::transaction(function () use ($request, $grant, $existing) {
      DB::table('crew_access_grants')->where('id', $grant)->update(['revoked_at' => now(), 'updated_at' => now()]);
      DB::table('tenant_audit_logs')->insert([
        'actor_id' => $request->user()->id,
        'organization_type' => 'shipowner',
        'organization_id' => $existing->shipowner_id,
        'action' => 'shipowner.crew_grant_revoked',
        'subject_type' => 'crew',
        'subject_id' => $existing->crew_id,
        'metadata' => json_encode(['grant_id' => $grant]),
        'ip_address' => $request->ip(),
        'created_at' => now(),
        'updated_at' => now(),
      ]);
    });
    return back()->with('success', 'Crew access revoked.');
  }
  public function publishVacancy(Request $request, int $vacancy)
  {
    $data = $request->validate(['decision' => ['required', 'in:Open,Rejected']]);
    $row = \App\Models\Vacancy::where('status', 'Pending Approval')->findOrFail($vacancy);
    if ($data['decision'] === 'Open') {
      if ($row->shipowner_id) abort_unless(Shipowner::whereKey($row->shipowner_id)->where('approval_status', 'approved')->exists(), 422, 'Shipowner approval required before publication.');
      if ($row->agency_id) abort_unless(Agency::whereKey($row->agency_id)->where('status', 'approved')->exists(), 422, 'Agency approval required before publication.');
    }

    $row->update(['status' => $data['decision']]);
    DB::table('tenant_audit_logs')->insert([
      'actor_id' => $request->user()->id,
      'organization_type' => $row->shipowner_id ? 'shipowner' : ($row->agency_id ? 'agency' : null),
      'organization_id' => $row->shipowner_id ?: $row->agency_id,
      'action' => 'vacancy.' . $data['decision'],
      'subject_type' => 'vacancy',
      'subject_id' => $row->id,
      'metadata' => null,
      'ip_address' => $request->ip(),
      'created_at' => now(),
      'updated_at' => now()
    ]);
    return back()->with('success', 'Vacancy review saved.');
  }
}
