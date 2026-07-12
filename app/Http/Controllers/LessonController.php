<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function create(Course $course): View
    {
        return view('lessons.create', compact('course'));
    }

    public function store(StoreLessonRequest $request, Course $course): RedirectResponse
    {
        $course->lessons()->create($this->lessonPayload($request->validated(), $request->boolean('is_published')));

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Đã thêm bài học.');
    }

    public function edit(Course $course, Lesson $lesson): View
    {
        $this->ensureLessonBelongsToCourse($course, $lesson);

        return view('lessons.edit', compact('course', 'lesson'));
    }

    public function update(UpdateLessonRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->ensureLessonBelongsToCourse($course, $lesson);

        $lesson->update($this->lessonPayload($request->validated(), $request->boolean('is_published')));

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Đã cập nhật bài học.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        $this->ensureLessonBelongsToCourse($course, $lesson);
        $lesson->delete();

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Đã xóa bài học.');
    }

    private function ensureLessonBelongsToCourse(Course $course, Lesson $lesson): void
    {
        abort_unless($lesson->course_id === $course->id, 404);
    }

    private function lessonPayload(array $validated, bool $isPublished): array
    {
        return $validated + ['is_published' => $isPublished];
    }
}
