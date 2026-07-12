# EduSubmit Laravel

EduSubmit là mini backend project trong lĩnh vực giáo dục, xây dựng bằng Laravel, MySQL và Blade Templates theo mô hình MVC. Ứng dụng mô phỏng một LMS nhỏ để giáo viên quản lý khóa học, giao bài, nhận bài nộp và chấm điểm; học viên có thể tham gia khóa học, xem nội dung và nộp bài trực tuyến.

## Chức Năng Chính

- Đăng nhập, đăng xuất bằng session authentication của Laravel.
- Phân quyền `teacher` và `student` bằng middleware riêng.
- Giáo viên tạo, sửa, xóa khóa học, bài học và bài tập.
- Học viên xem khóa học đang mở, tham gia khóa học và nộp bài.
- Giáo viên xem danh sách bài nộp, chấm điểm và ghi phản hồi.
- Dashboard riêng cho giáo viên và học viên với số liệu tổng quan.
- Seed sẵn dữ liệu demo để kiểm tra workflow end-to-end.

## Tech Stack

- Laravel 13.x
- PHP 8.3+
- MySQL
- Blade Templates
- Vite + Tailwind CSS
- PHPUnit

## Kiến Trúc MVC

- Models: `User`, `Course`, `Enrollment`, `Lesson`, `Assignment`, `Submission`
- Controllers: `AuthController`, `DashboardController`, `CourseController`, `LessonController`, `AssignmentController`, `EnrollmentController`, `SubmissionController`
- Form Requests: validation riêng cho course, lesson, assignment, submission và grading
- Views: Blade views trong `resources/views`, chia theo từng module nghiệp vụ
- Database: migration files trong `database/migrations`
- Seeders: dữ liệu demo trong `database/seeders/DatabaseSeeder.php`

## Database

Các bảng chính:

- `users`: tài khoản, mật khẩu hash và vai trò người dùng
- `courses`: khóa học thuộc về giáo viên
- `enrollments`: quan hệ học viên tham gia khóa học
- `lessons`: bài học trong khóa học
- `assignments`: bài tập trong khóa học
- `submissions`: bài nộp của học viên, điểm và phản hồi

Quan hệ được ràng buộc bằng foreign keys, unique constraints và indexes trong migration files để có thể rebuild database ổn định bằng migration.

## Cài Đặt Local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Tạo database MySQL:

```bash
mysql -u root -h 127.0.0.1 -e "CREATE DATABASE IF NOT EXISTS edusubmit_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Kiểm tra cấu hình database trong `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edusubmit_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Chạy migration và seed dữ liệu demo:

```bash
php artisan migrate --seed
```

Build frontend assets:

```bash
npm run build
```

Chạy server:

```bash
php artisan serve
```

Mở ứng dụng tại:

```text
http://127.0.0.1:8000
```

## Tài Khoản Demo

```text
Giáo viên: teacher@example.com / password
Học viên:   student@example.com / password
```

## Kiểm Thử

```bash
php artisan test
```

## Ghi Chú

- `.env`, `vendor`, `node_modules` và các file build/runtime cục bộ không được commit.
- Database structure nằm trong migration files, có thể rebuild bằng `php artisan migrate:fresh --seed`.
- Ứng dụng render bằng Blade phía server, không phải SPA.
