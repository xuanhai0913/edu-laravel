@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $course->code }}</p>
            <h1>Them bai hoc</h1>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Quay lai</a>
    </section>

    <form class="form-panel" method="POST" action="{{ route('courses.lessons.store', $course) }}">
        @csrf

        <div class="field">
            <label for="title">Tieu de</label>
            <input id="title" class="input" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="field">
            <label for="position">Thu tu</label>
            <input id="position" class="input" type="number" min="1" name="position" value="{{ old('position', 1) }}" required>
        </div>

        <div class="field">
            <label for="content">Noi dung</label>
            <textarea id="content" class="textarea" name="content" required>{{ old('content') }}</textarea>
        </div>

        <label class="checkline">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))>
            Hien thi cho hoc vien
        </label>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Luu bai hoc</button>
        </div>
    </form>
@endsection
