<?php

namespace App\Http\Controllers;

use App\Models\CadetProgram;
use App\Models\Crew;
use App\Models\CrewActivityLog;
use App\Models\CrewApplication;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (auth()->user()->role === 'admin' || auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('platform-admin')) {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->user()->role == 'shipowner') {
            return redirect()->route('shipowner.dashboard');
        }

        if (auth()->user()->role == 'agent') {
            return redirect()->route('agency.dashboard');
        }

        $member = \App\Models\TenantMembership::where('user_id', auth()->id())
            ->where('status','active')->orderBy('id')->first();
        if ($member && in_array($member->organization_type,['agency','shipowner'],true)) {
            return redirect()->route($member->organization_type.'.dashboard');
        }

        $crew = Crew::where('user_id', auth()->id())->first();
        $vacancies = Vacancy::where('rank_id', $crew->rank_id)->paginate(10);
        return view('home', compact('crew','vacancies'));
    }

    public function account()
    {
        $crew = Crew::where('user_id', auth()->id())->first();
        return view('account', compact('crew'));
    }

    public function phoneUpdate(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'current_password' => ['required', 'string'],
        ]);

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        // Update phone number
        $user->phone = $request->phone;
        $user->save();

        return back()->with('success', 'Login number updated successfully.');
    }

    public function documentView(Crew $crew)
    {
        if (auth()->id() != $crew->user_id) {
            abort(403);
        }

        return view('crews.document_view', compact('crew'));
    }

    public function stcwView(Crew $crew)
    {
        if (auth()->id() != $crew->user_id) {
            abort(403);
        }

        return view('crews.stcw_view', compact('crew'));
    }

    public function seaServiceView(Crew $crew)
    {
        if (auth()->id() != $crew->user_id) {
            abort(403);
        }

        return view('crews.sea_service_view', compact('crew'));
    }

    public function contactView(Crew $crew)
    {
        if (auth()->id() != $crew->user_id) {
            abort(403);
        }

        return view('crews.contact_view', compact('crew'));
    }

    public function updateHistory(Crew $crew)
    {
        if (auth()->id() != $crew->user_id) {
            abort(403);
        }

        $histories = CrewActivityLog::where('crew_id', $crew->id)
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('crews.update_history', compact('crew', 'histories'));
    }

    public function passwordUpdate(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }

    public function vacancy(Request $request)
    {
        $rank_id = $request->rank_id;
        $search = trim($request->search ?? '');

        // Automatically use logged-in crew rank
        if (auth()->check() && auth()->user()->crew) {
            $rank_id = auth()->user()->crew->rank_id;
        }

        $vacancies = Vacancy::with(['vessel', 'rank'])
            ->where('status', 'Open')

            // Rank filter
            ->when($rank_id, function ($query) use ($rank_id) {
                $query->where('rank_id', $rank_id);
            })

            // Search filter
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    $q->where('client', 'like', "%{$search}%")
                        ->orWhere('vacancy_code', 'like', "%{$search}%")

                        ->orWhereHas('vessel', function ($vessel) use ($search) {
                            $vessel->where('name', 'like', "%{$search}%")
                                ->orWhere('imo_number', 'like', "%{$search}%")
                                ->orWhere('vessel_type', 'like', "%{$search}%");
                        });
                });
            })

            // Pinned first, then latest
            ->orderByDesc('is_pinned')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('vacancy.index', compact('vacancies', 'search', 'rank_id'));
    }

    public function cadet()
    {
        $cadets = CadetProgram::orderBy('id', 'desc')->paginate(15);
        return view('cadet.index', compact('cadets'));
    }

    public function vacancyDetails(Vacancy $vacancy)
    {
        return view('vacancy.details', compact('vacancy'));
    }

    public function vacancyApply(Vacancy $vacancy)
    {
        $user = auth()->user();

        // 1. Check crew profile
        $crew = $user->crew;

        if (!$crew) {
            return redirect()
                ->route('crews.create')
                ->with('error', 'Please complete your crew profile first.');
        }

        if($crew->status == 'onboard'){
            return redirect()
                ->route('crews.create')
                ->with('error', 'Your are already onboarded.');
        }

        // 2. Check required documents
        if (!$crew->documents()->exists()) {
            return redirect()
                ->route('crews.create.document', $crew->id)
                ->with('error', 'Please upload your documents first.');
        }

        // 3. Check existing application
        $application = $vacancy->applications()
            ->where('crew_id', $crew->id)
            ->first();

        if ($application) {
            return back()->with('error', 'You have already applied for this vacancy.');
        }

        // 4. Create application
        $vacancy->applications()->create([
            'crew_id' => $crew->id,
        ]);

        return back()->with('success', 'Your application has been submitted successfully.');
    }

    public function cadetDetails(CadetProgram $cadet)
    {
        return view('cadet.details', compact('cadet'));
    }

    public function cadetApply(CadetProgram $cadet)
    {
        $user = auth()->user();

        // 1. Check crew profile
        $crew = $user->crew;

        if (!$crew) {
            return redirect()
                ->route('crews.create')
                ->with('error', 'Please complete your crew profile first.');
        }

        // 2. Check required documents
        if (!$crew->documents()->exists()) {
            return redirect()
                ->route('crews.create.document', $crew->id)
                ->with('error', 'Please upload your documents first.');
        }

        // 3. Check existing application
        $enroll = $cadet->enrollments()
            ->where('crew_id', $crew->id)
            ->first();

        if ($enroll) {
            return back()->with('error', 'You have already applied for this program.');
        }

        // 4. Create application
        $cadet->enrollments()->create([
            'crew_id' => $crew->id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your application has been submitted successfully.');
    }

    public function applications(Crew $crew){
        $applications = CrewApplication::where('crew_id', $crew->id)->orderBy('id', 'desc')->paginate(15);
        return view('crews.applications', compact('crew', 'applications'));
    }
}
