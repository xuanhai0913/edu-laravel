@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $course->code }}</p>
            <h1>Sua khoa hoc</h1>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Quay lai</a>
    </section>

    <form class="form-panel" method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="title">Ten khoa hoc</label>
            <input id="title" class="input" name="title" value="{{ old('title', $course->title) }}" required>
        </div>

        <div class="field">
            <label for="code">Ma khoa hoc</label>
            <input id="code" class="input" name="code" value="{{ old('code', $course->code) }}" required>
        </div>

        <div class="field">
            <label for="description">Mo ta</label>
            <textarea id="description" class="textarea" name="description">{{ old('description', $course->description) }}</textarea>
        </div>

        <div class="field">
            <label for="status">Trang thai</label>
            <select id="status" class="select" name="status">
                <option value="draft" @selected(old('status', $course->status) === 'draft')>Ban nhap</option>
                <option value="published" @selected(old('status', $course->status) === 'published')>Dang mo</option>
            </select>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Cap nhat</button>
        </div>
    </form>

    <form style="margin-top: 14px;" method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Xoa khoa hoc nay va toan bo du lieu lien quan?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" type="submit">Xoa khoa hoc</button>
    </form>
@endsection
