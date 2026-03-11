<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Services\SchoolService;
use App\Http\Requests\SchoolRequest;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function __construct(
        private SchoolService $schoolService,
    ) {}

    public function index(Request $request)
    {
        $schools = School::when($request->search, function ($q, $search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        })->latest()->paginate(15);

        return view('schools.index', compact('schools'));
    }

    public function create()
    {
        return view('schools.create');
    }

    public function store(SchoolRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('schools/logos', 'public');
        }

        $school = $this->schoolService->createSchool($data);

        return redirect()->route('schools.show', $school)
            ->with('success', 'School created successfully.');
    }

    public function show(School $school)
    {
        $school->load(['branches', 'academicYears']);
        $stats = $this->schoolService->getSchoolStats($school);

        return view('schools.show', compact('school', 'stats'));
    }

    public function edit(School $school)
    {
        return view('schools.edit', compact('school'));
    }

    public function update(SchoolRequest $request, School $school)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('schools/logos', 'public');
        }

        $this->schoolService->updateSchool($school, $data);

        return redirect()->route('schools.show', $school)
            ->with('success', 'School updated successfully.');
    }

    public function destroy(School $school)
    {
        $this->schoolService->deleteSchool($school);

        return redirect()->route('schools.index')
            ->with('success', 'School deleted successfully.');
    }
}
