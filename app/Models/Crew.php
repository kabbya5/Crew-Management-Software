<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Crew extends Model
{
    protected $table = 'crews';

    protected $fillable = [
        'user_id',
        'agency_id',
        'crew_id',
        'photo',
        'place_of_birth',
        'full_name',
        'rank_id',
        'nationality',
        'date_of_birth',
        'gender',
        'mobile',
        'email',
        'current_location',
        'available_from',
        'height',
        'weight',
        'blood_group',
        'shoe_size',
        'shoe_size_standard',
        'boiler_suit_size',
        'english_proficiency',
        'chinese_proficiency',
        'remarks',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'available_from' => 'date',
        ];
    }


    public function getProfileCompletionDetailsAttribute(): array
    {
        $sections = [
            'personal' => [
                'label' => 'Personal Information',
                'weight' => 30,
                'completed' => filled($this->full_name)
                    && filled($this->rank_id)
                    && filled($this->nationality)
                    && filled($this->date_of_birth)
                    && filled($this->gender)
                    && filled($this->mobile)
                    && filled($this->email)
                    && filled($this->place_of_birth)
                    && filled($this->current_location)
                    && filled($this->available_from),
                'route' => route('crews.create', $this->id),
            ],

            'documents' => [
                'label' => 'Documents',
                'weight' => 25,
                'completed' => $this->documents()->exists(),
                'route' => route('crews.create.document', $this->id),
            ],

            'services' => [
                'label' => 'Sea Service Records',
                'weight' => 20,
                'completed' => $this->services()->exists(),
                'route' => route('crews.create.service.recored', $this->id),
            ],

            'next_of_kin' => [
                'label' => 'Next of Kin',
                'weight' => 10,
                'completed' => $this->nextOfKins()->exists(),
                'route' => route('crews.create.stcw', $this->id),
            ],

            'stcw' => [
                'label' => 'STCW Courses',
                'weight' => 15,
                'completed' => $this->stcws()->exists(),
                'route' => route('crews.create.stcw', $this->id),
            ],
        ];

        $completedSections = [];
        $missingSections = [];
        $percentage = 0;

        foreach ($sections as $key => $section) {

            $item = [
                'key' => $key,
                'label' => $section['label'],
                'weight' => $section['weight'],
                'route' => $section['route'],
            ];

            if ($section['completed']) {
                $percentage += $section['weight'];
                $completedSections[] = $item;
            } else {
                $missingSections[] = $item;
            }
        }

        return [
            'percentage' => $percentage,

            'completed_sections' => $completedSections,

            'missing_sections' => $missingSections,

            'first_missing_section' => $missingSections[0] ?? null,

            'is_complete' => $percentage === 100,
        ];
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
    public function contracts()
    {
        return $this->hasMany(CrewContract::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CrewDocument::class);
    }

    public function services()
    {
        return $this->hasMany(CrewService::class, 'crew_id');
    }

    public function nextOfKins()
    {
        return $this->hasMany(CrewNextOfKin::class, 'crew_id');
    }
    public function stcws()
    {
        return $this->hasMany(CrewStcw::class, 'crew_id');
    }

    public function correctionItems()
    {
        return $this->hasMany(CrewCorrectionItem::class, 'crew_id');
    }

    public function cadetEnrollments()
    {
        return $this->hasMany(CadetProgramEnrollment::class);
    }

    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }

    public function applications()
    {
        return $this->hasMany(CrewApplication::class);
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class, 'crew_id');
    }

    public function activityLogs()
    {
        return $this->hasMany(CrewActivityLog::class)
            ->latest();
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
