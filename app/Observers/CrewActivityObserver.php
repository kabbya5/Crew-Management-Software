<?php

namespace App\Observers;

use App\Models\Crew;
use App\Models\CrewDocument;
use App\Models\CrewService;
use App\Models\CrewStcw;
use App\Models\CrewNextOfKin;
use App\Models\CrewActivityLog;
use Illuminate\Database\Eloquent\Model;
use WeakMap;

class CrewActivityObserver
{
    protected WeakMap $oldValues;

    public function __construct()
    {
        $this->oldValues = new WeakMap();
    }

    protected function module(Model $model): string
    {
        return match (true) {
            $model instanceof Crew => 'profile',
            $model instanceof CrewDocument => 'document',
            $model instanceof CrewService => 'service',
            $model instanceof CrewStcw => 'stcw',
            $model instanceof CrewNextOfKin => 'next_of_kin',
            default => 'unknown',
        };
    }

    protected function label(Model $model): string
    {
        return match ($this->module($model)) {
            'profile' => 'Crew Profile',
            'document' => 'Document',
            'service' => 'Sea Service',
            'stcw' => 'STCW Certificate',
            'next_of_kin' => 'Next of Kin',
            default => 'Record',
        };
    }

    protected function clean(array $values): array
    {
        unset(
            $values['id'],
            $values['created_at'],
            $values['updated_at']
        );

        return $values;
    }

    protected function crewId(Model $model): int
    {
        return $model instanceof Crew
            ? (int) $model->getKey()
            : (int) $model->crew_id;
    }

    protected function saveActivity(
        Model $model,
        string $action,
        array $oldValues = [],
        array $newValues = []
    ): void {
        $module = $this->module($model);

        $name = match ($module) {
            'document' => $model->custom_name ?: $model->document_type,
            'service' => $model->vessel_name,
            'stcw' => $model->course_name,
            'next_of_kin' => $model->full_name,
            'profile' => $model->full_name,
            default => null,
        };

        $description = $this->label($model);

        if ($name) {
            $description .= ': ' . $name;
        }

        $description .= ' ' . ucfirst($action);

        CrewActivityLog::create([
            'crew_id' => $this->crewId($model),
            'user_id' => auth()->id(),
            'module' => $module,
            'record_id' => $model->getKey(),
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
        ]);
    }

    public function created(Model $model): void
    {
        $this->saveActivity(
            $model,
            'created',
            [],
            $this->clean($model->getAttributes())
        );
    }

    public function updating(Model $model): void
    {
        $this->oldValues[$model] = $this->clean(
            $model->getOriginal()
        );
    }

    public function updated(Model $model): void
    {
        $old = $this->oldValues[$model] ?? [];
        unset($this->oldValues[$model]);

        $changes = $this->clean($model->getChanges());

        if ($model instanceof Crew) {
            unset(
                $changes['is_notify'],
                $changes['total_service_days']
            );
        }

        if (empty($changes)) {
            return;
        }

        $new = array_intersect_key(
            $this->clean($model->getAttributes()),
            $changes
        );

        $old = array_intersect_key($old, $changes);

        $this->saveActivity(
            $model,
            'updated',
            $old,
            $new
        );
    }

    public function deleting(Model $model): void
    {
        $this->oldValues[$model] = $this->clean(
            $model->getAttributes()
        );
    }

    public function deleted(Model $model): void
    {
        $old = $this->oldValues[$model] ?? [];
        unset($this->oldValues[$model]);

        $this->saveActivity(
            $model,
            'deleted',
            $old,
            []
        );
    }
}
