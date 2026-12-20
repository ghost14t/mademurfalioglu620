@extends('layouts.master')
@section('title', 'Anasayfa')
@section('canonical_url', url('/'))
@push('structured_data')
<script type="application/ld+json">@php echo json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => $siteSettings->site_name, 'description' => $siteSettings->site_description, 'url' => url('/'), 'inLanguage' => 'tr-TR'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp</script>
@endpush
@section('content')
<main id="main-content">
    {{-- Apple Ürün Lansmanı Tarzı Merkezli Hero + 3D Scroll Vitrin --}}
    <section class="apple-hero">
        <div class="wrap">
            <div class="apple-hero-kicker">
                <span class="status-dot"></span>
                <span>{{ $siteSettings->site_name }}</span>
                <strong>· {{ $siteSettings->tagline ?: 'Gezi ve Rota Rehberi' }}</strong>
            </div>

            <h1>
                <span class="line-mask"><span>Keşfetmek için</span></span>
                <span class="line-mask"><span class="apple-hero-gradient">kusursuz rotalar.</span></span>
            </h1>

            <p class="apple-hero-lead">{{ $siteSettings->site_description ?: 'Kapadokya’dan Lizbon’a, Doğu Ekspresi’nden Ege kıyılarına kadar doğrulanmış seyahat rehberleri, bütçe planları ve yerel notlar.' }}</p>

            <div class="apple-hero-actions">
                <a class="button button-primary" data-magnetic href="{{ route('blogs.index') }}">Rotaları Keşfet <i class="bi bi-arrow-right"></i></a>
                <a class="button button-light" data-magnetic href="{{ route('topic-suggestions.create') }}">Yeni Rota Öner</a>
            </div>

            @if(!empty($featuredBlog))
                <div class="cinema-stage">
                    <a class="cinema-frame" data-cinema-scroll href="{{ route('blogs.show', $featuredBlog->slug) }}">
                        @if($featuredBlog->cover_image)
                            <img src="{{ $featuredBlog->cover_image }}" alt="{{ $featuredBlog->title }}">
                        @endif
                        <div class="cinema-overlay">
                            <span class="cinema-pill"><i class="bi bi-compass"></i> Öne Çıkan Rehber</span>
                            <h2>{{ $featuredBlog->title }}</h2>
                            <p>{{ \Illuminate\Support\Str::limit($featuredBlog->excerpt ?: strip_tags($featuredBlog->content), 130) }}</p>
                            <div class="cinema-meta">
                                @if($featuredBlog->destination)<span><i class="bi bi-geo-alt-fill"></i> {{ $featuredBlog->destination }}</span>@endif
                                <span><i class="bi bi-clock"></i> {{ $featuredBlog->reading_time }} dk okuma</span>
                                @if($featuredBlog->best_season)<span><i class="bi bi-calendar3"></i> {{ $featuredBlog->best_season }}</span>@endif
                            </div>
                        </div>
                    </a>
                </div>
            @endif

            {{-- Apple Bento Metrik Şeridi --}}
            <div class="bento-metrics">
                <div class="bento-metric-card" data-reveal>
                    <strong data-count-up="{{ (int) ($stats['blogs'] ?? 0) }}">{{ number_format($stats['blogs'] ?? 0) }}</strong>
                    <span>Yayınlanmış Rehber</span>
                </div>
                <div class="bento-metric-card" data-reveal style="transition-delay:70ms;">
                    <strong data-count-up="{{ (int) ($stats['destinations'] ?? 0) }}">{{ number_format($stats['destinations'] ?? 0) }}</strong>
                    <span>Farklı Destinasyon</span>
                </div>
                <div class="bento-metric-card" data-reveal style="transition-delay:140ms;">
                    <strong data-count-up="{{ (int) ($stats['categories'] ?? 0) }}">{{ number_format($stats['categories'] ?? 0) }}</strong>
                    <span>Gezi Kategorisi</span>
                </div>
                <div class="bento-metric-card" data-reveal style="transition-delay:210ms;">
                    <strong data-count-up="{{ (int) ($stats['views'] ?? 0) }}">{{ number_format($stats['views'] ?? 0) }}</strong>
                    <span>Toplam Okunma</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Kurumsal Akan Rota Şeridi --}}
    @php($marqueeStops = ['Kapadokya', 'Kaş & Kekova', 'Doğu Ekspresi', 'Prag', 'Gaziantep', 'Likya Yolu', 'Roma', 'Mardin', 'Lizbon', 'Urla', 'Karadeniz', 'Bozcaada'])
    <div class="route-marquee" aria-label="Popüler gezi rotaları">
        <div class="route-marquee-track">
            @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                @foreach($marqueeStops as $stop)
                    <a class="route-marquee-item" href="{{ route('blogs.index', ['q' => explode(' ', $stop)[0]]) }}" @if($loopCopy === 1) aria-hidden="true" tabindex="-1" @endif>{{ $stop }}</a>
                @endforeach
            @endfor
        </div>
    </div>

    <section class="section-block wrap">
        {{-- Ek özellik #7: Kaldığın yerden devam et --}}
        <div id="resume-reading-bar" class="resume-reading-bar"></div>

        <div class="section-heading" data-reveal>
            <div>
                <span class="eyebrow">GÜNCEL ARŞİV</span>
                <h2>Son Gezi Rehberleri</h2>
            </div>
            <a class="text-link" href="{{ route('blogs.index') }}">Tümünü gör ›</a>
        </div>

        <div class="post-grid is-editorial">
            @forelse ($blogs as $blog)
                <article class="post-card" data-tilt-card data-reveal style="transition-delay: {{ min($loop->index * 70, 280) }}ms;">
                    <a class="post-card-cover" data-reveal-img href="{{ route('blogs.show', $blog->slug) }}">
                        @if($blog->cover_image)
                            <img src="{{ $blog->cover_image }}" alt="{{ $blog->title }}" loading="lazy">
                        @endif
                        @if($blog->destination)
                            <span class="post-card-dest"><i class="bi bi-geo-alt"></i> {{ $blog->destination }}</span>
                        @endif
                    </a>
                    <div class="post-card-body">
                        <span class="post-category">
                            @forelse ($blog->categories as $category)
                                <a href="{{ route('blogs.index', ['kategori' => $category->slug]) }}">{{ $category->name }}</a>@if (! $loop->last) · @endif
                            @empty
                                <span>Gezi</span>
                            @endforelse
                        </span>
                        <h3><a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a></h3>
                        <p>{{ \Illuminate\Support\Str::limit($blog->excerpt ?: strip_tags($blog->content), $loop->first ? 190 : 115) }}</p>
                        @if (!empty($blog->tags))
                            <div class="post-tags">
                                @foreach (array_slice($blog->tags, 0, 3) as $tag)
                                    <a href="{{ route('blogs.index', ['etiket' => $tag]) }}">#{{ $tag }}</a>
                                @endforeach
                            </div>
                        @endif
                        <div class="post-meta">
                            <span><i class="bi bi-clock"></i> {{ $blog->reading_time }} dk</span>
                            <span>{{ optional($blog->published_at ?? $blog->created_at)->format('d.m.Y') }} ›</span>
                        </div>
                    </div>
                </article>
            @empty
                <p>Henüz gezi yazısı eklenmemiş.</p>
            @endforelse
        </div>
    </section>

    <section class="closing-banner wrap" data-reveal>
        <div>
            <span class="eyebrow">TOPLULUK</span>
            <h2>Bir sonraki rotayı birlikte belirleyelim.</h2>
            <p>Görmek istediğin şehir veya kamp rotasını öner, editörlerimiz detaylı rehberini hazırlasın.</p>
        </div>
        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <a class="button button-primary" data-magnetic href="{{ route('topic-suggestions.create') }}">Konu Öner <i class="bi bi-send"></i></a>
            <a class="button button-light" data-magnetic href="{{ url('iletisim') }}">İletişime Geç</a>
        </div>
    </section>
</main>
@endsection
