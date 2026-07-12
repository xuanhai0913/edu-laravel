@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ auth()->user()->isTeacher() ? 'Quản lý' : 'Khám phá' }}</p>
            <h1>Khóa học</h1>
            <p class="lede">{{ auth()->user()->isTeacher() ? 'Tạo và cập nhật khóa học, bài học, bài tập trong lớp.' : 'Chọn khóa học đã mở và theo dõi tiến độ nộp bài.' }}</p>
        </div>
        @if (auth()->user()->isTeacher())
            <a class="btn btn-primary" href="{{ route('courses.create') }}">Tạo khóa học</a>
        @endif
    </section>

    <section class="grid">
        @forelse ($courses as $course)
            <article class="card course-card">
                <div class="course-row">
                    <div class="course-main">
                        <div class="course-status-line">
                            <span class="badge {{ $course->status === 'published' ? 'green' : 'gray' }}">{{ $course->status === 'published' ? 'Đang mở' : 'Bản nháp' }}</span>
                            @if (auth()->user()->isStudent() && in_array($course->id, $enrolledCourseIds, true))
                                <span class="badge green">Đã tham gia</span>
                            @endif
                        </div>
                        <h2>{{ $course->title }}</h2>
                        <p class="muted">{{ $course->code }} - {{ $course->description }}</p>
                        <div class="course-meta">
                            <span>{{ $course->lessons_count }} bài học</span>
                            <span>{{ $course->assignments_count }} bài tập</span>
                            <span>{{ $course->enrollments_count }} học viên</span>
                        </div>
                    </div>

                    <div class="actions end">
                        <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Mở khóa học</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty">Chưa có khóa học nào.</div>
        @endforelse
    </section>

    <div class="pagination">
        {{ $courses->links() }}
    </div>
@endsection
