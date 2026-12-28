<?php

namespace App\Http\Controllers;

use App\Models\Bug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BugController extends Controller
{
    /**
     * Get validation rules for bug requests.
     *
     * @return array<string, string>
     */
    private function rules(bool $isAdmin = true): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'project_name' => 'required|string|max:150',
            'reported_by' => 'required|string|max:100',
            'assigned_to' => $isAdmin ? 'nullable|string|max:100' : 'nullable',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:Low,Medium,High,Critical',
            'status' => $isAdmin ? 'required|in:Open,In Progress,Resolved,Closed' : 'nullable',
            'screenshot' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'reported_date' => 'required|date',
            'expected_resolution_date' => 'nullable|date|after_or_equal:reported_date',
        ];
    }

    /**
     * Display a listing of the bugs with search, filters, and pagination.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $bugs = Bug::visibleTo($user)
            ->when($request->search, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('title', 'like', "%{$term}%")
                        ->orWhere('id', $term);
                });
            })
            ->when($request->priority, function ($q, $v) {
                $q->where('priority', $v);
            })
            ->when($request->status, function ($q, $v) {
                $q->where('status', $v);
            })
            ->when($request->project, function ($q, $v) {
                $q->where('project_name', $v);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $projects = Bug::visibleTo($user)
            ->select('project_name')
            ->distinct()
            ->orderBy('project_name')
            ->pluck('project_name');

        return view('bugs.index', compact('bugs', 'projects'));
    }

    /**
     * Show the form for creating a new bug.
     */
    public function create(): View
    {
        return view('bugs.create');
    }

    /**
     * Store a newly created bug in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isAdmin = $user?->isAdmin() ?? false;
        $data = $request->validate($this->rules($isAdmin));

        $data['user_id'] = $user?->id;

        if (! $isAdmin) {
            $data['status'] = 'Open';
            $data['assigned_to'] = null;
        }

        if ($request->hasFile('screenshot')) {
            $data['screenshot'] = $request->file('screenshot')->store('screenshots', 'public');
        }

        Bug::create($data);

        return redirect()->route('bugs.index')->with('success', 'Bug reported successfully.');
    }

    /**
     * Display the specified bug.
     */
    public function show(Request $request, Bug $bug): View
    {
        if (! $bug->isVisibleTo($request->user())) {
            abort(403, 'Unauthorized. You can only view bugs you reported.');
        }

        return view('bugs.show', compact('bug'));
    }

    /**
     * Show the form for editing the specified bug.
     */
    public function edit(Bug $bug): View
    {
        return view('bugs.edit', compact('bug'));
    }

    /**
     * Update the specified bug in storage.
     */
    public function update(Request $request, Bug $bug): RedirectResponse
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('screenshot')) {
            if ($bug->screenshot) {
                Storage::disk('public')->delete($bug->screenshot);
            }
            $data['screenshot'] = $request->file('screenshot')->store('screenshots', 'public');
        }

        $bug->update($data);

        return redirect()->route('bugs.show', $bug)->with('success', 'Bug updated successfully.');
    }

    /**
     * Quick status update for a bug from show view.
     */
    public function updateStatus(Request $request, Bug $bug): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:Open,In Progress,Resolved,Closed',
        ]);

        $bug->update($validated);

        return redirect()->route('bugs.show', $bug)->with('success', 'Bug status updated to '.$validated['status'].' successfully.');
    }

    /**
     * Remove the specified bug from storage.
     */
    public function destroy(Bug $bug): RedirectResponse
    {
        if ($bug->screenshot) {
            Storage::disk('public')->delete($bug->screenshot);
        }

        $bug->delete();

        return redirect()->route('bugs.index')->with('success', 'Bug deleted successfully.');
    }
}
