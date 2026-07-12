<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $courses = $user->isTeacher()
            ? Course::withCount(['lessons', 'assignments', 'enrollments'])
                ->where('teacher_id', $user->id)
                ->latest()
                ->paginate(10)
            : Course::with(['teacher'])
                ->withCount(['lessons', 'assignments', 'enrollments'])
                ->published()
                ->latest()
                ->paginate(10);

        $enrolledCourseIds = $user->isStudent()
            ? $user->enrollments()->pluck('course_id')->all()
            : [];

        return view('courses.index', compact('courses', 'enrolledCourseIds'));
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = Course::create($request->validated() + [
            'teacher_id' => auth()->id(),
        ]);

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Đã tạo khóa học mới.');
    }

    public function show(Course $course): View
    {
        $user = auth()->user();

        if ($user->isTeacher()) {
            abort_unless($course->isOwnedBy($user), 403);
        } else {
            abort_unless($course->status === 'published', 404);
        }

        $isEnrolled = $user->isStudent()
            && $course->enrollments()->where('student_id', $user->id)->exists();

        $course->load([
            'teacher',
            'enrollments.student',
            'lessons' => function ($query) use ($user) {
                if ($user->isStudent()) {
                    $query->published();
                }
            },
            'assignments' => function ($query) use ($user) {
                $query->withCount('submissions');

                if ($user->isStudent()) {
                    $query->published()
                        ->with(['submissions' => fn ($submissionQuery) => $submissionQuery->where('student_id', $user->id)]);
                }
            },
        ]);

        return view('courses.show', compact('course', 'isEnrolled'));
    }

    public function edit(Course $course): View
    {
        $this->authorizeTeacherCourse($course);

        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Đã cập nhật khóa học.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorizeTeacherCourse($course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('status', 'Đã xóa khóa học.');
    }

    private function authorizeTeacherCourse(Course $course): void
    {
        $user = auth()->user();

        abort_unless($user?->isTeacher() && $course->isOwnedBy($user), 403);
    }
}
