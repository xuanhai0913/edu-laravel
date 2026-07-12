@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $course->code }}</p>
            <h1>Thêm bài học</h1>
            <p class="lede">Bài học sẽ hiển thị trong trang chi tiết khóa học theo thứ tự bạn chọn.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Quay lại</a>
    </section>

    <form class="form-panel" method="POST" action="{{ route('courses.lessons.store', $course) }}">
        @csrf

        <div class="field">
            <label for="title">Tiêu đề</label>
            <input id="title" class="input" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="field">
            <label for="position">Thứ tự</label>
            <input id="position" class="input" type="number" min="1" name="position" value="{{ old('position', 1) }}" required>
        </div>

        <div class="field">
            <label for="content">Nội dung</label>
            <textarea id="content" class="textarea" name="content" required>{{ old('content') }}</textarea>
        </div>

        <label class="checkline">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))>
            Hiển thị cho học viên
        </label>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Lưu bài học</button>
        </div>
    </form>
@endsection
