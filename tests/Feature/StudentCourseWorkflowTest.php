<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCourseWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_enroll_and_submit_assignment(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create([
            'teacher_id' => $teacher->id,
            'title' => 'Laravel MVC',
            'code' => 'LAR101',
            'description' => 'Mini course',
            'status' => 'published',
        ]);
        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Submit a controller summary',
            'instructions' => 'Write a short summary.',
            'due_at' => now()->addDay(),
            'max_score' => 10,
            'status' => 'published',
        ]);

        $this->actingAs($student)
            ->post(route('courses.enrollments.store', $course))
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('enrollments', [
            'course_id' => $course->id,
            'student_id' => $student->id,
        ]);

        $this->actingAs($student)
            ->post(route('assignments.submissions.store', $assignment), [
                'content' => 'This is my Laravel MVC assignment submission with enough detail.',
            ])
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'status' => 'submitted',
        ]);
    }

    public function test_teacher_can_grade_a_submission(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create([
            'teacher_id' => $teacher->id,
            'title' => 'Laravel MVC',
            'code' => 'LAR101',
            'description' => 'Mini course',
            'status' => 'published',
        ]);
        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Submit a controller summary',
            'instructions' => 'Write a short summary.',
            'due_at' => now()->addDay(),
            'max_score' => 10,
            'status' => 'published',
        ]);
        Enrollment::create([
            'course_id' => $course->id,
            'student_id' => $student->id,
            'enrolled_at' => now(),
        ]);
        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'content' => 'This is my Laravel MVC assignment submission with enough detail.',
            'submitted_at' => now(),
            'status' => 'submitted',
        ]);

        $this->actingAs($teacher)
            ->patch(route('submissions.grade.update', $submission), [
                'score' => 9,
                'feedback' => 'Clear structure and good MVC explanation.',
            ])
            ->assertRedirect(route('assignments.submissions.index', $assignment));

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'score' => 9,
            'status' => 'graded',
        ]);
    }
}
