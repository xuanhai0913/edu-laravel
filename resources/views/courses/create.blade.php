@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">Khoa hoc moi</p>
            <h1>Tao khoa hoc</h1>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.index') }}">Quay lai</a>
    </section>

    <form class="form-panel" method="POST" action="{{ route('courses.store') }}">
        @csrf

        <div class="field">
            <label for="title">Ten khoa hoc</label>
            <input id="title" class="input" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="field">
            <label for="code">Ma khoa hoc</label>
            <input id="code" class="input" name="code" value="{{ old('code') }}" placeholder="VD: WEB101" required>
        </div>

        <div class="field">
            <label for="description">Mo ta</label>
            <textarea id="description" class="textarea" name="description">{{ old('description') }}</textarea>
        </div>

        <div class="field">
            <label for="status">Trang thai</label>
            <select id="status" class="select" name="status">
                <option value="draft" @selected(old('status') === 'draft')>Ban nhap</option>
                <option value="published" @selected(old('status') === 'published')>Dang mo</option>
            </select>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Luu khoa hoc</button>
        </div>
    </form>
@endsection
