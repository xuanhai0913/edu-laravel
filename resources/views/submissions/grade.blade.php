@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $submission->assignment->course->code }}</p>
            <h1>Chấm điểm bài nộp</h1>
            <p class="lede">{{ $submission->assignment->title }} - {{ $submission->student->name }}</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('assignments.submissions.index', $submission->assignment) }}">Quay lại</a>
    </section>

    <article class="card" style="margin-bottom: 18px;">
        <h2>Nội dung bài làm</h2>
        <p class="muted">Nộp lúc {{ $submission->submitted_at?->format('d/m/Y H:i') }}</p>
        <p class="content-copy">{{ $submission->content }}</p>
    </article>

    <form class="form-panel" method="POST" action="{{ route('submissions.grade.update', $submission) }}">
        @csrf
        @method('PATCH')

        <div class="field">
            <label for="score">Điểm</label>
            <input id="score" class="input" type="number" min="0" max="{{ $submission->assignment->max_score }}" name="score" value="{{ old('score', $submission->score) }}" required>
        </div>

        <div class="field">
            <label for="feedback">Nhận xét</label>
            <textarea id="feedback" class="textarea" name="feedback">{{ old('feedback', $submission->feedback) }}</textarea>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Lưu điểm</button>
        </div>
    </form>
@endsection
