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
                'name' => 'Thầy Giáo Nguyễn Xuân Hải',
                'password' => 'password',
                'role' => 'teacher',
            ]
        );

        $student = User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Nguyễn Văn Học',
                'password' => 'password',
                'role' => 'student',
            ]
        );

        $course = Course::updateOrCreate(
            ['code' => 'WEB101'],
            [
                'teacher_id' => $teacher->id,
                'title' => 'Lập trình Web cơ bản',
                'description' => 'Khóa học nhập môn HTML, CSS, PHP và cách xây dựng ứng dụng web theo mô hình MVC.',
                'status' => 'published',
            ]
        );

        Course::updateOrCreate(
            ['code' => 'DB202'],
            [
                'teacher_id' => $teacher->id,
                'title' => 'Thiết kế cơ sở dữ liệu',
                'description' => 'Thực hành thiết kế bảng, khóa ngoại, ràng buộc và truy vấn SQL cho ứng dụng giáo dục.',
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
                'content' => 'Model xử lý dữ liệu, View hiển thị bằng Blade, Controller điều phối request và trả response.',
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
                'content' => 'Thực hành hasMany, belongsTo và belongsToMany để mô tả quan hệ giữa khóa học, học viên và bài nộp.',
                'is_published' => true,
            ]
        );

        $assignment = Assignment::updateOrCreate(
            [
                'course_id' => $course->id,
                'title' => 'Xây dựng trang danh sách khóa học',
            ],
            [
                'instructions' => 'Tạo route, controller action và Blade view hiển thị danh sách khóa học kèm trạng thái đăng ký.',
                'due_at' => now()->addWeek(),
                'max_score' => 10,
                'status' => 'published',
            ]
        );

        Assignment::updateOrCreate(
            [
                'course_id' => $course->id,
                'title' => 'Phân tích migration',
            ],
            [
                'instructions' => 'Giải thích vì sao cần foreign key, unique constraint và index trong hệ thống LMS nhỏ.',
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
                'content' => 'Em đã tạo route courses.index, dùng CourseController để lấy dữ liệu và Blade để render bảng danh sách khóa học.',
                'submitted_at' => now()->subDay(),
                'score' => 8,
                'feedback' => 'Bài làm đúng workflow. Cần bổ sung validation và empty state rõ hơn.',
                'status' => 'graded',
            ]
        );
    }
}
