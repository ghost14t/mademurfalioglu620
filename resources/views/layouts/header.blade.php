<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="description" content="@yield('meta_description', $siteSettings->meta_description ?: $siteSettings->site_description ?: 'Pusula Gezi: şehirler, rotalar ve keşif notları.')" />
        <meta name="robots" content="@yield('meta_robots', 'index,follow,max-image-preview:large')" />
        <meta name="color-scheme" content="light dark" />
        <link rel="canonical" href="@yield('canonical_url', url()->current())" />
        <link rel="alternate" type="application/rss+xml" title="{{ $siteSettings->site_name }} RSS" href="{{ route('rss') }}" />
        <meta property="og:locale" content="tr_TR" />
        <meta name="keywords" content="{{ $siteSettings->meta_keywords }}" />
        @if($siteSettings->geo_locality)<meta name="geo.placename" content="{{ $siteSettings->geo_locality }}" />@endif
        @if($siteSettings->geo_region)<meta name="geo.region" content="{{ $siteSettings->geo_country }}-{{ $siteSettings->geo_region }}" />@endif
        @if($siteSettings->geo_latitude && $siteSettings->geo_longitude)<meta name="geo.position" content="{{ $siteSettings->geo_latitude }};{{ $siteSettings->geo_longitude }}" /><meta name="ICBM" content="{{ $siteSettings->geo_latitude }}, {{ $siteSettings->geo_longitude }}" />@endif
        <meta property="og:site_name" content="{{ $siteSettings->site_name }}" />
        <meta property="og:type" content="@yield('og_type', 'website')" />
        <meta property="og:title" content="@yield('meta_title', trim($__env->yieldContent('title', $siteSettings->site_name)) . ' · ' . $siteSettings->site_name)" />
        <meta property="og:description" content="@yield('meta_description', $siteSettings->meta_description ?: $siteSettings->site_description ?: 'Pusula Gezi: şehirler, rotalar ve keşif notları.')" />
        <meta property="og:url" content="@yield('canonical_url', url()->current())" />
        @if($siteSettings->og_image_path)<meta property="og:image" content="{{ Storage::disk('public')->url($siteSettings->og_image_path) }}" />@elseif($siteSettings->logo_path)<meta property="og:image" content="{{ Storage::disk('public')->url($siteSettings->logo_path) }}" />@elseif($__env->hasSection('og_image'))<meta property="og:image" content="@yield('og_image')" />@endif
        <meta name="twitter:card" content="@hasSection('og_image')summary_large_image @else summary @endif" />
        <meta name="twitter:title" content="@yield('meta_title', trim($__env->yieldContent('title', $siteSettings->site_name)) . ' · ' . $siteSettings->site_name)" />
        <meta name="twitter:description" content="@yield('meta_description', $siteSettings->site_description ?: 'Pusula Gezi: şehirler, rotalar ve keşif notları.')" />
        @hasSection('og_image')<meta name="twitter:image" content="@yield('og_image')" />@endif
        @hasSection('article_published')<meta property="article:published_time" content="@yield('article_published')" /><meta property="article:modified_time" content="@yield('article_modified')" />@endif
        <title>@yield('meta_title', trim($__env->yieldContent('title', $siteSettings->site_name)) . ' · ' . $siteSettings->site_name)</title>
        @stack('structured_data')
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/pusula-logo.svg') }}" />
        <link rel="manifest" href="{{ asset('manifest.json') }}" />
        <meta name="theme-color" content="#0071e3" />
        <script src="{{ asset('js/theme.js') }}"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
        <link href="{{ asset('css/site.css') }}" rel="stylesheet" />
        @stack('styles')
    </head>
    <body>
        <a class="skip-link" href="#main-content">İçeriğe geç</a>
        @if(auth()->check() && session()->has('impersonator_id'))
            <div class="impersonation-banner" role="status">
                <span>Şu anda <strong>{{ auth()->user()->name }}</strong> hesabını yönetici olarak görüntülüyorsunuz.</span>
                <form method="post" action="{{ route('impersonation.stop') }}">@csrf<button type="submit">Yönetici hesabına dön</button></form>
            </div>
        @endif
        @if($webBanner && request()->cookie('web_banner_dismissed') !== (string) $webBanner->id)
            <div class="web-notice-banner" data-banner-id="{{ $webBanner->id }}" role="status">
                <i class="bi {{ $webBanner->icon }}" aria-hidden="true"></i>
                <strong>{{ $webBanner->title }}</strong>
                <span>{{ $webBanner->message }}</span>
                @if($webBanner->url)<a href="{{ $webBanner->url }}" data-dismiss-web-banner>{{ $webBanner->url === '/' ? 'Aç' : 'Detayları gör' }}</a>@endif
                <button type="button" class="web-notice-dismiss" aria-label="Bildirimi kapat" data-dismiss-web-banner>×</button>
            </div>
            <script>
                document.querySelectorAll('[data-dismiss-web-banner]').forEach(function (el) {
                    el.addEventListener('click', function () {
                        document.cookie = 'web_banner_dismissed={{ $webBanner->id }}; max-age=31536000; path=/; samesite=lax';
                    });
                });
                document.querySelector('.web-notice-dismiss')?.addEventListener('click', function () {
                    document.querySelector('.web-notice-banner')?.remove();
                });
            </script>
        @endif
        <nav class="site-nav" aria-label="Ana menü">
            <div class="nav-inner">
                <a class="brand" href="{{ url('/') }}">
                    @if($siteSettings->logo_path)
                        <img src="{{ Storage::disk('public')->url($siteSettings->logo_path) }}" alt="{{ $siteSettings->site_name }}" style="max-height:40px;max-width:150px">
                    @else
                        <img class="brand-logo-svg" src="{{ asset('images/pusula-logo.svg') }}" alt="{{ $siteSettings->site_name }}">
                    @endif
                    <span class="brand-title">{{ $siteSettings->site_name }}<span class="brand-dot">.</span></span>
                </a>

                <div class="nav-links">
                    <a class="{{ request()->is('/') ? 'is-active' : '' }}" href="{{ url('/') }}">Anasayfa</a>
                    <a class="{{ request()->is('blog-yazilarim') ? 'is-active' : '' }}" href="{{ route('blogs.index') }}">Rotalar</a>
                    <a class="{{ request()->is('konu-oner') ? 'is-active' : '' }}" href="{{ route('topic-suggestions.create') }}">Konu Öner</a>
                    <a class="{{ request()->is('hakkimda') ? 'is-active' : '' }}" href="{{ url('hakkimda') }}">Hakkımda</a>
                    <a class="{{ request()->is('iletisim') ? 'is-active' : '' }}" href="{{ url('iletisim') }}">İletişim</a>
                </div>

                {{-- Ek özellik #12: Canlı arama kutusu --}}
                <form class="nav-search" action="{{ route('blogs.index') }}" method="get" role="search">
                    <i class="bi bi-search search-icon" aria-hidden="true"></i>
                    <input id="live-search-input" type="search" name="q" value="{{ request('q') }}" placeholder="Şehir veya rota ara..." autocomplete="off" data-suggest-url="{{ route('blogs.search-suggestions') }}" aria-label="Rota ara">
                    <div id="live-search-dropdown" class="search-dropdown" role="listbox"></div>
                </form>

                <div class="nav-actions">
                    <button class="theme-toggle" type="button" aria-label="Tema değiştir"><span class="theme-toggle-icon" aria-hidden="true">☀</span><span class="theme-toggle-text">Tema</span></button>
                    <button id="enable-push-btn" class="pill-btn" type="button" title="Tarayıcı bildirimlerini aç"><i class="bi bi-bell"></i></button>
                    @auth
                        @php($unreadNotificationCount = auth()->user()->unreadNotifications()->count())
                        <details class="site-user-menu">
                            <summary class="theme-toggle" aria-label="Kullanıcı menüsü">
                                <span>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}</span>
                                @if($unreadNotificationCount > 0)<span class="user-notification-badge">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>@endif
                                <span aria-hidden="true">⌄</span>
                            </summary>
                            <div class="site-user-dropdown">
                                @if(in_array(auth()->user()->role, ['yönetici', 'editör'], true))
                                    <a href="{{ route('admin.dashboard') }}"><span><i class="bi bi-speedometer2 me-1"></i> Yönetim Paneli</span></a>
                                @endif
                                <a href="{{ route('reading-list.index') }}"><span><i class="bi bi-bookmark-heart me-1"></i> Okuma Listem</span></a>
                                <a href="{{ route('profile.mine') }}"><span><i class="bi bi-person me-1"></i> Profilim</span></a>
                                <a href="{{ route('notifications.index') }}"><span><i class="bi bi-bell me-1"></i> Bildirimler</span> @if($unreadNotificationCount > 0)<span class="notification-count">{{ $unreadNotificationCount }}</span>@endif</a>
                                <form action="{{ route('logout') }}" method="post">@csrf<button type="submit"><i class="bi bi-box-arrow-right me-1"></i> Oturumu kapat</button></form>
                            </div>
                        </details>
                    @else
                        <a class="pill-btn" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Giriş</a>
                    @endauth
                </div>
            </div>
        </nav>
