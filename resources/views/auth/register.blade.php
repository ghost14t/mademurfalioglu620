@extends('auth.layout')

@section('title', 'Kayıt Ol')

@section('content')
<div class="auth-card-head">
    <span class="eyebrow">YENİ ÜYELİK</span>
    <h2>Pusula Gezi’ye Katıl</h2>
    <p>Ücretsiz hesabını oluştur, favori rotalarını kaydet ve tartışmalara katıl.</p>
</div>

@if ($errors->any())
    <div class="alert-box alert-error" role="alert">{{ $errors->first() }}</div>
@endif

<form action="{{ route('register.store') }}" method="post">
    @csrf
    <div class="form-field">
        <label for="name">Ad Soyad</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Adın ve soyadın" autocomplete="name" required autofocus>
    </div>

    <div class="form-field">
        <label for="email">E-posta Adresi</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="ornek@eposta.com" autocomplete="email" required>
    </div>

    <div class="form-field">
        <label for="password">Şifre (en az 8 karakter)</label>
        <div class="password-wrap">
            <input id="password" type="password" name="password" placeholder="En az 8 karakter" autocomplete="new-password" required>
            <button class="password-toggle-btn" type="button" data-password-toggle data-target="password" aria-label="Şifreyi göster" aria-pressed="false"><i class="bi bi-eye"></i></button>
        </div>
    </div>

    <div class="form-field">
        <label for="password_confirmation">Şifre Tekrarı</label>
        <div class="password-wrap">
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Şifreni tekrar gir" autocomplete="new-password" required>
            <button class="password-toggle-btn" type="button" data-password-toggle data-target="password_confirmation" aria-label="Şifreyi göster" aria-pressed="false"><i class="bi bi-eye"></i></button>
        </div>
    </div>

    <button type="submit" class="button button-primary" style="width:100%;justify-content:center;">Hesap Oluştur <i class="bi bi-person-plus"></i></button>
</form>

<p class="auth-switch">Zaten hesabın var mı? <a class="text-link" href="{{ route('login') }}">Giriş yap</a></p>
@endsection
