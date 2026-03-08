<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::where('school_id', $this->getSchoolId())->latest()->paginate(20);
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'credit_hours' => 'required|integer|min:1',
            'type' => 'required|in:required,elective',
        ]);

        Subject::create(array_merge($request->only(['name', 'code', 'description', 'credit_hours', 'type']), [
            'school_id' => $this->getSchoolId(),
        ]));

        return redirect()->route('subjects.index')->with('success', 'تم إضافة المادة بنجاح');
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'credit_hours' => 'required|integer|min:1',
            'type' => 'required|in:required,elective',
            'is_active' => 'boolean',
        ]);

        $subject->update($request->only(['name', 'code', 'description', 'credit_hours', 'type', 'is_active']));
        return redirect()->route('subjects.index')->with('success', 'تم تحديث المادة بنجاح');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'تم حذف المادة بنجاح');
    }
}
