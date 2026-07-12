<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        if ($user->isTeacher()) {
            $courseIds = $user->teachingCourses()->pluck('id');

            return view('dashboard.index', [
                'coursesCount' => $courseIds->count(),
                'assignmentsCount' => Assignment::whereIn('course_id', $courseIds)->count(),
                'pendingSubmissionsCount' => Submission::where('status', 'submitted')
                    ->whereHas('assignment.course', fn ($query) => $query->where('teacher_id', $user->id))
                    ->count(),
                'recentSubmissions' => Submission::with(['student', 'assignment.course'])
                    ->whereHas('assignment.course', fn ($query) => $query->where('teacher_id', $user->id))
                    ->latest('submitted_at')
                    ->limit(5)
                    ->get(),
                'openAssignments' => collect(),
            ]);
        }

        return view('dashboard.index', [
            'coursesCount' => $user->enrolledCourses()->count(),
            'assignmentsCount' => Assignment::published()
                ->whereHas('course.enrollments', fn ($query) => $query->where('student_id', $user->id))
                ->count(),
            'pendingSubmissionsCount' => Submission::where('student_id', $user->id)
                ->where('status', 'submitted')
                ->count(),
            'recentSubmissions' => Submission::with(['assignment.course'])
                ->where('student_id', $user->id)
                ->latest('submitted_at')
                ->limit(5)
                ->get(),
            'openAssignments' => Assignment::with('course')
                ->published()
                ->whereHas('course.enrollments', fn ($query) => $query->where('student_id', $user->id))
                ->whereDoesntHave('submissions', fn ($query) => $query->where('student_id', $user->id))
                ->orderByRaw('due_at IS NULL, due_at ASC')
                ->limit(5)
                ->get(),
        ]);
    }
}
