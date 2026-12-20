@extends('layouts.master')
@section('title', 'REST API Dokümanı')
@section('content')
<main id="main-content" class="wrap interior-page" style="max-width:920px;">
    <header class="page-intro">
        <span class="eyebrow">GELİŞTİRİCİLER İÇİN</span>
        <h1>Pusula Gezi <span>REST API v1</span></h1>
        <p>Yayınlanmış gezi yazılarını, kategorileri ve site istatistiklerini JSON formatında tüketen açık uç noktalar.</p>
    </header>

    <div class="content-card" style="display:flex;flex-direction:column;gap:1.5rem;">
        <section>
            <h2>1. Tüm Yazıları Listele</h2>
            <p><code>GET {{ url('/api/v1/blogs') }}</code></p>
            <p style="color:var(--muted);">Opsiyonel parametreler: <code>?q=kapadokya</code> (arama), <code>?kategori=turkiye-rotalari</code>, <code>?page=1</code></p>
            <a class="button button-light" target="_blank" href="{{ route('api.v1.blogs.index') }}">Canlı JSON Çıktısını Gör ↗</a>
        </section>

        <section>
            <h2>2. Tekil Yazı Detayı</h2>
            <p><code>GET {{ url('/api/v1/blogs/{slug}') }}</code></p>
            @if($sampleBlog)
                <a class="button button-light" target="_blank" href="{{ route('api.v1.blogs.show', $sampleBlog->slug) }}">Örnek Yazı JSON Çıktısı ↗</a>
            @endif
        </section>

        <section>
            <h2>3. Kategoriler ve Yazı Sayıları</h2>
            <p><code>GET {{ url('/api/v1/categories') }}</code></p>
            <a class="button button-light" target="_blank" href="{{ route('api.v1.categories.index') }}">Kategoriler JSON ↗</a>
        </section>

        <section>
            <h2>4. Site İstatistikleri</h2>
            <p><code>GET {{ url('/api/v1/stats') }}</code></p>
            <a class="button button-light" target="_blank" href="{{ route('api.v1.stats') }}">İstatistikler JSON ↗</a>
        </section>
    </div>
</main>
@endsection
