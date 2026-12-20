@extends('auth.layout')

@section('title', 'Yeni Şifre Belirle')

@section('content')
<div class="auth-card-head">
    <span class="eyebrow">YENİ ŞİFRE</span>
    <h2>Yeni Şifreni Belirle</h2>
    <p>Hesabın için en az 8 karakterli yeni bir şifre oluştur.</p>
</div>

@if ($errors->any())
    <div class="alert-box alert-error" role="alert">{{ $errors->first() }}</div>
@endif

<form action="{{ route('password.update') }}" method="post">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="form-field">
        <label for="email">E-posta Adresi</label>
        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus>
    </div>
    <div class="form-field">
        <label for="password">Yeni Şifre</label>
        <input id="password" type="password" name="password" placeholder="En az 8 karakter" autocomplete="new-password" required>
    </div>
    <div class="form-field">
        <label for="password_confirmation">Yeni Şifre Tekrarı</label>
        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Şifreni tekrar gir" autocomplete="new-password" required>
    </div>
    <button type="submit" class="button button-primary" style="width:100%;justify-content:center;">Şifreyi Güncelle <i class="bi bi-shield-check"></i></button>
</form>
@endsection
