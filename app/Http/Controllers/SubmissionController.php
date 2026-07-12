<?php

namespace App\Http\Controllers;

use App\Http\Requests\GradeSubmissionRequest;
use App\Http\Requests\StoreSubmissionRequest;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Assignment $assignment): View
    {
        $assignment->load('course');
        $this->authorizeTeacherAssignment($assignment);

        $submissions = $assignment->submissions()
            ->with('student')
            ->paginate(10);

        return view('submissions.index', compact('assignment', 'submissions'));
    }

    public function create(Assignment $assignment): View
    {
        $this->ensureStudentCanSubmit($assignment);

        $submission = $assignment->submissions()
            ->where('student_id', auth()->id())
            ->first();

        return view('submissions.create', compact('assignment', 'submission'));
    }

    public function store(StoreSubmissionRequest $request, Assignment $assignment): RedirectResponse
    {
        $this->ensureStudentCanSubmit($assignment);

        if ($assignment->due_at && now()->greaterThan($assignment->due_at)) {
            return back()
                ->withInput()
                ->withErrors(['content' => 'Bai tap da qua han nop.']);
        }

        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => auth()->id(),
            ],
            [
                'content' => $request->validated('content'),
                'submitted_at' => now(),
                'score' => null,
                'feedback' => null,
                'status' => 'submitted',
            ]
        );

        return redirect()
            ->route('courses.show', $assignment->course)
            ->with('status', 'Da nop bai thanh cong.');
    }

    public function edit(Submission $submission): View
    {
        $submission->load(['student', 'assignment.course']);
        $this->authorizeTeacherSubmission($submission);

        return view('submissions.grade', compact('submission'));
    }

    public function grade(GradeSubmissionRequest $request, Submission $submission): RedirectResponse
    {
        $submission->loadMissing('assignment');
        $submission->update([
            'score' => $request->validated('score'),
            'feedback' => $request->validated('feedback'),
            'status' => 'graded',
        ]);

        return redirect()
            ->route('assignments.submissions.index', $submission->assignment)
            ->with('status', 'Da cham diem bai nop.');
    }

    private function ensureStudentCanSubmit(Assignment $assignment): void
    {
        $assignment->loadMissing('course');
        $user = auth()->user();

        abort_unless($assignment->status === 'published' && $assignment->course->status === 'published', 404);
        abort_unless(
            $user?->isStudent()
            && $assignment->course->enrollments()->where('student_id', $user->id)->exists(),
            403
        );
    }

    private function authorizeTeacherAssignment(Assignment $assignment): void
    {
        $user = auth()->user();

        abort_unless($user?->isTeacher() && $assignment->course->isOwnedBy($user), 403);
    }

    private function authorizeTeacherSubmission(Submission $submission): void
    {
        $user = auth()->user();

        abort_unless($user?->isTeacher() && $submission->assignment->course->isOwnedBy($user), 403);
    }
}
