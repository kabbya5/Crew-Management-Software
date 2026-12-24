<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoordinationLog;
use App\Models\Crew;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CoordinationLogController extends Controller
{
    private function offices(): array
    {
        return ['Bangladesh', 'China', 'Dubai'];
    }

    public function index(Request $request)
    {

        $query = CoordinationLog::with([
            'crew:id,full_name,crew_id,mobile',
            'user:id,name'
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('note', 'like', "%{$search}%")
                    ->orWhere('from_office', 'like', "%{$search}%")
                    ->orWhere('to_office', 'like', "%{$search}%")
                    ->orWhereHas('crew', function ($crew) use ($search) {
                        $crew->where('full_name', 'like', "%{$search}%")
                            ->orWhere('crew_id', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                    });
            });
        }

        // Date From
        if ($request->filled('date_from')) {
            $query->whereDate('coordinated_at', '>=', $request->date_from);
        }

        // Date To
        if ($request->filled('date_to')) {
            $query->whereDate('coordinated_at', '<=', $request->date_to);
        }

        // From Office
        if ($request->filled('from_office')) {
            $query->where('from_office', $request->from_office);
        }

        // To Office
        if ($request->filled('to_office')) {
            $query->where('to_office', $request->to_office);
        }

        // Channel
        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
        }

        $logs = $query->latest('coordinated_at')
            ->paginate(10)
            ->withQueryString();

        $crews = Crew::select('id', 'full_name', 'crew_id', 'mobile')
            ->orderBy('full_name')
            ->get();

        return view('admin.coordination-logs.index', compact(
            'logs',
            'crews'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'crew_id' => ['nullable', 'exists:crews,id'],
            'from_office' => ['required', Rule::in($this->offices())],
            'to_office' => [
                'required',
                'different:from_office',
                Rule::in($this->offices()),
            ],
            'channel' => [
                'required',
                Rule::in(['internal', 'wechat', 'whatsapp', 'email']),
            ],
            'coordinated_at' => ['required', 'date'],
            'note' => ['required', 'string', 'max:5000'],
        ]);

        $validated['user_id'] = Auth::id();

        CoordinationLog::create($validated);

        return back()->with('success', 'Coordination note created successfully.');
    }

    public function update(Request $request, CoordinationLog $coordinationLog)
    {
        $validated = $request->validate([
            'crew_id' => ['nullable', 'exists:crews,id'],
            'from_office' => ['required', Rule::in($this->offices())],
            'to_office' => [
                'required',
                'different:from_office',
                Rule::in($this->offices()),
            ],
            'channel' => [
                'required',
                Rule::in(['internal', 'wechat', 'whatsapp', 'email']),
            ],
            'coordinated_at' => ['required', 'date'],
            'note' => ['required', 'string', 'max:5000'],
        ]);

        $coordinationLog->update($validated);

        return back()->with('success', 'Coordination note updated successfully.');
    }

    public function destroy(CoordinationLog $coordinationLog)
    {
        $coordinationLog->delete();

        return back()->with('success', 'Coordination note deleted successfully.');
    }
}
