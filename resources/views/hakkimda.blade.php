@extends('layouts.master')
@section('title', 'Hakkımda')
@section('content')
<main id="main-content" class="wrap interior-page">
    <header class="page-intro">
        <span class="eyebrow"><i class="bi bi-compass"></i> {{ $settings->about_eyebrow ?: 'PUSULA GEZİ HAKKINDA' }}</span>
        <h1>{{ $settings->about_title ?: 'Yola çıkmak için tek gereken iyi bir rota.' }}</h1>
        <p>{{ $settings->about_intro ?: 'Türkiye ve dünyadan denenmiş rotalar, bütçe notları ve yerel keşifleri paylaştığım kişisel seyahat rehberim.' }}</p>
    </header>

    <section class="about-grid">
        <div class="about-showcase">
            <img class="about-showcase-logo" src="{{ asset('images/pusula-logo.svg') }}" alt="{{ $siteSettings->site_name }}">
            <h3>{{ $siteSettings->site_name }}</h3>
            <p>{{ $siteSettings->tagline ?: 'Şehirler, rotalar ve keşif notları' }}</p>
            <div class="about-badges">
                <span><i class="bi bi-geo-alt"></i> İstanbul, TR</span>
                <span><i class="bi bi-map"></i> Denenmiş Rotalar</span>
                <span><i class="bi bi-camera"></i> Yerel Keşifler</span>
            </div>
        </div>

        <div class="content-card about-story">
            <span class="eyebrow">HİKÂYEM</span>
            <h2>{{ $settings->about_story_title ?: 'Merhaba, ben M. Adem Urfalıoğlu.' }}</h2>
            <div class="about-story-body">
                @if($settings->about_content)
                    {!! $settings->about_content !!}
                @else
                    <p><strong>Pusula Gezi</strong>, sadece turistik listeler sıralamak yerine gerçekten yürünen sokakları, mevsim önerilerini ve bütçe dostu seyahat planlarını bir araya getiren özgün bir gezi rehberidir.</p>
                    <p>Her yazıda yer alan <strong>Rota Bilgi Kartı</strong> ile gideceğiniz yerin en iyi mevsimini ve tahmini bütçesini tek bakışta görebilirsiniz.</p>
                @endif
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-top:1.4rem;">
                <a class="button button-primary" href="{{ route('blogs.index') }}">Rotaları Keşfet <i class="bi bi-arrow-right"></i></a>
                <a class="button button-light" href="{{ route('topic-suggestions.create') }}">Yeni Rota Öner</a>
            </div>
        </div>
    </section>

    <section class="values-grid">
        <article class="value-card">
            <span class="value-num">01</span>
            <h3>Gerçek Deneyim</h3>
            <p>Kopyala-yapıştır listeler yerine adım adım denenmiş, pratik rota planları.</p>
        </article>
        <article class="value-card">
            <span class="value-num">02</span>
            <h3>Şeffaf Bütçe</h3>
            <p>Her gezi yazısının başında en iyi mevsim ve gerçekçi bütçe aralığı.</p>
        </article>
        <article class="value-card">
            <span class="value-num">03</span>
            <h3>Okur Topluluğu</h3>
            <p>Okuma listesi, yorumlar ve rota önerileriyle birlikte büyüyen bir arşiv.</p>
        </article>
    </section>
</main>
@endsection
