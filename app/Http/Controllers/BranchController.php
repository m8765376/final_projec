<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\School;
use App\Services\SchoolService;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function __construct(private SchoolService $schoolService) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Branch::with('school', 'manager');

        if (!$user->hasRole('super_admin')) {
            $query->where('school_id', $user->school_id);
        }

        $branches = $query->when($request->search, fn ($q, $s) =>
            $q->where('name', 'like', "%{$s}%")
        )->latest()->paginate(15);

        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        $schools = auth()->user()->hasRole('super_admin')
            ? School::where('status', 'active')->get()
            : collect([auth()->user()->school]);

        return view('branches.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        $school = School::findOrFail($data['school_id']);
        $branch = $this->schoolService->createBranch($school, $data);

        return redirect()->route('branches.show', $branch)
            ->with('success', 'Branch created successfully.');
    }

    public function show(Branch $branch)
    {
        $branch->load(['school', 'manager', 'classes', 'students', 'teachers']);
        return view('branches.show', compact('branch'));
    }

    public function edit(Branch $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'nullable|in:active,inactive',
        ]);

        $branch->update($data);

        return redirect()->route('branches.show', $branch)
            ->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('branches.index')
            ->with('success', 'Branch deleted successfully.');
    }
}
