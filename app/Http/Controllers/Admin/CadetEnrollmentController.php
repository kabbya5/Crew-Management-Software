<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CadetAttendance;
use App\Models\CadetProgram;
use App\Models\CadetProgramEnrollment;
use App\Models\Crew;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CadetEnrollmentController extends Controller
{
    /**
     * Enrollment page
     */
    public function index(CadetProgram $program)
    {
        $enrollments = $program->enrollments()
            ->with('crew')
            ->latest()
            ->paginate(15);

        return view('admin.cadet.enrollments.index', compact(
            'program',
            'enrollments'
        ));
    }

    /**
     * Get eligible candidates
     */
    public function candidates(Request $request, CadetProgram $program)
    {
        $crews = Crew::whereNotNull('rank_id')
            ->whereDoesntHave('cadetEnrollments', function ($query) use ($program) {
                $query->where('cadet_program_id', $program->id);
            })
            ->when($request->q, function ($query) use ($request) {
                $query->where(function ($subquery) use ($request) {
                    $subquery->where('full_name', 'LIKE', "%{$request->q}%")
                        ->orWhere('mobile', 'LIKE', "%{$request->q}%")
                        ->orWhere('crew_id', 'LIKE', "%{$request->q}%");
                });
            })
            ->get();

        return response()->json([
            'results' => $crews->map(function ($crew) {
                return [
                    'id' => $crew->id,
                    'full_name' => $crew->full_name,
                    'crew_id' => $crew->crew_id,
                    'mobile' => $crew->mobile,
                    'rank' => $crew->rank->name ?? '',
                ];
            })
        ]);
    }

    /**
     * Store enrollment
     */
    public function store(Request $request, CadetProgram $cadet)
    {
        $validated = $request->validate([
            'crew_id' => ['required', 'array', 'min:1'],
            'crew_id.*' => ['required', 'integer', 'distinct', 'exists:crews,id'],
        ]);

        $crewIds = $validated['crew_id'];
        $cadet_type = $request->input('cadet_type');

        foreach ($crewIds as $crewId) {
            $crew = Crew::findOrFail($crewId);

            // Check if the crew is already enrolled in this program
            if ($crew->cadetEnrollments()->where('cadet_program_id', $cadet->id)->exists()) {
                continue;
            }

            // Create the enrollment
            CadetProgramEnrollment::create([
                'cadet_program_id' => $cadet->id,
                'crew_id' => $crewId,
                'status' => 'enrolled',
                'cadet_type' => $cadet_type,
                'enrolled_at' => now(),
            ]);
        }
        
        return back()->with('success', 'Crew members enrolled successfully.');
    }

    public function update(Request $request, CadetProgramEnrollment $enrollment)
    {
        $validated = $request->validate([
            'arrival' => ['nullable', 'date'],

            'visa' => ['required', 'in:Pending,Processing,Completed'],

            'admission' => ['required', 'in:Pending,Requested,Received'],

            'accommodation' => [
                'required',
                'in:Pending,Reserved,Checked in'
            ],

            'food' => ['required', 'in:Pending,Confirmed'],

            'training' => [
                'required',
                'in:Not started,In progress,Completed'
            ],

            'interview' => [
                'required',
                'in:Pending,Scheduled,Passed,Not selected'
            ],

            'joining' => ['nullable', 'string', 'max:1000'],

            'paid' => ['required', 'numeric', 'min:0'],

            'policyAccepted' => ['nullable', 'boolean'],

            'exception' => [
                'required',
                'in:None,Refund requested,Under review,Refund approved,Refund paid,Extension requested,Extension agreed,Withdrawn'
            ],

            'extension' => ['nullable', 'date'],

            'refund' => ['nullable', 'numeric', 'min:0'],

            'exceptionNote' => ['nullable', 'string', 'max:5000'],
            'medical_status' => ['required', 'in:Pending,Processing,Completed'],
        ]);

        $enrollment->update([
            'arrival_date' => $validated['arrival'] ?? null,

            'visa_status' => $validated['visa'],
            'admission_status' => $validated['admission'],
            'accommodation_status' => $validated['accommodation'],
            'food_status' => $validated['food'],
            'training_status' => $validated['training'],
            'interview_status' => $validated['interview'],

            'joining_note' => $validated['joining'] ?? null,

            'paid_amount' => $validated['paid'],

            'policy_accepted' => $request->boolean('policyAccepted'),

            'exception_status' => $validated['exception'],
            'extension_date' => $validated['extension'] ?? null,
            'refund_amount' => $validated['refund'] ?? null,
            'exception_note' => $validated['exceptionNote'] ?? null,
            'medical_status' => $validated['medical_status'] ?? null,
        ]);

        return back()->with('success', 'Cadet enrollment updated successfully.');
    }

    /**
     * Cancel enrollment
     */
    public function cancel(CadetProgramEnrollment $enrollment)
    {
        $enrollment->update([
            'status' => 'cancelled',
        ]);

        return back()->with(
            'success',
            'Enrollment cancelled successfully.'
        );
    }

    public function enroll(CadetProgramEnrollment $enrollment)
    {
        $enrollment->update([
            'status' => 'enrolled',
        ]);

        return back()->with(
            'success',
            'Enrollment cancelled successfully.'
        );
    }

    public function attendance(CadetProgramEnrollment $enrollment)
    {
        $attendances = $enrollment->attendances()
            ->orderBy('training_date', 'desc')
            ->get();

        return view('admin.cadet_program.attendance.index', compact(
            'enrollment',
            'attendances'
        ));
    }

    public function storeAttendance(Request $request, CadetProgramEnrollment $enrollment)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'subject' => ['required', 'string', 'max:255'],
            'hours' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'status' => [
                'required',
                Rule::in(['Present', 'Absent', 'Excused']),
            ],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $enrollment->attendances()->create([
            'training_date' => $validated['date'],
            'subject' => $validated['subject'],
            'hours' => $validated['hours'],
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Attendance record added successfully.');
    }

    public function updateAttendance(Request $request, CadetProgramEnrollment $enrollment, CadetAttendance $attendance)
    {
        // Ensure attendance belongs to this enrollment
        abort_unless(
            $attendance->enrollment_id === $enrollment->id,
            404
        );

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'subject' => ['required', 'string', 'max:255'],
            'hours' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'status' => [
                'required',
                Rule::in(['Present', 'Absent', 'Excused']),
            ],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $attendance->update([
            'training_date' => $validated['date'],
            'subject' => $validated['subject'],
            'hours' => $validated['hours'],
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Attendance record updated successfully.');
    }

    public function destroy(CadetProgramEnrollment $enrollment, CadetAttendance $attendance)
    {
        abort_unless(
            $attendance->enrollment_id === $enrollment->id,
            404
        );

        $attendance->delete();

        return back()->with('success', 'Attendance record deleted successfully.');
    }
}