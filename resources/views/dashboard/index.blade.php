@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ auth()->user()->isTeacher() ? 'Bảng điều phối giáo viên' : 'Bảng học tập' }}</p>
            <h1>Xin chào, {{ auth()->user()->name }}</h1>
            <p class="lede">{{ auth()->user()->isTeacher() ? 'Theo dõi khóa học, bài tập và bài nộp mới nhất trong lớp.' : 'Theo dõi khóa học đang học, bài tập còn mở và kết quả chấm điểm.' }}</p>
        </div>

        <div class="actions">
            <a class="btn btn-secondary" href="{{ route('courses.index') }}">Xem khóa học</a>
            @if (auth()->user()->isTeacher())
                <a class="btn btn-primary" href="{{ route('courses.create') }}">Tạo khóa học</a>
            @endif
        </div>
    </section>

    <section class="grid grid-3">
        <article class="card metric">
            <p class="metric-label">Khóa học</p>
            <div class="metric-value">{{ $coursesCount }}</div>
            <p class="metric-copy">{{ auth()->user()->isTeacher() ? 'Khóa học bạn đang quản lý.' : 'Khóa học bạn đã tham gia.' }}</p>
        </article>
        <article class="card metric">
            <p class="metric-label">Bài tập</p>
            <div class="metric-value">{{ $assignmentsCount }}</div>
            <p class="metric-copy">{{ auth()->user()->isTeacher() ? 'Bài tập đã tạo trong hệ thống.' : 'Bài tập đang mở cho bạn.' }}</p>
        </article>
        <article class="card metric">
            <p class="metric-label">Đang chờ</p>
            <div class="metric-value">{{ $pendingSubmissionsCount }}</div>
            <p class="metric-copy">{{ auth()->user()->isTeacher() ? 'Bài nộp cần được chấm.' : 'Bài nộp chưa có điểm.' }}</p>
        </article>
    </section>

    <section class="grid grid-2" style="margin-top: 18px;">
        @if (auth()->user()->isStudent())
            <article class="card">
                <div class="section-title">
                    <h2>Bài tập cần nộp</h2>
                </div>
                <div class="list" style="margin-top: 16px;">
                    @forelse ($openAssignments as $assignment)
                        <div class="list-row">
                            <div>
                                <strong>{{ $assignment->title }}</strong>
                                <p class="muted">{{ $assignment->course->title }} @if($assignment->due_at) - Hạn {{ $assignment->due_at->format('d/m/Y H:i') }} @endif</p>
                            </div>
                            <a class="btn btn-primary" href="{{ route('assignments.submissions.create', $assignment) }}">Nộp bài</a>
                        </div>
                    @empty
                        <div class="empty">Không có bài tập đang chờ.</div>
                    @endforelse
                </div>
            </article>
        @endif

        <article class="card">
            <div class="section-title">
                <h2>{{ auth()->user()->isTeacher() ? 'Bài nộp gần đây' : 'Kết quả gần đây' }}</h2>
            </div>
            <div class="list" style="margin-top: 16px;">
                @forelse ($recentSubmissions as $submission)
                    <div class="list-row">
                        <div>
                            <strong>{{ $submission->assignment->title }}</strong>
                            <p class="muted">
                                {{ $submission->assignment->course->title }}
                                @if (auth()->user()->isTeacher())
                                    - {{ $submission->student->name }}
                                @endif
                            </p>
                        </div>
                        <span class="badge {{ $submission->status === 'graded' ? 'green' : 'orange' }}">
                            {{ $submission->status === 'graded' ? 'Đã chấm' : 'Chờ chấm' }}
                        </span>
                    </div>
                @empty
                    <div class="empty">Chưa có bài nộp.</div>
                @endforelse
            </div>
        </article>
    </section>
@endsection
