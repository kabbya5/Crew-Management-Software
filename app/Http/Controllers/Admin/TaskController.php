<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Crew;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /**
     * Task list and AJAX filtering.
     */
    public function index(Request $request)
    {
        $crews = Crew::select('id', 'full_name', 'mobile', 'crew_id')
            ->orderBy('full_name')
            ->get();

        $query = Task::with('crew:id,full_name,mobile,crew_id')
            ->latest();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('owner', 'like', "%{$search}%")
                    ->orWhereHas('crew', function ($crewQuery) use ($search) {
                        $crewQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%")
                            ->orWhere('crew_id', 'like', "%{$search}%");
                    });
            });
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('office')) {
            $query->where('office', $request->office);
        }

        // AJAX response
        if ($request->ajax()) {
            return response()->json(
                $query->paginate(10)
            );
        }

        // Initial page load
        $tasks = $query->paginate(10);

        return view('admin.tasks.index', compact('tasks', 'crews'));
    }

    /**
     * Store a new task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'crew_id' => ['nullable', 'exists:crews,id'],
            'title' => ['required', 'string', 'max:255'],
            'owner' => ['required', 'string', 'max:255'],
            'office' => ['nullable', 'string', 'max:100'],
            'due_date' => ['nullable', 'date'],
            'priority' => [
                'required',
                Rule::in(['normal', 'high', 'urgent']),
            ],
            'status' => [
                'required',
                Rule::in(['open', 'in_progress', 'done']),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $task = Task::create($validated);

        return back()->with('success', 'Task created successfully.');

    }

    /**
     * Update an existing task.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'crew_id' => ['nullable', 'exists:crews,id'],
            'title' => ['required', 'string', 'max:255'],
            'owner' => ['required', 'string', 'max:255'],
            'office' => ['nullable', 'string', 'max:100'],
            'due_date' => ['nullable', 'date'],
            'priority' => [
                'required',
                Rule::in(['normal', 'high', 'urgent']),
            ],
            'status' => [
                'required',
                Rule::in(['open', 'in_progress', 'done']),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $task->update($validated);

        return back()->with('success', 'Task updated successfully.');
    }

    /**
     * Delete a task.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }

}
