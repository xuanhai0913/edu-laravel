@extends('layouts.app')

@section('content')
    <section class="auth-grid">
        <div class="hero-panel auth-panel">
            <div>
                <p class="eyebrow">EduSubmit</p>
                <h1>Cổng nộp bài tập cho lớp học nhỏ</h1>
                <p class="lede">Giáo viên quản lý khóa học, bài học, bài tập và chấm điểm. Học viên tham gia khóa học, nộp bài và xem phản hồi trong cùng một nơi.</p>
            </div>

            <div class="feature-list">
                <div class="feature-item">
                    <span class="feature-number">1</span>
                    <div>
                        <h3>Quản trị khóa học</h3>
                        <p class="muted">Tạo khóa học, thêm bài học, mở bài tập và theo dõi số lượng bài nộp.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="feature-number">2</span>
                    <div>
                        <h3>Luồng học viên</h3>
                        <p class="muted">Học viên xem nội dung, tham gia khóa học, nộp bài và nhận kết quả chấm điểm.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="feature-number">3</span>
                    <div>
                        <h3>MVC Laravel rõ ràng</h3>
                        <p class="muted">Blade render giao diện, Controller điều phối request, Model quản lý quan hệ dữ liệu.</p>
                    </div>
                </div>
            </div>
        </div>

        <form class="auth-card form-panel" method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div>
                <p class="eyebrow">Đăng nhập</p>
                <h2>Vào không gian học tập</h2>
                <p class="muted">Dữ liệu demo đã có sẵn để kiểm tra cả vai trò giáo viên và học viên.</p>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email', 'teacher@example.com') }}" required autofocus>
            </div>

            <div class="field">
                <label for="password">Mật khẩu</label>
                <input id="password" class="input" type="password" name="password" value="password" required>
            </div>

            <label class="checkline">
                <input type="checkbox" name="remember" value="1">
                Ghi nhớ đăng nhập
            </label>

            <div class="actions">
                <button class="btn btn-primary" type="submit">Đăng nhập</button>
            </div>

            <div class="demo-accounts">
                <div class="account-chip">
                    <strong>Giáo viên</strong>
                    <span class="muted">teacher@example.com / password</span>
                </div>
                <div class="account-chip">
                    <strong>Học viên</strong>
                    <span class="muted">student@example.com / password</span>
                </div>
            </div>
        </form>
    </section>
@endsection
