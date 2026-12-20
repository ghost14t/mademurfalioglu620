@extends('layouts.master')
@section('title', 'İletişim')
@section('content')
<main id="main-content" class="wrap interior-page">
    <header class="page-intro">
        <span class="eyebrow"><i class="bi bi-envelope-paper"></i> İLETİŞİM</span>
        <h1>Bir mesaj bırak,<br><span>rotanı paylaş.</span></h1>
        <p>İş birliği, soru, öneri veya sadece merhaba demek için aşağıdaki formu kullanabilirsin.</p>
    </header>

    <section class="contact-split">
        <aside class="contact-info-card">
            <img src="{{ asset('images/pusula-logo.svg') }}" alt="{{ $siteSettings->site_name }}" style="width:48px;height:48px;border-radius:14px;margin-bottom:1rem;">
            <h2>Her güzel yolculuk<br>bir merhaba ile başlar.</h2>
            <p>Gönderdiğin mesajlar doğrudan yönetim panelimize düşer ve en kısa sürede yanıtlanır.</p>
            <div class="contact-info-list">
                <div><i class="bi bi-geo-alt-fill"></i><span>{{ $siteSettings->geo_locality ?: 'İstanbul' }}, Türkiye</span></div>
                <div><i class="bi bi-clock-fill"></i><span>Genellikle 24 saat içinde dönüş</span></div>
                <div><i class="bi bi-lightbulb-fill"></i><span>Rota önerisi için <a href="{{ route('topic-suggestions.create') }}">Konu Öner</a> sayfasını da kullanabilirsin.</span></div>
            </div>
        </aside>

        <div class="content-card">
            <h2 style="margin-top:0;">Mesaj Gönder</h2>
            @if(session('contact_success'))
                <div class="alert-box alert-success" role="status"><i class="bi bi-check-circle"></i> {{ session('contact_success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-box alert-error" role="alert"><i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <form id="contactForm" method="post" action="{{ route('contact-messages.store') }}">
                @csrf
                <div class="form-field">
                    <label for="name">Ad Soyad</label>
                    <input id="name" name="name" type="text" placeholder="Adını ve soyadını yaz" autocomplete="name" maxlength="100" value="{{ old('name', auth()->user()->name ?? '') }}" required />
                </div>
                <div class="form-field">
                    <label for="email">E-posta Adresi</label>
                    <input id="email" name="email" type="email" placeholder="ornek@eposta.com" autocomplete="email" maxlength="255" value="{{ old('email', auth()->user()->email ?? '') }}" required />
                </div>
                <div class="form-field">
                    <label for="phone">Telefon <span style="color:var(--muted);font-weight:500;">(isteğe bağlı)</span></label>
                    <input id="phone" name="phone" type="tel" placeholder="+90 5xx xxx xx xx" autocomplete="tel" maxlength="50" value="{{ old('phone') }}" />
                </div>
                <div class="form-field">
                    <label for="message">Mesajın</label>
                    <textarea id="message" name="message" rows="5" placeholder="Aklındakileri buraya yaz..." maxlength="5000" required>{{ old('message') }}</textarea>
                </div>
                <button class="button button-primary" id="submitButton" type="submit">Mesajı Gönder <i class="bi bi-send"></i></button>
            </form>
        </div>
    </section>
</main>
@endsection
