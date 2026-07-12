@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">EduSubmit</p>
            <h1>Cong nop bai tap cho lop hoc nho</h1>
            <p class="lede">Giao vien quan ly khoa hoc, bai hoc, bai tap va cham diem. Hoc vien tham gia khoa hoc, nop bai va xem phan hoi.</p>
        </div>
    </section>

    <form class="form-panel" method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email', 'teacher@example.com') }}" required autofocus>
        </div>

        <div class="field">
            <label for="password">Mat khau</label>
            <input id="password" class="input" type="password" name="password" value="password" required>
        </div>

        <label class="checkline">
            <input type="checkbox" name="remember" value="1">
            Ghi nho dang nhap
        </label>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Dang nhap</button>
            <span class="muted">Teacher: teacher@example.com / password. Student: student@example.com / password.</span>
        </div>
    </form>
@endsection
