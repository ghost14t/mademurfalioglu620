@extends('auth.layout')

@section('title', 'Giriş Yap')

@section('content')
<div class="auth-card-head">
    <span class="eyebrow">HESAP ERİŞİMİ</span>
    <h2>Tekrar Hoş Geldin</h2>
    <p>Hesabına giriş yap ve rotalarına kaldığın yerden devam et.</p>
</div>

@if (session('status'))
    <div class="alert-box alert-success" role="status">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="alert-box alert-error" role="alert">{{ $errors->first() }}</div>
@endif

<form action="{{ route('login.store') }}" method="post">
    @csrf
    <div class="form-field">
        <label for="email">E-posta Adresi</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="ornek@pusulagezi.test" autocomplete="email" required autofocus>
    </div>

    <div class="form-field">
        <label for="password">Şifre</label>
        <div class="password-wrap">
            <input id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
            <button class="password-toggle-btn" type="button" data-password-toggle data-target="password" aria-label="Şifreyi göster" aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="auth-row">
        <label class="auth-check"><input id="remember" type="checkbox" name="remember" value="1"> <span>Beni hatırla</span></label>
        <a class="text-link" style="font-size:.86rem;" href="{{ route('password.request') }}">Şifremi unuttum</a>
    </div>

    <button type="submit" class="button button-primary" style="width:100%;justify-content:center;">Giriş Yap <i class="bi bi-box-arrow-in-right"></i></button>
</form>

<p class="auth-switch">Henüz hesabın yok mu? <a class="text-link" href="{{ route('register') }}">Yeni hesap oluştur</a></p>
@endsection
