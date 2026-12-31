@extends('layouts.app')
@section('title', $mode === 'login' ? 'Login - ReKarya' : 'Register - ReKarya')

@section('content')
<div class="rk-auth-box">
    <div class="rk-card">
        @if ($mode === 'login')
        <h2 style="margin-top:0;">Masuk ke ReKarya</h2>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="rk-field">
                <label>Username atau Email</label>
                <input type="text" name="login" value="{{ old('login') }}" class="rk-input" required autofocus>
            </div>
            <div class="rk-field">
                <label>Kata Sandi</label>
                <div class="rk-pw-wrap">
                    <input type="password" name="password" class="rk-input" required>
                    <button type="button" class="rk-eye" onclick="togglePassword(this)">👁</button>
                </div>
            </div>
            <div class="rk-field">
                <label style="font-weight:500;"><input type="checkbox" name="remember"> Ingat saya</label>
            </div>
            <button type="submit" class="rk-btn" style="width:100%;">Login</button>
        </form>
        @else
        <h2 style="margin-top:0;">Buat Akun ReKarya</h2>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="rk-field">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="rk-input" maxlength="100" required>
            </div>
            <div class="rk-field">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username') }}" class="rk-input" maxlength="50" required>
            </div>
            <div class="rk-field">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="rk-input" maxlength="100" required>
            </div>
            <div class="rk-field">
                <label>Kata Sandi</label>
                <div class="rk-pw-wrap">
                    <input type="password" name="password" class="rk-input" minlength="8" required>
                    <button type="button" class="rk-eye" onclick="togglePassword(this)">👁</button>
                </div>
            </div>
            <div class="rk-field">
                <label>Konfirmasi Kata Sandi</label>
                <div class="rk-pw-wrap">
                    <input type="password" name="password_confirmation" class="rk-input" minlength="8" required>
                    <button type="button" class="rk-eye" onclick="togglePassword(this)">👁</button>
                </div>
            </div>
            <div class="rk-field">
                <label style="font-weight:500;">
                    <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                    Saya menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi.
                </label>
            </div>
            <button type="submit" class="rk-btn" style="width:100%;">Register</button>
        </form>
        @endif
    </div>

    <p style="text-align:center;margin-top:14px;">
        @if ($mode === 'login')
        Don't have an Account yet? <a href="{{ route('register') }}"><strong>Register</strong></a>
        @else
        Already have an Account? <a href="{{ route('login') }}"><strong>Login</strong></a>
        @endif
    </p>
</div>
@endsection