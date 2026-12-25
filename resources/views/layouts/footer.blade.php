        <footer class="site-footer">
            <div class="footer-inner">
                <div>
                    <a class="brand" href="{{ url('/') }}">
                        <img class="brand-logo-svg" src="{{ asset('images/pusula-logo.svg') }}" alt="{{ $siteSettings->site_name }}">
                        <span class="brand-title">{{ $siteSettings->site_name }}<span class="brand-dot">.</span></span>
                    </a>
                    <p style="margin:.4rem 0 0;color:var(--muted);font-size:.88rem;">{{ $siteSettings->tagline ?: 'Şehirler, rotalar ve keşif notları.' }}</p>
                </div>
                <div class="footer-links">
                    <a href="{{ route('blogs.index') }}">Tüm Rotalar</a>
                    <a href="{{ route('topic-suggestions.create') }}">Konu Öner</a>
                    <a href="{{ route('rss') }}"><i class="bi bi-rss"></i> RSS</a>
                    <a href="{{ route('api.docs') }}"><i class="bi bi-code-slash"></i> REST API</a>
                    <a href="{{ route('kvkk') }}">KVKK Aydınlatma</a>
                </div>
                <span class="footer-copy">© {{ date('Y') }} {{ $siteSettings->site_name }} · M. Adem Urfalıoğlu</span>
            </div>
        </footer>

        {{-- Yüzen "Yukarı Çık" Dairesel İlerleme Butonu --}}
        <button id="back-to-top" class="back-to-top" type="button" aria-label="Yukarı çık" title="Yukarı çık">
            <svg viewBox="0 0 46 46" aria-hidden="true"><circle cx="23" cy="23" r="20" stroke-dasharray="125.66" stroke-dashoffset="125.66"></circle></svg>
            <i class="bi bi-arrow-up"></i>
        </button>

        {{-- Ek özellik #46: KVKK Çerez Onay Bandı --}}
        <div id="kvkk-banner" class="kvkk-banner" role="dialog" aria-label="Çerez ve KVKK bilgilendirmesi">
            <span>
                <i class="bi bi-shield-check"></i>
                Bu sitede oturum yönetimi ve okuma tercihleriniz (tema, yazı boyutu) için zorunlu çerezler kullanılır.
                Detaylar için <a href="{{ route('kvkk') }}">KVKK Aydınlatma Metni</a>’ni inceleyebilirsiniz.
            </span>
            <button id="kvkk-accept" type="button" class="button button-primary" style="padding:.48rem 1.1rem;font-size:.82rem;">Anladım, kabul et</button>
        </div>
        @stack('scripts')
    </body>
</html>
