<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Crew;
use App\Models\CrewApplication;
use App\Models\CrewApplicationLog;
use App\Models\CrewCorrectionItem;
use App\Models\CrewDocument;
use App\Models\CrewStcw;
use App\Models\Vacancy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrewManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Crew::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('mobile', 'LIKE', "%{$search}%")
                    ->orWhere('crew_id', 'LIKE', "%{$search}%")
                    ->orWhere('rank_id', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('rank')) {
            $query->where('rank_id', $request->rank);
        }

        if ($request->filled('nation')) {
            $query->where('nationality', $request->nation);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $crews = $query->latest()->paginate(20)->withQueryString();

        if ($request->ajax()) {
            return view('admin.crews._crew_list', compact('crews'))->render();
        }

        return view('admin.crews.index', compact('crews'));
    }

    public function view(Crew $crew)
    {
        return view('admin.crews.view', compact('crew'));
    }

    public function correctionRequest(Crew $crew)
    {
        return view('admin.crews.correction_request', compact('crew'));
    }

    public function correctionStore(Request $request, Crew $crew)
    {
        $validated = $request->validate([
            'id' => 'nullable|array',
            'id.*' => 'nullable|integer',
            'missing_type' => ['required', 'array', 'min:1'],
            'missing_type.*' => ['required', 'string', 'max:100'],

            'missing_item' => ['required', 'array', 'min:1'],
            'missing_item.*' => ['required', 'string', 'max:255'],

            'remark' => ['nullable', 'array'],
            'remark.*' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $crew) {

            $submittedIds = [];

            foreach ($validated['missing_type'] as $index => $type) {

                if (!empty($validated['id'][$index])) {

                    // Existing item
                    $crewRequest = $crew->correctionItems()
                        ->findOrFail($validated['id'][$index]);
                } else {

                    // New item
                    $crewRequest = $crew->correctionItems()->make();
                }

                $crewRequest->missing_type = $type;
                $crewRequest->missing_item = $validated['missing_item'][$index];
                $crewRequest->remark = $validated['remark'][$index] ?? null;

                $crewRequest->save();

                $submittedIds[] = $crewRequest->id;
            }

            // Delete records removed from the submitted form
            $removedRecords = $crew->correctionItems()
                ->when(
                    !empty($submittedIds),
                    fn($query) => $query->whereNotIn('id', $submittedIds)
                )
                ->when(
                    empty($submittedIds),
                    fn($query) => $query
                )
                ->get();

            foreach ($removedRecords as $record) {
                $record->delete();
            }
        });

        $crew->update(['status' => 'document_correction']);

        return back()->with('success', 'Data saved successfully!');
    }

    public function crewCorrectionsList(Request $request)
    {
        $query = Crew::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('mobile', 'LIKE', "%{$search}%")
                    ->orWhere('crew_id', 'LIKE', "%{$search}%")
                    ->orWhere('rank_id', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('rank')) {
            $query->where('rank_id', $request->rank);
        }

        if ($request->filled('nation')) {
            $query->where('nationality', $request->nation);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $crews = $query->latest()->where('status', 'correction')->paginate(20)->withQueryString();

        if ($request->ajax()) {
            return view('admin.crews._crew_list', compact('crews'))->render();
        }

        return view('admin.crews.correction_list', compact('crews'));
    }

    public function experience_list(Request $request)
    {
        $query = Crew::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('mobile', 'LIKE', "%{$search}%")
                    ->orWhere('crew_id', 'LIKE', "%{$search}%")
                    ->orWhere('rank_id', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('rank')) {
            $query->where('rank_id', $request->rank);
        }

        if ($request->filled('nation')) {
            $query->where('nationality', $request->nation);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $crews = $query->latest()->where('total_service_days', '>=', 180)->paginate(20)->withQueryString();

        if ($request->ajax()) {
            return view('admin.crews._crew_list', compact('crews'))->render();
        }

        return view('admin.crews.experience_list', compact('crews'));
    }

    public function updateStatus(Request $request, Crew $crew)
    {
        $validated = $request->validate([
            'status' => [
                'required',
            ],
        ]);

        $data = [
            'status' => $validated['status'],
        ];

        if ($crew->status == 'onboarded') {
            $application = CrewApplication::where('crew_id', $crew->id)->where('status', 'onboarded')->orderBy('id', 'desc')->first();
            if ($application) {
                $application->update([
                    'status' => 'completed',
                ]);

                $vacancy = Vacancy::with('applications')
                    ->findOrFail($application->vacancy_id);
                
                

                $totalApplications = $vacancy->applications()->count();

                $completedApplications = CrewApplication::where('vacancy_id', $vacancy->id)
                    ->where('status', 'completed')
                    ->count();

                if ($totalApplications > 0 && $totalApplications == $completedApplications) {
                    $vacancy->update([
                        'status' => 'Completed',
                    ]);
                };
            }
        }

        $crew->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Crew status updated successfully.',
                'status' => $crew->status,
            ]);
        }

        return redirect()->back()->with('success', 'Crew status updated successfully.');
    }

    public function print(Crew $crew)
    {
        $crew->load([
            'nextOfKins',
            'documents',
            'services',
            'stcws',
        ]);

        return view('admin.crews.print', compact('crew'));
    }

    public function onboarded(Request $request)
    {
        $applications = CrewApplication::with([
            'crew.rank',
            'vacancy'
        ])
            ->whereHas('crew', function ($query) {
                $query->where('status', 'onboarded');
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.crews.onboarded_list', compact('applications'));
    }

    public function documentCorrections(Request $request)
    {
        $documents = CrewCorrectionItem::with('crew')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.crews.document_corrections', compact('documents'));
    }

    public function documentCorrectionsAlert(Request $request)
    {
        $today = Carbon::today();
        $next180Days = Carbon::today()->addDays(180);

        // Crew Documents
        $documents = CrewDocument::with('crew')
            ->where('no_expiry', 0)
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [$today, $next180Days])
            ->get()
            ->map(function ($item) {
                $item->record_type = 'Document';
                return $item;
            });

        // STCW Certificates
        $stcws = CrewStcw::with('crew')
            ->where('no_expiry', 0)
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [$today, $next180Days])
            ->get()
            ->map(function ($item) {
                $item->record_type = 'STCW';
                return $item;
            });

        // Combine both collections
        $expiringItems = $documents->concat($stcws)
            ->sortBy('expiry_date')
            ->values();

        return view('admin.crews.expiring_documents', compact('expiringItems'));
    }
}
