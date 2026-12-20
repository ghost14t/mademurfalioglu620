@extends('layouts.master')
@section('title', 'Rota veya Konu Öner')
@section('content')
<main id="main-content" class="wrap interior-page" style="max-width:760px;">
    <header class="page-intro">
        <span class="eyebrow">TOPLULUK KATKISI</span>
        <h1>Yeni Bir Rota <span>Öner</span></h1>
        <p>Pusula Gezi’de görmek istediğin şehirleri, kamp alanlarını veya seyahat konularını bize ilet; editör ekibimiz inceleyip yayın takvimine alsın.</p>
    </header>

    @if(session('success'))
        <div class="alert-box alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-box alert-error">
            <ul style="margin:0;padding-left:1.2rem;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form class="content-card" method="POST" action="{{ route('topic-suggestions.store') }}">
        @csrf
        <div class="form-field">
            <label for="name">Ad Soyad</label>
            <input id="name" name="name" required value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Örn. Ayşe Demir">
        </div>
        <div class="form-field">
            <label for="email">E-posta Adresi</label>
            <input id="email" name="email" type="email" required value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="ornek@eposta.com">
        </div>
        <div class="form-field">
            <label for="topic">Önerilen Rota / Konu Başlığı</label>
            <input id="topic" name="topic" required value="{{ old('topic') }}" placeholder="Örn. Kazdağları’nda 2 Günlük Kamp ve Şelale Rotası">
        </div>
        <div class="form-field">
            <label for="message">Kısa Açıklama veya Beklentiniz (isteğe bağlı)</label>
            <textarea id="message" name="message" rows="4" placeholder="Özellikle değinilmesini istediğiniz bütçe, ulaşım veya konaklama detaylarını yazabilirsiniz...">{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="button button-primary"><i class="bi bi-send"></i> Öneriyi Gönder</button>
    </form>
</main>
@endsection
