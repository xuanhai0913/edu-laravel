@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $course->code }}</p>
            <h1>Tạo bài tập</h1>
            <p class="lede">Thiết lập yêu cầu, hạn nộp và điểm tối đa để học viên nộp bài trực tuyến.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Quay lại</a>
    </section>

    <form class="form-panel" method="POST" action="{{ route('courses.assignments.store', $course) }}">
        @csrf

        <div class="field">
            <label for="title">Tiêu đề</label>
            <input id="title" class="input" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="field">
            <label for="instructions">Yêu cầu bài tập</label>
            <textarea id="instructions" class="textarea" name="instructions" required>{{ old('instructions') }}</textarea>
        </div>

        <div class="grid grid-2">
            <div class="field">
                <label for="due_at">Hạn nộp</label>
                <input id="due_at" class="input" type="datetime-local" name="due_at" value="{{ old('due_at') }}">
            </div>

            <div class="field">
                <label for="max_score">Điểm tối đa</label>
                <input id="max_score" class="input" type="number" min="1" max="100" name="max_score" value="{{ old('max_score', 10) }}" required>
            </div>
        </div>

        <div class="field">
            <label for="status">Trạng thái</label>
            <select id="status" class="select" name="status">
                <option value="draft" @selected(old('status') === 'draft')>Bản nháp</option>
                <option value="published" @selected(old('status') === 'published')>Đang mở</option>
            </select>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Lưu bài tập</button>
        </div>
    </form>
@endsection
