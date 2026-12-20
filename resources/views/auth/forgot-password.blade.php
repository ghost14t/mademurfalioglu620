@extends('auth.layout')

@section('title', 'Şifremi Unuttum')

@section('content')
<div class="auth-card-head">
    <span class="eyebrow">ŞİFRE KURTARMA</span>
    <h2>Şifreni Sıfırla</h2>
    <p>Kayıtlı e-posta adresini gir, sana sıfırlama bağlantısı gönderelim.</p>
</div>

@if (session('status'))
    <div class="alert-box alert-success" role="status">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="alert-box alert-error" role="alert">{{ $errors->first() }}</div>
@endif

<form action="{{ route('password.email') }}" method="post">
    @csrf
    <div class="form-field">
        <label for="email">E-posta Adresi</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="ornek@eposta.com" autocomplete="email" required autofocus>
    </div>
    <button type="submit" class="button button-primary" style="width:100%;justify-content:center;">Sıfırlama Bağlantısı Gönder <i class="bi bi-envelope"></i></button>
</form>

<p class="auth-switch"><a class="text-link" href="{{ route('login') }}">← Giriş sayfasına dön</a></p>
@endsection
