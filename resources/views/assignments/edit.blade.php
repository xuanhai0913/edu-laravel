@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $course->code }}</p>
            <h1>Sua bai tap</h1>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Quay lai</a>
    </section>

    <form class="form-panel" method="POST" action="{{ route('courses.assignments.update', [$course, $assignment]) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="title">Tieu de</label>
            <input id="title" class="input" name="title" value="{{ old('title', $assignment->title) }}" required>
        </div>

        <div class="field">
            <label for="instructions">Yeu cau bai tap</label>
            <textarea id="instructions" class="textarea" name="instructions" required>{{ old('instructions', $assignment->instructions) }}</textarea>
        </div>

        <div class="grid grid-2">
            <div class="field">
                <label for="due_at">Han nop</label>
                <input id="due_at" class="input" type="datetime-local" name="due_at" value="{{ old('due_at', $assignment->due_at?->format('Y-m-d\TH:i')) }}">
            </div>

            <div class="field">
                <label for="max_score">Diem toi da</label>
                <input id="max_score" class="input" type="number" min="1" max="100" name="max_score" value="{{ old('max_score', $assignment->max_score) }}" required>
            </div>
        </div>

        <div class="field">
            <label for="status">Trang thai</label>
            <select id="status" class="select" name="status">
                <option value="draft" @selected(old('status', $assignment->status) === 'draft')>Ban nhap</option>
                <option value="published" @selected(old('status', $assignment->status) === 'published')>Dang mo</option>
            </select>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Cap nhat</button>
        </div>
    </form>
@endsection
