@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">Khóa học mới</p>
            <h1>Tạo khóa học</h1>
            <p class="lede">Khai báo thông tin khóa học để giáo viên có thể thêm bài học và bài tập sau đó.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.index') }}">Quay lại</a>
    </section>

    <form class="form-panel" method="POST" action="{{ route('courses.store') }}">
        @csrf

        <div class="field">
            <label for="title">Tên khóa học</label>
            <input id="title" class="input" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="field">
            <label for="code">Mã khóa học</label>
            <input id="code" class="input" name="code" value="{{ old('code') }}" placeholder="VD: WEB101" required>
        </div>

        <div class="field">
            <label for="description">Mô tả</label>
            <textarea id="description" class="textarea" name="description">{{ old('description') }}</textarea>
        </div>

        <div class="field">
            <label for="status">Trạng thái</label>
            <select id="status" class="select" name="status">
                <option value="draft" @selected(old('status') === 'draft')>Bản nháp</option>
                <option value="published" @selected(old('status') === 'published')>Đang mở</option>
            </select>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Lưu khóa học</button>
        </div>
    </form>
@endsection
