@extends('layouts.master')
@section('title', $blog->title)
@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical_url', $seo['canonical'])
@section('og_type', 'article')
@section('article_published', $seo['published_at'])
@section('article_modified', $seo['modified_at'])
@if ($seo['image'])
    @section('og_image', $seo['image'])
@endif
@push('structured_data')
<script type="application/ld+json">@json($seo['schema'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endpush
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
@endpush
@section('content')
{{-- Ek özellik #3: Okuma ilerleme çubuğu --}}
<div id="reading-progress" class="reading-progress" aria-hidden="true"></div>

<main id="main-content" class="wrap interior-page blog-detail-page">
    <div class="blog-layout">
        @include('blogs._filters-sidebar')
        <div class="blog-main-column">
            <article data-blog-slug="{{ $blog->slug }}" data-blog-title="{{ $blog->title }}" data-blog-url="{{ route('blogs.show', $blog->slug) }}">
                <header class="page-intro">
                    <span class="post-category">
                        @forelse ($blog->categories as $category)
                            <a href="{{ route('blogs.index', ['kategori' => $category->slug]) }}">{{ $category->name }}</a>@if (! $loop->last) · @endif
                        @empty
                            <span>Gezi</span>
                        @endforelse
                    </span>
                    <h1>{{ $blog->title }}</h1>
                    @if($blog->excerpt)<p>{{ $blog->excerpt }}</p>@endif
                    <div class="blog-detail-meta">
                        <span><i class="bi bi-calendar3"></i> <time datetime="{{ $seo['published_at'] }}">{{ optional($blog->published_at ?? $blog->created_at)->format('d.m.Y') }}</time></span>
                        <span>· <i class="bi bi-person"></i> {{ $blog->user?->name ?? $siteSettings->site_name }}</span>
                        {{-- Ek özellik #1: Tahmini okuma süresi --}}
                        <span>· <i class="bi bi-clock"></i> {{ $blog->reading_time }} dk okuma</span>
                        <span>· <i class="bi bi-eye"></i> {{ number_format($blog->views_count) }} okunma</span>
                    </div>

                    {{-- H1 (Kendi fikrim): Gezi Bilgi Kartı --}}
                    @if($blog->destination || $blog->best_season || $blog->budget)
                        <div class="travel-info-card" aria-label="Rota bilgi kartı">
                            <div class="travel-info-item">
                                <small><i class="bi bi-geo-alt-fill"></i> Destinasyon</small>
                                <strong>{{ $blog->destination ?: 'Belirtilmedi' }}</strong>
                            </div>
                            <div class="travel-info-item">
                                <small><i class="bi bi-sun-fill"></i> En İyi Mevsim</small>
                                <strong>{{ $blog->best_season ?: 'Yıl boyu' }}</strong>
                            </div>
                            <div class="travel-info-item">
                                <small><i class="bi bi-wallet2"></i> Tahmini Bütçe</small>
                                <strong>{{ $blog->budget ?: 'Esnek' }}</strong>
                            </div>
                        </div>
                    @endif

                    {{-- Okuma Araç Çubuğu: #5 Font/Okuma Modu, #6 Yer İmi, #8 Sesli Dinle, #10 PDF/Yazdır --}}
                    <div class="reading-toolbar" role="toolbar" aria-label="Okuma araçları">
                        <div class="reading-toolbar-group">
                            <button type="button" class="tool-btn" id="font-dec" title="Yazıyı küçült">A-</button>
                            <button type="button" class="tool-btn" id="font-reset" title="Varsayılan boyut">A</button>
                            <button type="button" class="tool-btn" id="font-inc" title="Yazıyı büyüt">A+</button>
                            <button type="button" class="tool-btn" id="focus-mode-btn" title="Odak / okuma modu"><i class="bi bi-book"></i> Okuma Modu</button>
                        </div>
                        <div class="reading-toolbar-group">
                            <button type="button" class="tool-btn" id="tts-btn" title="Yazıyı sesli dinle"><i class="bi bi-volume-up"></i> Sesli Dinle</button>
                            <button type="button" class="tool-btn" id="print-pdf-btn" title="PDF olarak indir veya yazdır"><i class="bi bi-printer"></i> PDF / Yazdır</button>
                            @auth
                                <button type="button" class="tool-btn {{ !empty($isSaved) ? 'is-active' : '' }}" id="bookmark-btn" data-url="{{ route('reading-list.toggle', $blog) }}">
                                    <i class="bi {{ !empty($isSaved) ? 'bi-bookmark-check-fill' : 'bi-bookmark' }}"></i>
                                    <span>{{ !empty($isSaved) ? 'Listemde' : 'Kaydet' }}</span>
                                </button>
                            @else
                                <a class="tool-btn" href="{{ route('login') }}" title="Kaydetmek için giriş yapın"><i class="bi bi-bookmark"></i> Kaydet</a>
                            @endauth
                        </div>
                    </div>

                    @if ($blog->cover_image)
                        <img class="blog-cover" src="{{ $blog->cover_image }}" alt="{{ $blog->title }}" loading="eager" fetchpriority="high" decoding="async">
                    @endif
                </header>

                {{-- Ek özellik #2: Otomatik yazı içi içindekiler tablosu --}}
                <details id="article-toc" class="article-toc" open style="display:none;">
                    <summary><i class="bi bi-list-ul"></i> İçindekiler</summary>
                    <ol id="article-toc-list"></ol>
                </details>

                <div id="article-body" class="blog-article-content blog-detail-content">
                    {!! $blog->content !!}
                </div>

                @if (is_array($blog->tags) && count($blog->tags))
                    <div class="post-tags blog-detail-tags" aria-label="Etiketler" style="margin-top:1.5rem;">
                        @foreach ($blog->tags as $tag)
                            <a href="{{ route('blogs.index', ['etiket' => $tag]) }}">#{{ $tag }}</a>
                        @endforeach
                    </div>
                @endif

                <div class="blog-reactions" style="display:flex;flex-wrap:wrap;gap:.6rem;margin:1.4rem 0;">
                    <form method="POST" action="{{ route('blogs.reaction', $blog->slug) }}">@csrf
                        <input type="hidden" name="reaction" value="like">
                        <button class="button {{ $currentReaction === 'like' ? 'button-primary' : 'button-light' }}" type="submit">👍 Beğen ({{ number_format($blog->likes_count) }})</button>
                    </form>
                    <form method="POST" action="{{ route('blogs.reaction', $blog->slug) }}">@csrf
                        <input type="hidden" name="reaction" value="dislike">
                        <button class="button {{ $currentReaction === 'dislike' ? 'button-primary' : 'button-light' }}" type="submit">👎 Beğenme ({{ number_format($blog->dislikes_count) }})</button>
                    </form>
                </div>

                {{-- Ek özellik #53: Sosyal medyada paylaşım butonları ve paylaşım sayacı --}}
                <div class="share-box" data-share-url="{{ route('blogs.share', $blog->slug) }}">
                    <div>
                        <strong><i class="bi bi-share"></i> Bu rotayı paylaş</strong>
                        <span style="color:var(--muted);font-size:.84rem;margin-left:.4rem;">(<span id="share-count">{{ number_format($blog->shares_count) }}</span> paylaşım)</span>
                    </div>
                    <div class="share-buttons">
                        <a class="tool-btn js-share" target="_blank" rel="noopener" href="https://wa.me/?text={{ urlencode($blog->title.' - '.route('blogs.show', $blog->slug)) }}"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                        <a class="tool-btn js-share" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode(route('blogs.show', $blog->slug)) }}"><i class="bi bi-twitter-x"></i> X</a>
                        <a class="tool-btn js-share" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('blogs.show', $blog->slug)) }}"><i class="bi bi-linkedin"></i> LinkedIn</a>
                        <button type="button" class="tool-btn js-share" id="copy-link-btn"><i class="bi bi-link-45deg"></i> Bağlantıyı Kopyala</button>
                    </div>
                </div>
            </article>

            @include('blogs._comments')

            <a class="text-link" href="{{ route('blogs.index') }}" style="margin-top:1.5rem;">← Tüm rotalara dön</a>
        </div>
        @include('blogs._highlights-sidebar')
    </div>
</main>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    var articleEl = document.querySelector('article[data-blog-slug]');
    var bodyEl = document.getElementById('article-body');

    // #2: Yazı içi içindekiler tablosu (h2, h3 başlıklarından otomatik)
    if (bodyEl) {
        var headings = bodyEl.querySelectorAll('h2, h3');
        var tocBox = document.getElementById('article-toc');
        var tocList = document.getElementById('article-toc-list');
        if (headings.length >= 2 && tocBox && tocList) {
            headings.forEach(function (h, idx) {
                if (!h.id) h.id = 'bolum-' + (idx + 1);
                var li = document.createElement('li');
                if (h.tagName === 'H3') li.className = 'toc-h3';
                var a = document.createElement('a');
                a.href = '#' + h.id;
                a.textContent = h.textContent;
                li.appendChild(a);
                tocList.appendChild(li);
            });
            tocBox.style.display = 'block';
        }

        // #11: Kod bloklarında renklendirme ve "Kopyala" butonu
        bodyEl.querySelectorAll('pre').forEach(function (pre) {
            var code = pre.querySelector('code');
            if (code && window.hljs) window.hljs.highlightElement(code);
            var wrap = document.createElement('div');
            wrap.className = 'code-block-wrap';
            pre.parentNode.insertBefore(wrap, pre);
            wrap.appendChild(pre);
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'code-copy-btn';
            btn.textContent = 'Kopyala';
            btn.addEventListener('click', function () {
                navigator.clipboard.writeText(pre.innerText).then(function () {
                    btn.textContent = 'Kopyalandı ✓';
                    setTimeout(function () { btn.textContent = 'Kopyala'; }, 1800);
                });
            });
            wrap.appendChild(btn);
        });
    }

    // #3: Okuma ilerleme çubuğu & #7: Okuma geçmişi kaydetme
    var progressBar = document.getElementById('reading-progress');
    var slug = articleEl?.dataset.blogSlug;
    var title = articleEl?.dataset.blogTitle;
    var url = articleEl?.dataset.blogUrl;

    function updateProgress() {
        var docH = document.documentElement.scrollHeight - window.innerHeight;
        var pct = docH > 0 ? Math.min(100, Math.max(0, Math.round((window.scrollY / docH) * 100))) : 0;
        if (progressBar) progressBar.style.width = pct + '%';
        if (slug && pct >= 5) {
            try {
                var list = JSON.parse(localStorage.getItem('pusula-reading-history') || '[]');
                list = list.filter(function (x) { return x.slug !== slug; });
                list.unshift({ slug: slug, title: title, url: url, progress: pct, y: Math.round(window.scrollY) });
                localStorage.setItem('pusula-reading-history', JSON.stringify(list.slice(0, 8)));
            } catch (e) {}
        }
    }
    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();

    // #5: Yazı boyutu ayarı ve Odak/Okuma Modu
    var fontSize = parseInt(localStorage.getItem('pusula-font-size') || '17', 10);
    function applyFont() {
        if (bodyEl) bodyEl.style.setProperty('--article-font-size', fontSize + 'px');
        try { localStorage.setItem('pusula-font-size', String(fontSize)); } catch (e) {}
    }
    applyFont();
    document.getElementById('font-inc')?.addEventListener('click', function () { fontSize = Math.min(24, fontSize + 2); applyFont(); });
    document.getElementById('font-dec')?.addEventListener('click', function () { fontSize = Math.max(14, fontSize - 2); applyFont(); });
    document.getElementById('font-reset')?.addEventListener('click', function () { fontSize = 17; applyFont(); });

    var focusBtn = document.getElementById('focus-mode-btn');
    focusBtn?.addEventListener('click', function () {
        document.body.classList.toggle('reading-focus-mode');
        focusBtn.classList.toggle('is-active');
    });

    // #8: Yazıyı sesli dinleme (Web Speech API)
    var ttsBtn = document.getElementById('tts-btn');
    var speaking = false;
    ttsBtn?.addEventListener('click', function () {
        if (!('speechSynthesis' in window)) { alert('Tarayıcınız sesli okumayı desteklemiyor.'); return; }
        if (speaking) {
            window.speechSynthesis.cancel();
            speaking = false;
            ttsBtn.classList.remove('is-active');
            ttsBtn.innerHTML = '<i class="bi bi-volume-up"></i> Sesli Dinle';
            return;
        }
        var text = (title || '') + '. ' + (bodyEl?.innerText || '');
        var utter = new SpeechSynthesisUtterance(text);
        utter.lang = 'tr-TR';
        utter.rate = 1.0;
        utter.onend = function () {
            speaking = false;
            ttsBtn.classList.remove('is-active');
            ttsBtn.innerHTML = '<i class="bi bi-volume-up"></i> Sesli Dinle';
        };
        window.speechSynthesis.cancel();
        window.speechSynthesis.speak(utter);
        speaking = true;
        ttsBtn.classList.add('is-active');
        ttsBtn.innerHTML = '<i class="bi bi-stop-circle"></i> Durdur';
    });
    window.addEventListener('beforeunload', function () { if ('speechSynthesis' in window) window.speechSynthesis.cancel(); });

    // #10: PDF / Yazdır
    document.getElementById('print-pdf-btn')?.addEventListener('click', function () { window.print(); });

    // #6: Okuma listesi (yer imi) AJAX toggle
    var bmBtn = document.getElementById('bookmark-btn');
    bmBtn?.addEventListener('click', function () {
        fetch(bmBtn.dataset.url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                bmBtn.classList.toggle('is-active', !!data.saved);
                bmBtn.innerHTML = '<i class="bi ' + (data.saved ? 'bi-bookmark-check-fill' : 'bi-bookmark') + '"></i> <span>' + (data.saved ? 'Listemde' : 'Kaydet') + '</span>';
            });
    });

    // #53: Sosyal paylaşım sayacı + bağlantı kopyalama
    var shareBox = document.querySelector('.share-box[data-share-url]');
    var shareCountEl = document.getElementById('share-count');
    function bumpShare() {
        if (!shareBox) return;
        fetch(shareBox.dataset.shareUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        }).then(function (r) { return r.json(); }).then(function (d) {
            if (shareCountEl && typeof d.shares_count !== 'undefined') shareCountEl.textContent = d.shares_count;
        });
    }
    document.querySelectorAll('.js-share').forEach(function (el) {
        el.addEventListener('click', function () {
            if (el.id === 'copy-link-btn') {
                navigator.clipboard.writeText(window.location.href).then(function () {
                    el.innerHTML = '<i class="bi bi-check2"></i> Kopyalandı';
                    setTimeout(function () { el.innerHTML = '<i class="bi bi-link-45deg"></i> Bağlantıyı Kopyala'; }, 1800);
                });
            }
            bumpShare();
        });
    });
});
</script>
@endpush
