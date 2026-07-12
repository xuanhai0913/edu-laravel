@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $course->code }}</p>
            <h1>{{ $course->title }}</h1>
            <p class="lede">{{ $course->description }}</p>
            <p class="muted">Giáo viên: {{ $course->teacher->name }} - Trạng thái: {{ $course->status === 'published' ? 'đang mở' : 'bản nháp' }}</p>
        </div>

        <div class="actions">
            <a class="btn btn-secondary" href="{{ route('courses.index') }}">Quay lại</a>
            @if (auth()->user()->isTeacher())
                <a class="btn btn-secondary" href="{{ route('courses.edit', $course) }}">Sửa khóa học</a>
                <a class="btn btn-primary" href="{{ route('courses.lessons.create', $course) }}">Thêm bài học</a>
                <a class="btn btn-primary" href="{{ route('courses.assignments.create', $course) }}">Tạo bài tập</a>
            @elseif (! $isEnrolled)
                <form method="POST" action="{{ route('courses.enrollments.store', $course) }}">
                    @csrf
                    <button class="btn btn-primary" type="submit">Tham gia</button>
                </form>
            @else
                <span class="badge green">Đã tham gia</span>
            @endif
        </div>
    </section>

    @if (auth()->user()->isStudent() && ! $isEnrolled)
        <div class="card">
            <h2>Nội dung khóa học</h2>
            <p class="muted">Bạn cần tham gia khóa học để xem bài học và nộp bài tập.</p>
        </div>
    @else
        <section class="grid grid-2">
            <article class="card">
                <div class="section-title">
                    <h2>Bài học</h2>
                    <span class="badge gray">{{ $course->lessons->count() }} mục</span>
                </div>
                <div class="list" style="margin-top: 16px;">
                    @forelse ($course->lessons as $lesson)
                        <div class="lesson-row">
                            <div>
                                <strong>{{ $lesson->position }}. {{ $lesson->title }}</strong>
                                <p class="content-copy">{{ $lesson->content }}</p>
                            </div>
                            @if (auth()->user()->isTeacher())
                                <div class="actions">
                                    <span class="badge {{ $lesson->is_published ? 'green' : 'gray' }}">{{ $lesson->is_published ? 'Hiển thị' : 'Ẩn' }}</span>
                                    <a class="btn btn-secondary" href="{{ route('courses.lessons.edit', [$course, $lesson]) }}">Sửa</a>
                                    <form method="POST" action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" onsubmit="return confirm('Xóa bài học này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Xóa</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="empty">Chưa có bài học.</div>
                    @endforelse
                </div>
            </article>

            <article class="card">
                <div class="section-title">
                    <h2>Bài tập</h2>
                    <span class="badge gray">{{ $course->assignments->count() }} mục</span>
                </div>
                <div class="list" style="margin-top: 16px;">
                    @forelse ($course->assignments as $assignment)
                        @php
                            $studentSubmission = auth()->user()->isStudent() ? $assignment->submissions->first() : null;
                        @endphp
                        <div class="assignment-row">
                            <div>
                                <strong>{{ $assignment->title }}</strong>
                                <p class="content-copy">{{ $assignment->instructions }}</p>
                                <p class="muted">
                                    Điểm tối đa {{ $assignment->max_score }}
                                    @if ($assignment->due_at)
                                        - Hạn {{ $assignment->due_at->format('d/m/Y H:i') }}
                                    @endif
                                </p>
                            </div>
                            <div class="actions">
                                @if (auth()->user()->isTeacher())
                                    <span class="badge {{ $assignment->status === 'published' ? 'green' : 'gray' }}">{{ $assignment->status === 'published' ? 'Đang mở' : 'Bản nháp' }}</span>
                                    <a class="btn btn-secondary" href="{{ route('assignments.submissions.index', $assignment) }}">{{ $assignment->submissions_count }} bài nộp</a>
                                    <a class="btn btn-secondary" href="{{ route('courses.assignments.edit', [$course, $assignment]) }}">Sửa</a>
                                    <form method="POST" action="{{ route('courses.assignments.destroy', [$course, $assignment]) }}" onsubmit="return confirm('Xóa bài tập này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Xóa</button>
                                    </form>
                                @else
                                    @if ($studentSubmission)
                                        <span class="badge {{ $studentSubmission->status === 'graded' ? 'green' : 'orange' }}">{{ $studentSubmission->status === 'graded' ? 'Đã chấm: '.$studentSubmission->score.'/'.$assignment->max_score : 'Đã nộp' }}</span>
                                    @endif
                                    <a class="btn btn-primary" href="{{ route('assignments.submissions.create', $assignment) }}">{{ $studentSubmission ? 'Cập nhật bài' : 'Nộp bài' }}</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty">Chưa có bài tập.</div>
                    @endforelse
                </div>
            </article>
        </section>
    @endif
@endsection
