<?php

namespace App\Services\Tenancy;

use App\Models\Agency;
use App\Models\Shipowner;
use App\Models\User;
use App\Models\Crew;
use App\Models\Vessel;
use App\Models\Vacancy;
use App\Models\CrewApplication;
use App\Models\Salary;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Fail-closed server-side ownership context. Never accept tenant IDs from a request.
 * An authorized membership is resolved from authenticated user + database.
 */
final class TenantContext
{
    public function __construct(
        public readonly string $type,
        public readonly int $id,
        public readonly Agency|Shipowner $organization,
        public readonly User $user,
        public readonly bool $owner,
        public readonly ?int $roleId = null,
    ) {}

    public static function resolve(User $user, string $type): self
    {
        abort_unless(in_array($type, ['agency','shipowner'], true), 403);
        $model = $type === 'agency' ? Agency::class : Shipowner::class;
        // Owning user takes precedence over employee memberships.
        $org = $model::query()->where('user_id', $user->id)->first();
        if ($org) return new self($type, $org->id, $org, $user, true);

        $m = DB::table('tenant_memberships')
            ->where('user_id', $user->id)->where('organization_type', $type)
            ->where('status','active')->first();
        abort_unless($m, 403, 'No active organization membership.');
        $roleValid = $m->tenant_role_id && DB::table('tenant_roles')->where('id',$m->tenant_role_id)
            ->where('organization_type',$type)->where('organization_id',$m->organization_id)->exists();
        abort_unless($roleValid, 403, 'Organization role assignment invalid.');
        $org = $model::find($m->organization_id);
        abort_unless($org, 403);
        return new self($type, $org->id, $org, $user, false, $m->tenant_role_id);
    }

    public function isApproved(): bool
    {
        return strtolower((string) ($this->type === 'agency' ? $this->organization->status : $this->organization->approval_status)) === 'approved';
    }

    public function requireApproved(): void
    {
        abort_unless($this->isApproved(), 403, 'Company registration requires Super Admin approval.');
    }

    public function permits(string $permission): bool
    {
        if ($this->owner) return true;
        if (!$this->roleId) return false;
        return DB::table('tenant_role_permissions')
            ->where('tenant_role_id', $this->roleId)
            ->where('permission', $permission)->exists();
    }

    public function authorize(string $permission): void
    {
        $this->requireApproved();
        abort_unless($this->permits($permission), 403, 'Your organization role does not permit this action.');
    }

    public function crew(): Builder
    {
        // Shipowners have no browse access. Specific valid grants are checked separately.
        abort_unless($this->type === 'agency',403);
        return Crew::query()->where('agency_id', $this->id);
    }
    public function vessels(): Builder
    {
        return Vessel::query()->whereRaw($this->type === 'shipowner' ? 'shipowner_id = ?' : '1 = 0', $this->type === 'shipowner' ? [$this->id] : []);
    }
    public function vacancies(): Builder
    {
        return Vacancy::query()->where($this->type === 'agency' ? 'agency_id' : 'shipowner_id', $this->id);
    }
    public function applications(): Builder
    {
        $query = CrewApplication::query();
        return $this->type === 'agency'
            ? $query->whereHas('crew', fn(Builder $q) => $q->where('agency_id', $this->id))
            : $query->whereHas('vacancy', fn(Builder $q) => $q->where('shipowner_id', $this->id));
    }
    public function payroll(): Builder
    {
        $query = Salary::query();
        // Contract, application or recorded vessel must establish ownership; no legacy unowned rows exposed.
        return $this->type === 'agency'
            ? $query->whereHas('crew', fn(Builder $q) => $q->where('agency_id',$this->id))
            : $query->where(function (Builder $q) {
                $q->whereHas('vacancy',fn(Builder $v)=>$v->where('shipowner_id',$this->id))
                  ->orWhereHas('vessel',fn(Builder $v)=>$v->where('shipowner_id',$this->id));
            });
    }

    public function canViewCrew(Crew $crew, bool $download = false): bool
    {
        if ($this->type === 'agency') return (int) $crew->agency_id === $this->id;
        return DB::table('crew_access_grants')
            ->where('shipowner_id', $this->id)->where('crew_id', $crew->id)
            ->whereNull('revoked_at')->where('expires_at','>',now())
            ->where($download ? 'can_download' : 'can_view',true)->exists();
    }

    public function grantedCrewIds(bool $download = false): array
    {
        abort_unless($this->type === 'shipowner',403);
        return DB::table('crew_access_grants')
            ->where('shipowner_id',$this->id)->whereNull('revoked_at')
            ->where('expires_at','>',now())
            ->where($download ? 'can_download' : 'can_view',true)
            ->pluck('crew_id')->map(fn($id)=>(int)$id)->all();
    }

    public function audit(string $action, string $subjectType, int|string $subjectId, array $metadata = []): void
    {
        DB::table('tenant_audit_logs')->insert([
            'actor_id'=>$this->user->id, 'organization_type'=>$this->type,
            'organization_id'=>$this->id, 'action'=>$action,
            'subject_type'=>$subjectType,'subject_id'=>$subjectId,
            'metadata'=>json_encode($metadata),
            'ip_address'=>request()->ip(), 'created_at'=>now(),'updated_at'=>now(),
        ]);
    }
}
