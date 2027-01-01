<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CrewApplication;
use App\Models\CrewApplicationLog;
use App\Traits\ApplicationSalaryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ApplicationJoiningController extends Controller
{
    use ApplicationSalaryTrait;

    public function index(Request $request)
    {
        $query = CrewApplication::with([
            'crew',
            'vacancy',
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('crew', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('crew_id', 'like', "%{$search}%");
            });
        }

        // Rank filter
        if ($request->filled('rank')) {
            $query->whereHas('crew', function ($q) use ($request) {
                $q->where('rank_id', $request->rank);
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Custom status ordering
        $query->orderByRaw("
            CASE status
                WHEN 'shortlist' THEN 1
                WHEN 'interview' THEN 2
                WHEN 'principal_approval' THEN 3
                WHEN 'medical_documents' THEN 4
                WHEN 'ready' THEN 5
                WHEN 'sign_on' THEN 6
                ELSE 7
            END
        ");

        $applications = $query->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax()) {
            return view(
                'admin.applications._applications_table',
                compact('applications')
            )->render();
        }

        return view('admin.applications.index', compact('applications'));
    }

    public function update(Request $request, CrewApplication $application)
    {
        $validated = $request->validate([
            'interview' => [
                'required',
                Rule::in(['Pending', 'Scheduled', 'Passed', 'Failed']),
            ],

            'interviewDate' => ['nullable', 'date'],

            'approval' => [
                'required',
                Rule::in(['Pending', 'Approved', 'Rejected']),
            ],

            'visa' => [
                'required',
                Rule::in(['Pending', 'Approved', 'Not required']),
            ],

            'travel' => [
                'required',
                Rule::in(['Pending', 'Confirmed', 'Not required']),
            ],

            'contractSigned' => ['nullable', 'boolean'],

            'salary' => ['nullable', 'numeric', 'min:0'],

            'expected' => ['nullable', 'date'],

            'action' => ['nullable', 'string', 'max:255'],

            'due' => ['nullable', 'date'],

            'owner' => ['nullable', 'string', 'max:255'],

            'notes' => ['nullable', 'string'],

            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowance' => ['nullable', 'numeric', 'min:0'],
            'leave_pay' => ['nullable', 'numeric', 'min:0'],
            'overtime' => ['nullable', 'numeric', 'min:0'],

            'stage' => [
                'required',
                Rule::in([
                    'cv_screening',
                    'shortlist',
                    'interview',
                    'principal_approval',
                    'medical_documents',
                    'ready',
                    'rejected',
                    'withdrawn',
                    'onboarded',
                    'sign_on',
                ]),
            ],
        ]);

        $stageMap = [
            'cv_screening' => 'cv_screening',
            'shortlist' => 'shortlist',
            'interview' => 'interview',
            'principal_approval' => 'principal_approval',
            'medical_documents' => 'medical_documents',
            'ready' => 'ready',
            'rejected' => 'rejected',
            'withdrawn' => 'withdrawn',
            'onboarded' => 'onboarded',
            'sign_on' => 'sign_on',
        ];

        $newStatus = $stageMap[$validated['stage']];
        $oldStatus = $application->status;

        

        // Sign-on cannot be changed through this form.
        if ($oldStatus === 'onboarded') {
            return back()->with('error', 'Cannot change status of an onboarded application.');
        }

        if($validated['stage'] === 'onboarded' && !$application->vacancy->joined) {
            $application->crew->update([
                'status' => $newStatus,
            ]);

            $application->vacancy->update(['joined' => $application->vacancy->joined + 1]);
            
            $this->generateSalary($application);
        }

        DB::transaction(function () use (
            $application,
            $validated,
            $newStatus,
            $oldStatus
        ) {
            $application->update([
                'interview_result' => $validated['interview'],
                'interview_date' => $validated['interviewDate'] ?? null,

                'principal_approval' => $validated['approval'],

                'visa_status' => $validated['visa'],
                'travel_status' => $validated['travel'],

                'contract_signed' => $validated['contractSigned'] ?? false,

                'salary' => $validated['salary'] ?? null,
                'expected_joining' => $validated['expected'] ?? null,

                'next_action' => $validated['action'] ?? null,
                'follow_up_date' => $validated['due'] ?? null,
                'responsible_staff' => $validated['owner'] ?? null,

                'notes' => $validated['notes'] ?? null,

                'status' => $newStatus,
            ]);

            // Audit stage changes
            if ($oldStatus !== $newStatus) {
                CrewApplicationLog::create([
                    'application_id' => $application->id,
                    'user_id' => auth()->id(),
                    'previous_stage' => $oldStatus,
                    'new_stage' => $newStatus,
                    'note' => $validated['notes'] ?? 'Application stage updated.',
                ]);
            }
        });

        return back()->with('success', 'Application updated successfully.');
    }

    public function onboard()
    {
        // Reuse the existing central onboard roster; do not create a second source of truth.
        return redirect()->route('admin.crews.onboarded');
    }

    public function view(CrewApplication $application)
    {
        $application->load(['crew.rank', 'vacancy']);

        return view('admin.applications.view', compact('application'));
    }   
}
