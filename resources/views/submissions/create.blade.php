@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $assignment->course->code }}</p>
            <h1>{{ $assignment->title }}</h1>
            <p class="lede">{{ $assignment->instructions }}</p>
            <p class="muted">Điểm tối đa {{ $assignment->max_score }} @if($assignment->due_at) - Hạn {{ $assignment->due_at->format('d/m/Y H:i') }} @endif</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.show', $assignment->course) }}">Quay lại</a>
    </section>

    @if ($submission?->status === 'graded')
        <article class="card" style="margin-bottom: 18px;">
            <h2>Kết quả</h2>
            <p class="muted">Điểm: {{ $submission->score }}/{{ $assignment->max_score }}</p>
            <p>{{ $submission->feedback }}</p>
        </article>
    @endif

    <form class="form-panel" method="POST" action="{{ route('assignments.submissions.store', $assignment) }}">
        @csrf

        <div class="field">
            <label for="content">Bài làm</label>
            <textarea id="content" class="textarea" name="content" required>{{ old('content', $submission?->content) }}</textarea>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">{{ $submission ? 'Cập nhật bài nộp' : 'Nộp bài' }}</button>
        </div>
    </form>
@endsection
