@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $submission->assignment->course->code }}</p>
            <h1>Cham diem bai nop</h1>
            <p class="lede">{{ $submission->assignment->title }} - {{ $submission->student->name }}</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('assignments.submissions.index', $submission->assignment) }}">Quay lai</a>
    </section>

    <article class="card" style="margin-bottom: 18px;">
        <h2>Noi dung bai lam</h2>
        <p class="muted">Nop luc {{ $submission->submitted_at?->format('d/m/Y H:i') }}</p>
        <p>{{ $submission->content }}</p>
    </article>

    <form class="form-panel" method="POST" action="{{ route('submissions.grade.update', $submission) }}">
        @csrf
        @method('PATCH')

        <div class="field">
            <label for="score">Diem</label>
            <input id="score" class="input" type="number" min="0" max="{{ $submission->assignment->max_score }}" name="score" value="{{ old('score', $submission->score) }}" required>
        </div>

        <div class="field">
            <label for="feedback">Nhan xet</label>
            <textarea id="feedback" class="textarea" name="feedback">{{ old('feedback', $submission->feedback) }}</textarea>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Luu diem</button>
        </div>
    </form>
@endsection
