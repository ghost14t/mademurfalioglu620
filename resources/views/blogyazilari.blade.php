@extends('layouts.master')
@section('title', 'Gezi Rotaları')
@section('canonical_url', request()->url())
@if (request()->filled('kategori') || request()->filled('etiket') || request()->filled('q') || request()->filled('yil'))
    @section('meta_robots', 'noindex,follow')
@endif
@section('content')
<main id="main-content" class="wrap interior-page blog-page">
    <div class="blog-layout">
        @include('blogs._filters-sidebar')
        <div class="blog-main-column">
            <div id="resume-reading-bar" class="resume-reading-bar"></div>
            <header class="page-intro">
                <span class="eyebrow">PUSULA GEZİ ARŞİVİ</span>
                <h1>Her yolculuk yeni bir <span>hikâye.</span></h1>
                <p>Şehir rehberleri, bütçe dostu rotalar, kamp notları ve yerel lezzet durakları.</p>
                @if (request()->filled('kategori') || request()->filled('etiket') || request()->filled('q') || request()->filled('yil'))
                    <p class="blog-filter-info">
                        Aktif filtre:
                        @if (request()->filled('q')) Arama: <strong>"{{ request('q') }}"</strong> @endif
                        @if (request()->filled('kategori')) Kategori: <strong>{{ request('kategori') }}</strong> @endif
                        @if (request()->filled('etiket')) Etiket: <strong>#{{ request('etiket') }}</strong> @endif
                        @if (request()->filled('yil')) Arşiv: <strong>{{ request('ay') ? request('ay').'/' : '' }}{{ request('yil') }}</strong> @endif
                        <a href="{{ route('blogs.index') }}">Filtreyi temizle ×</a>
                    </p>
                @endif
            </header>

            <section class="blog-list" aria-label="Gezi yazıları">
                @include('blogs._list-items', ['blogs' => $blogs])
                @if ($blogs->isEmpty())
                    <div class="content-card">Bu filtreyle eşleşen gezi yazısı bulunamadı.</div>
                @endif
            </section>

            @if ($blogs->hasMorePages())
                <div class="blog-load-more" data-infinite-scroll data-next-url="{{ $blogs->nextPageUrl() }}">
                    <a href="{{ $blogs->nextPageUrl() }}">Daha fazla rota yükle</a>
                    <span class="blog-loading" role="status" aria-live="polite">Rotalar yükleniyor…</span>
                </div>
            @endif
            <noscript>{{ $blogs->links('pagination.blog') }}</noscript>
            <div class="blog-endnote"><span class="note-line"></span><span>İyi yolculuklar dileriz.</span><span class="note-line"></span></div>
        </div>
        @include('blogs._highlights-sidebar')
    </div>
</main>
@endsection
