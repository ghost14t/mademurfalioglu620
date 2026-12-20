<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title') · {{ $siteSettings->site_name ?? 'Pusula Gezi' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/pusula-logo.svg') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
<main class="auth-shell">
    <aside class="auth-visual">
        <a class="auth-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/pusula-logo.svg') }}" alt="{{ $siteSettings->site_name ?? 'Pusula Gezi' }}">
            <span>{{ $siteSettings->site_name ?? 'Pusula Gezi' }}<em>.</em></span>
        </a>
        <div class="auth-visual-copy">
            <span class="eyebrow" style="color:#ffd6c4;"><i class="bi bi-compass"></i> KEŞİF TOPLULUĞU</span>
            <h1>Yolculuğun yeni <span>durağına</span> hoş geldin.</h1>
            <p>Sevdiğin gezi rehberlerini okuma listene kaydet, yorumlarla deneyimlerini paylaş ve yeni rotalar öner.</p>
            <div class="auth-perks">
                <span><i class="bi bi-bookmark-heart"></i> Kişisel Okuma Listesi</span>
                <span><i class="bi bi-chat-dots"></i> Topluluk Yorumları</span>
                <span><i class="bi bi-bell"></i> Anlık Rota Bildirimleri</span>
            </div>
        </div>
        <div class="auth-visual-foot">© {{ date('Y') }} {{ $siteSettings->site_name ?? 'Pusula Gezi' }} · M. Adem Urfalıoğlu</div>
    </aside>

    <section class="auth-panel">
        <div class="auth-card">
            @yield('content')
            <div class="auth-back">
                <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i> {{ $siteSettings->site_name ?? 'Pusula Gezi' }} anasayfasına dön</a>
            </div>
        </div>
    </section>
</main>
<script>
document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
        const input = document.getElementById(button.dataset.target);
        const icon = button.querySelector('.bi');
        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(showPassword));
        icon.classList.toggle('bi-eye', !showPassword);
        icon.classList.toggle('bi-eye-slash', showPassword);
    });
});
</script>
</body>
</html>
