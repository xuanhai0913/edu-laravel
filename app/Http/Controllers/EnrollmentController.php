<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;

class EnrollmentController extends Controller
{
    public function store(Course $course): RedirectResponse
    {
        abort_unless($course->status === 'published', 404);

        Enrollment::firstOrCreate(
            [
                'course_id' => $course->id,
                'student_id' => auth()->id(),
            ],
            ['enrolled_at' => now()]
        );

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'Ban da tham gia khoa hoc.');
    }
}
