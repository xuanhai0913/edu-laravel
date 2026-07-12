@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $course->code }}</p>
            <h1>{{ $course->title }}</h1>
            <p class="lede">{{ $course->description }}</p>
            <p class="muted">Giao vien: {{ $course->teacher->name }} - Trang thai: {{ $course->status === 'published' ? 'dang mo' : 'ban nhap' }}</p>
        </div>

        <div class="actions">
            <a class="btn btn-secondary" href="{{ route('courses.index') }}">Quay lai</a>
            @if (auth()->user()->isTeacher())
                <a class="btn btn-secondary" href="{{ route('courses.edit', $course) }}">Sua khoa hoc</a>
                <a class="btn btn-primary" href="{{ route('courses.lessons.create', $course) }}">Them bai hoc</a>
                <a class="btn btn-primary" href="{{ route('courses.assignments.create', $course) }}">Tao bai tap</a>
            @elseif (! $isEnrolled)
                <form method="POST" action="{{ route('courses.enrollments.store', $course) }}">
                    @csrf
                    <button class="btn btn-primary" type="submit">Tham gia</button>
                </form>
            @else
                <span class="badge green">Da tham gia</span>
            @endif
        </div>
    </section>

    @if (auth()->user()->isStudent() && ! $isEnrolled)
        <div class="card">
            <h2>Noi dung khoa hoc</h2>
            <p class="muted">Ban can tham gia khoa hoc de xem bai hoc va nop bai tap.</p>
        </div>
    @else
        <section class="grid grid-2">
            <article class="card">
                <h2>Bai hoc</h2>
                <div class="list" style="margin-top: 16px;">
                    @forelse ($course->lessons as $lesson)
                        <div class="list-row">
                            <div>
                                <strong>{{ $lesson->position }}. {{ $lesson->title }}</strong>
                                <p class="muted">{{ $lesson->content }}</p>
                            </div>
                            @if (auth()->user()->isTeacher())
                                <div class="actions">
                                    <span class="badge {{ $lesson->is_published ? 'green' : 'gray' }}">{{ $lesson->is_published ? 'Hien' : 'An' }}</span>
                                    <a class="btn btn-secondary" href="{{ route('courses.lessons.edit', [$course, $lesson]) }}">Sua</a>
                                    <form method="POST" action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" onsubmit="return confirm('Xoa bai hoc nay?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Xoa</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="empty">Chua co bai hoc.</div>
                    @endforelse
                </div>
            </article>

            <article class="card">
                <h2>Bai tap</h2>
                <div class="list" style="margin-top: 16px;">
                    @forelse ($course->assignments as $assignment)
                        @php
                            $studentSubmission = auth()->user()->isStudent() ? $assignment->submissions->first() : null;
                        @endphp
                        <div class="list-row">
                            <div>
                                <strong>{{ $assignment->title }}</strong>
                                <p class="muted">{{ $assignment->instructions }}</p>
                                <p class="muted">
                                    Diem toi da {{ $assignment->max_score }}
                                    @if ($assignment->due_at)
                                        - Han {{ $assignment->due_at->format('d/m/Y H:i') }}
                                    @endif
                                </p>
                            </div>
                            <div class="actions">
                                @if (auth()->user()->isTeacher())
                                    <span class="badge {{ $assignment->status === 'published' ? 'green' : 'gray' }}">{{ $assignment->status === 'published' ? 'Dang mo' : 'Ban nhap' }}</span>
                                    <a class="btn btn-secondary" href="{{ route('assignments.submissions.index', $assignment) }}">{{ $assignment->submissions_count }} bai nop</a>
                                    <a class="btn btn-secondary" href="{{ route('courses.assignments.edit', [$course, $assignment]) }}">Sua</a>
                                    <form method="POST" action="{{ route('courses.assignments.destroy', [$course, $assignment]) }}" onsubmit="return confirm('Xoa bai tap nay?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Xoa</button>
                                    </form>
                                @else
                                    @if ($studentSubmission)
                                        <span class="badge {{ $studentSubmission->status === 'graded' ? 'green' : 'orange' }}">{{ $studentSubmission->status === 'graded' ? 'Da cham: '.$studentSubmission->score.'/'.$assignment->max_score : 'Da nop' }}</span>
                                    @endif
                                    <a class="btn btn-primary" href="{{ route('assignments.submissions.create', $assignment) }}">{{ $studentSubmission ? 'Cap nhat bai' : 'Nop bai' }}</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty">Chua co bai tap.</div>
                    @endforelse
                </div>
            </article>
        </section>
    @endif
@endsection
