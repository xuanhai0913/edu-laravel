<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssignmentRequest;
use App\Http\Requests\UpdateAssignmentRequest;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function create(Course $course): View
    {
        return view('assignments.create', compact('course'));
    }

    public function store(StoreAssignmentRequest $request, Course $course): RedirectResponse
    {
        $course->assignments()->create($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Da tao bai tap.');
    }

    public function edit(Course $course, Assignment $assignment): View
    {
        $this->ensureAssignmentBelongsToCourse($course, $assignment);

        return view('assignments.edit', compact('course', 'assignment'));
    }

    public function update(UpdateAssignmentRequest $request, Course $course, Assignment $assignment): RedirectResponse
    {
        $this->ensureAssignmentBelongsToCourse($course, $assignment);

        $assignment->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Da cap nhat bai tap.');
    }

    public function destroy(Course $course, Assignment $assignment): RedirectResponse
    {
        $this->ensureAssignmentBelongsToCourse($course, $assignment);
        $assignment->delete();

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Da xoa bai tap.');
    }

    private function ensureAssignmentBelongsToCourse(Course $course, Assignment $assignment): void
    {
        abort_unless($assignment->course_id === $course->id, 404);
    }
}
