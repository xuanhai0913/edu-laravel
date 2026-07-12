@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ auth()->user()->isTeacher() ? 'Bang dieu phoi giao vien' : 'Bang hoc tap' }}</p>
            <h1>Xin chao, {{ auth()->user()->name }}</h1>
            <p class="lede">{{ auth()->user()->isTeacher() ? 'Theo doi khoa hoc, bai tap va bai nop moi nhat.' : 'Theo doi khoa hoc dang hoc, bai tap con mo va ket qua cham diem.' }}</p>
        </div>

        <div class="actions">
            <a class="btn btn-secondary" href="{{ route('courses.index') }}">Xem khoa hoc</a>
            @if (auth()->user()->isTeacher())
                <a class="btn btn-primary" href="{{ route('courses.create') }}">Tao khoa hoc</a>
            @endif
        </div>
    </section>

    <section class="grid grid-3">
        <article class="card metric">
            <p class="eyebrow">Khoa hoc</p>
            <div class="metric-value">{{ $coursesCount }}</div>
        </article>
        <article class="card metric">
            <p class="eyebrow">Bai tap</p>
            <div class="metric-value">{{ $assignmentsCount }}</div>
        </article>
        <article class="card metric">
            <p class="eyebrow">Dang cho</p>
            <div class="metric-value">{{ $pendingSubmissionsCount }}</div>
        </article>
    </section>

    <section class="grid grid-2" style="margin-top: 18px;">
        @if (auth()->user()->isStudent())
            <article class="card">
                <h2>Bai tap can nop</h2>
                <div class="list" style="margin-top: 16px;">
                    @forelse ($openAssignments as $assignment)
                        <div class="list-row">
                            <div>
                                <strong>{{ $assignment->title }}</strong>
                                <p class="muted">{{ $assignment->course->title }} @if($assignment->due_at) - Han {{ $assignment->due_at->format('d/m/Y H:i') }} @endif</p>
                            </div>
                            <a class="btn btn-primary" href="{{ route('assignments.submissions.create', $assignment) }}">Nop bai</a>
                        </div>
                    @empty
                        <div class="empty">Khong co bai tap dang cho.</div>
                    @endforelse
                </div>
            </article>
        @endif

        <article class="card">
            <h2>{{ auth()->user()->isTeacher() ? 'Bai nop gan day' : 'Ket qua gan day' }}</h2>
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
                            {{ $submission->status === 'graded' ? 'Da cham' : 'Cho cham' }}
                        </span>
                    </div>
                @empty
                    <div class="empty">Chua co bai nop.</div>
                @endforelse
            </div>
        </article>
    </section>
@endsection
