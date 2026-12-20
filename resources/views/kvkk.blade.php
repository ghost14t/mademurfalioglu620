@extends('layouts.master')
@section('title', 'KVKK Aydınlatma Metni')
@section('content')
<main id="main-content" class="wrap interior-page" style="max-width:840px;">
    <header class="page-intro">
        <span class="eyebrow">YASAL BİLGİLENDİRME</span>
        <h1>KVKK <span>Aydınlatma Metni</span></h1>
        <p>6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında {{ $siteSettings->site_name }} kullanıcılarının bilgilendirilmesi.</p>
    </header>

    <div class="content-card">
        <h2>1. Veri Sorumlusu</h2>
        <p>Bu web sitesi ({{ $siteSettings->site_name }}) kapsamında işlenen kişisel veriler, veri sorumlusu sıfatıyla site yönetimi tarafından 6698 sayılı KVKK hükümlerine uygun olarak korunmaktadır.</p>

        <h2>2. İşlenen Kişisel Veriler ve Amaçları</h2>
        <ul>
            <li><strong>Üyelik Bilgileri (Ad Soyad, E-posta):</strong> Hesap oluşturma, yorum yazma ve okuma listesi kaydı için işlenir.</li>
            <li><strong>İletişim & Konu Öneri Formları:</strong> Mesajlarınıza ve rota önerilerinize dönüş yapılabilmesi için saklanır.</li>
            <li><strong>Çerezler ve Tarayıcı Tercihleri:</strong> Oturum güvenliği (CSRF, giriş çerezi), seçtiğiniz tema (Açık/Koyu/Sepya) ve yazı boyutu tercihleri yerel depolamada tutulur.</li>
        </ul>

        <h2>3. KVKK Kapsamındaki Haklarınız</h2>
        <p>Üye kullanıcılarımız diledikleri zaman <a class="text-link" href="{{ auth()->check() ? route('profile.mine') : route('login') }}">Profilim</a> sayfası üzerinden:</p>
        <ul>
            <li>Kendi hesap verilerini <strong>JSON formatında indirebilir</strong>,</li>
            <li>Şifre doğrulaması ile <strong>hesaplarını kalıcı olarak silebilir</strong>.</li>
        </ul>
    </div>
</main>
@endsection
