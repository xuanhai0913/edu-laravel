@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $course->code }}</p>
            <h1>Sửa khóa học</h1>
            <p class="lede">Cập nhật thông tin hiển thị và trạng thái mở học của khóa.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Quay lại</a>
    </section>

    <form class="form-panel" method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="title">Tên khóa học</label>
            <input id="title" class="input" name="title" value="{{ old('title', $course->title) }}" required>
        </div>

        <div class="field">
            <label for="code">Mã khóa học</label>
            <input id="code" class="input" name="code" value="{{ old('code', $course->code) }}" required>
        </div>

        <div class="field">
            <label for="description">Mô tả</label>
            <textarea id="description" class="textarea" name="description">{{ old('description', $course->description) }}</textarea>
        </div>

        <div class="field">
            <label for="status">Trạng thái</label>
            <select id="status" class="select" name="status">
                <option value="draft" @selected(old('status', $course->status) === 'draft')>Bản nháp</option>
                <option value="published" @selected(old('status', $course->status) === 'published')>Đang mở</option>
            </select>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Cập nhật</button>
        </div>
    </form>

    <form class="danger-zone" method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Xóa khóa học này và toàn bộ dữ liệu liên quan?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" type="submit">Xóa khóa học</button>
    </form>
@endsection
