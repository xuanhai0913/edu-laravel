<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $teacher = User::updateOrCreate(
            ['email' => 'teacher@example.com'],
            [
                'name' => 'Co Minh Anh',
                'password' => 'password',
                'role' => 'teacher',
            ]
        );

        $student = User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Nguyen Van Hoc',
                'password' => 'password',
                'role' => 'student',
            ]
        );

        $course = Course::updateOrCreate(
            ['code' => 'WEB101'],
            [
                'teacher_id' => $teacher->id,
                'title' => 'Lap trinh Web co ban',
                'description' => 'Khoa hoc nhap mon HTML, CSS, PHP va cach xay dung ung dung web theo mo hinh MVC.',
                'status' => 'published',
            ]
        );

        Course::updateOrCreate(
            ['code' => 'DB202'],
            [
                'teacher_id' => $teacher->id,
                'title' => 'Thiet ke co so du lieu',
                'description' => 'Thuc hanh thiet ke bang, khoa ngoai, rang buoc va truy van SQL cho ung dung giao duc.',
                'status' => 'draft',
            ]
        );

        Enrollment::updateOrCreate(
            [
                'course_id' => $course->id,
                'student_id' => $student->id,
            ],
            ['enrolled_at' => now()->subDays(3)]
        );

        Lesson::updateOrCreate(
            [
                'course_id' => $course->id,
                'position' => 1,
            ],
            [
                'title' => 'MVC trong Laravel',
                'content' => 'Model xu ly du lieu, View hien thi bang Blade, Controller dieu phoi request va tra response.',
                'is_published' => true,
            ]
        );

        Lesson::updateOrCreate(
            [
                'course_id' => $course->id,
                'position' => 2,
            ],
            [
                'title' => 'Eloquent Relationships',
                'content' => 'Thuc hanh hasMany, belongsTo va belongsToMany de mo ta quan he giua khoa hoc, hoc vien va bai nop.',
                'is_published' => true,
            ]
        );

        $assignment = Assignment::updateOrCreate(
            [
                'course_id' => $course->id,
                'title' => 'Xay dung trang danh sach khoa hoc',
            ],
            [
                'instructions' => 'Tao route, controller action va Blade view hien thi danh sach khoa hoc kem trang thai dang ky.',
                'due_at' => now()->addWeek(),
                'max_score' => 10,
                'status' => 'published',
            ]
        );

        Assignment::updateOrCreate(
            [
                'course_id' => $course->id,
                'title' => 'Phan tich migration',
            ],
            [
                'instructions' => 'Giai thich vi sao can foreign key, unique constraint va index trong he thong LMS nho.',
                'due_at' => now()->addWeeks(2),
                'max_score' => 10,
                'status' => 'published',
            ]
        );

        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ],
            [
                'content' => 'Em da tao route courses.index, dung CourseController de lay du lieu va Blade de render bang danh sach khoa hoc.',
                'submitted_at' => now()->subDay(),
                'score' => 8,
                'feedback' => 'Bai lam dung workflow. Can bo sung validation va empty state ro hon.',
                'status' => 'graded',
            ]
        );
    }
}
