@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ auth()->user()->isTeacher() ? 'Quan ly' : 'Kham pha' }}</p>
            <h1>Khoa hoc</h1>
            <p class="lede">{{ auth()->user()->isTeacher() ? 'Tao va cap nhat khoa hoc, bai hoc, bai tap trong lop.' : 'Chon khoa hoc da mo va theo doi tien do nop bai.' }}</p>
        </div>
        @if (auth()->user()->isTeacher())
            <a class="btn btn-primary" href="{{ route('courses.create') }}">Tao khoa hoc</a>
        @endif
    </section>

    <section class="grid">
        @forelse ($courses as $course)
            <article class="card">
                <div class="list-row" style="border-top: 0; padding-top: 0;">
                    <div>
                        <span class="badge {{ $course->status === 'published' ? 'green' : 'gray' }}">{{ $course->status === 'published' ? 'Dang mo' : 'Ban nhap' }}</span>
                        <h2 style="margin-top: 12px;">{{ $course->title }}</h2>
                        <p class="muted">{{ $course->code }} - {{ $course->description }}</p>
                        <p class="muted">{{ $course->lessons_count }} bai hoc - {{ $course->assignments_count }} bai tap - {{ $course->enrollments_count }} hoc vien</p>
                    </div>

                    <div class="actions">
                        @if (auth()->user()->isStudent() && in_array($course->id, $enrolledCourseIds, true))
                            <span class="badge green">Da tham gia</span>
                        @endif
                        <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Mo khoa hoc</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty">Chua co khoa hoc nao.</div>
        @endforelse
    </section>

    <div class="pagination">
        {{ $courses->links() }}
    </div>
@endsection
