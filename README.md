# EduSubmit Laravel

Mini backend project trong linh vuc giao duc, xay dung bang Laravel, MySQL va Blade Templates theo mo hinh MVC.

## Chuc nang chinh

- Dang nhap/dang xuat bang session Laravel.
- Phan quyen `teacher` va `student`.
- Giao vien tao/sua/xoa khoa hoc, bai hoc, bai tap.
- Hoc vien xem khoa hoc da mo, tham gia khoa hoc va nop bai.
- Giao vien xem danh sach bai nop, cham diem va ghi feedback.
- Seed san du lieu demo de kiem tra workflow.

## Tech stack

- Laravel 13.x
- PHP 8.3+
- MySQL
- Blade Templates
- Vite + Tailwind CSS
- PHPUnit

## Cau truc MVC

- Models: `User`, `Course`, `Enrollment`, `Lesson`, `Assignment`, `Submission`
- Controllers: `AuthController`, `DashboardController`, `CourseController`, `LessonController`, `AssignmentController`, `EnrollmentController`, `SubmissionController`
- Form Requests: validation rieng cho course, lesson, assignment, submission va grading
- Views: `resources/views` theo tung module
- Database migrations: `database/migrations`
- Seeders: `database/seeders/DatabaseSeeder.php`

## Database

Cac bang chinh:

- `users`: tai khoan va role
- `courses`: khoa hoc, thuoc ve giao vien
- `enrollments`: hoc vien tham gia khoa hoc
- `lessons`: bai hoc trong khoa hoc
- `assignments`: bai tap trong khoa hoc
- `submissions`: bai nop cua hoc vien

Quan he duoc rang buoc bang foreign keys, unique constraints va indexes trong migration files.

## Cai dat local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Tao database MySQL:

```bash
mysql -u root -h 127.0.0.1 -e "CREATE DATABASE IF NOT EXISTS edusubmit_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Kiem tra `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edusubmit_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Chay migration va seed:

```bash
php artisan migrate --seed
```

Build frontend assets:

```bash
npm run build
```

Chay server:

```bash
php artisan serve
```

Mo app tai:

```text
http://127.0.0.1:8000
```

## Tai khoan demo

```text
Teacher: teacher@example.com / password
Student: student@example.com / password
```

## Kiem thu

```bash
php artisan test
```

## Ghi chu

- `.env`, `vendor`, `node_modules` khong duoc commit.
- Database structure nam trong migration files de co the rebuild bang `php artisan migrate:fresh --seed`.
- App dung Blade server-rendered, khong phai SPA.
