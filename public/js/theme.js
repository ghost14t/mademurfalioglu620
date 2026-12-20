/* Pusula Gezi · Tema Seçici (#4), Sonsuz Kaydırma (#17), Canlı Arama (#12), KVKK (#46), Okuma Geçmişi (#7), Web Push */
(function () {
    var storageKey = 'pusula-gezi-theme';
    var themes = ['light', 'dark', 'sepia'];
    var labels = {
        light: { icon: '☀', text: 'Açık tema', nextLabel: 'Koyu temaya geç' },
        dark:  { icon: '☾', text: 'Koyu tema', nextLabel: 'Sepya okuma temasına geç' },
        sepia: { icon: '📖', text: 'Sepya tema', nextLabel: 'Açık temaya geç' }
    };
    var root = document.documentElement;
    var preferred = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    var initial = preferred;

    try {
        var stored = window.localStorage.getItem(storageKey);
        if (themes.indexOf(stored) !== -1) initial = stored;
    } catch (e) {}

    root.setAttribute('data-theme', initial);

    document.addEventListener('DOMContentLoaded', function () {
        // 1) Tema seçici (Açık / Koyu / Sepya)
        var btn = document.querySelector('.theme-toggle');
        if (btn) {
            var icon = btn.querySelector('.theme-toggle-icon');
            var text = btn.querySelector('.theme-toggle-text');
            function syncBtn(t) {
                var info = labels[t] || labels.light;
                btn.setAttribute('aria-label', info.nextLabel);
                btn.setAttribute('title', info.nextLabel);
                if (icon) icon.textContent = info.icon;
                if (text) text.textContent = info.text;
            }
            syncBtn(root.getAttribute('data-theme'));
            btn.addEventListener('click', function () {
                var cur = root.getAttribute('data-theme') || 'light';
                var next = themes[(themes.indexOf(cur) + 1) % themes.length];
                root.setAttribute('data-theme', next);
                syncBtn(next);
                try { window.localStorage.setItem(storageKey, next); } catch (e) {}
            });
        }

        // 2) Canlı arama önerileri (#12)
        var searchInput = document.getElementById('live-search-input');
        var dropdown = document.getElementById('live-search-dropdown');
        if (searchInput && dropdown) {
            var timer = null;
            searchInput.addEventListener('input', function () {
                clearTimeout(timer);
                var q = searchInput.value.trim();
                if (q.length < 2) {
                    dropdown.classList.remove('is-open');
                    dropdown.innerHTML = '';
                    return;
                }
                timer = setTimeout(function () {
                    fetch(searchInput.dataset.suggestUrl + '?q=' + encodeURIComponent(q), {
                        headers: { 'Accept': 'application/json' }
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            if (!data.items || !data.items.length) {
                                dropdown.innerHTML = '<div style="padding:.7rem .9rem;font-size:.84rem;color:var(--muted);">Eşleşen rota bulunamadı.</div>';
                            } else {
                                dropdown.innerHTML = data.items.map(function (item) {
                                    var meta = [item.destination, item.reading_time + ' dk okuma'].filter(Boolean).join(' · ');
                                    return '<a href="' + item.url + '"><strong>' + item.title + '</strong><small>' + meta + '</small></a>';
                                }).join('');
                            }
                            dropdown.classList.add('is-open');
                        })
                        .catch(function () { dropdown.classList.remove('is-open'); });
                }, 220);
            });
            document.addEventListener('click', function (e) {
                if (!e.target.closest('.nav-search')) dropdown.classList.remove('is-open');
            });
        }

        // 3) KVKK Çerez onay bandı (#46)
        var kvkkBanner = document.getElementById('kvkk-banner');
        var kvkkAccept = document.getElementById('kvkk-accept');
        if (kvkkBanner && kvkkAccept) {
            try {
                if (!window.localStorage.getItem('pusula-kvkk-ok')) {
                    kvkkBanner.classList.add('is-visible');
                }
            } catch (e) {}
            kvkkAccept.addEventListener('click', function () {
                try { window.localStorage.setItem('pusula-kvkk-ok', '1'); } catch (e) {}
                kvkkBanner.classList.remove('is-visible');
            });
        }

        // 4) Kaldığın yerden devam et (#7)
        var resumeBar = document.getElementById('resume-reading-bar');
        if (resumeBar) {
            try {
                var history = JSON.parse(window.localStorage.getItem('pusula-reading-history') || '[]');
                if (history.length > 0) {
                    var last = history[0];
                    resumeBar.innerHTML =
                        '<div><strong><i class="bi bi-clock-history"></i> Kaldığın yerden devam et:</strong> ' +
                        last.title + ' <span style="color:var(--muted);">(%' + last.progress + ' okundu)</span></div>' +
                        '<a class="button button-teal" style="padding:.45rem 1rem;font-size:.82rem;" href="' + last.url + '">Okumaya devam et →</a>';
                    resumeBar.classList.add('is-visible');
                }
            } catch (e) {}
        }

        // 5) Tarayıcı Push Bildirimi İzni + Masaüstü Bildirimi
        var pushBtn = document.getElementById('enable-push-btn');
        if (pushBtn && 'Notification' in window) {
            function syncPushBtn() {
                if (Notification.permission === 'granted') {
                    pushBtn.innerHTML = '<i class="bi bi-bell-fill"></i> Bildirimler açık';
                    pushBtn.title = 'Tarayıcı bildirimleri etkin';
                }
            }
            syncPushBtn();
            pushBtn.addEventListener('click', function () {
                Notification.requestPermission().then(function (perm) {
                    syncPushBtn();
                    if (perm === 'granted') {
                        new Notification('Pusula Gezi', {
                            body: 'Tarayıcı bildirimleri açıldı! Yeni gezi rotaları yayınlandığında haber vereceğiz.',
                            icon: '/images/pusula-logo.svg'
                        });
                    }
                });
            });

            // Aktif web duyuru bandı varsa ve daha önce tarayıcı bildirimi gösterilmediyse göster
            var notice = document.querySelector('.web-notice-banner[data-banner-id]');
            if (notice && Notification.permission === 'granted') {
                var bid = 'pusula-pushed-' + notice.dataset.bannerId;
                try {
                    if (!window.localStorage.getItem(bid)) {
                        var t = notice.querySelector('strong')?.textContent || 'Pusula Gezi Duyuru';
                        var m = notice.querySelector('span')?.textContent || '';
                        new Notification(t, { body: m, icon: '/images/pusula-logo.svg' });
                        window.localStorage.setItem(bid, '1');
                    }
                } catch (e) {}
            }
        }
    });
}());

// 6) Sonsuz kaydırma (#17)
document.addEventListener('DOMContentLoaded', function () {
    var loadMore = document.querySelector('[data-infinite-scroll]');
    var blogList = document.querySelector('.blog-list');
    if (!loadMore || !blogList) return;

    var link = loadMore.querySelector('a');
    var status = loadMore.querySelector('.blog-loading');
    var loading = false;

    function fetchNextPage() {
        if (loading || !loadMore.dataset.nextUrl) return;
        loading = true;
        loadMore.classList.add('is-loading');

        fetch(loadMore.dataset.nextUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
            .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
            .then(function (data) {
                blogList.insertAdjacentHTML('beforeend', data.html);
                loadMore.dataset.nextUrl = data.next_page_url || '';
                if (data.next_page_url) {
                    link.href = data.next_page_url;
                } else {
                    loadMore.remove();
                }
            })
            .catch(function () {
                if (status) status.textContent = 'Yükleme başarısız. Tekrar denemek için tıkla.';
            })
            .finally(function () {
                loading = false;
                if (document.body.contains(loadMore)) loadMore.classList.remove('is-loading');
            });
    }

    link.addEventListener('click', function (e) { e.preventDefault(); fetchNextPage(); });
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) fetchNextPage();
        }, { rootMargin: '400px 0px' }).observe(loadMore);
    }
});

// 7) İnce Editoryal Hareket Sistemi: İncelen Navbar, Scroll Reveal, Count-Up Sayaç, Hafif Parallax
document.addEventListener('DOMContentLoaded', function () {
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // İncelen üst menü
    var nav = document.querySelector('.site-nav');
    if (nav) {
        function onScrollNav() {
            nav.classList.toggle('is-scrolled', window.scrollY > 36);
        }
        window.addEventListener('scroll', onScrollNav, { passive: true });
        onScrollNav();
    }

    // Scroll Reveal & Clip-Path Görsel Açılışı
    var reveals = document.querySelectorAll('[data-reveal], [data-reveal-img]');
    if (reveals.length) {
        if (reducedMotion || !('IntersectionObserver' in window)) {
            reveals.forEach(function (el) { el.classList.add('is-revealed'); });
        } else {
            var revObs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        revObs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            reveals.forEach(function (el) { revObs.observe(el); });
        }
    }

    // Akıcı Sayı Sayacı (Count-Up)
    var counters = document.querySelectorAll('[data-count-up]');
    if (counters.length && !reducedMotion && 'IntersectionObserver' in window) {
        var countObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                var target = parseInt(el.dataset.countUp || '0', 10);
                if (!target || target <= 0) { countObs.unobserve(el); return; }
                var start = performance.now();
                var duration = 1100;
                function tick(now) {
                    var progress = Math.min(1, (now - start) / duration);
                    var eased = 1 - Math.pow(1 - progress, 4);
                    el.textContent = Math.round(target * eased).toLocaleString('tr-TR');
                    if (progress < 1) requestAnimationFrame(tick);
                }
                requestAnimationFrame(tick);
                countObs.unobserve(el);
            });
        }, { threshold: 0.4 });
        counters.forEach(function (c) { countObs.observe(c); });
    }

    // 3D Scroll-Driven Cinema Frame (Apple ürün vitrini perspektif açılışı)
    var cinema = document.querySelector('[data-cinema-scroll]');
    if (cinema && !reducedMotion) {
        function updateCinema() {
            var rect = cinema.getBoundingClientRect();
            var vh = window.innerHeight || 800;
            var progress = Math.min(1, Math.max(0, (vh - rect.top) / (vh * 0.72)));
            var rotX = (1 - progress) * 8;
            var scale = 0.94 + progress * 0.06;
            cinema.style.transform = 'rotateX(' + rotX.toFixed(2) + 'deg) scale(' + scale.toFixed(4) + ')';
        }
        window.addEventListener('scroll', updateCinema, { passive: true });
        updateCinema();
    }

    // 3D Perspective Tilt + Cursor Spotlight Glow on Cards
    if (!reducedMotion && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
        document.querySelectorAll('[data-tilt-card]').forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                var r = card.getBoundingClientRect();
                var x = e.clientX - r.left;
                var y = e.clientY - r.top;
                card.style.setProperty('--mx', x + 'px');
                card.style.setProperty('--my', y + 'px');
                var rx = ((y / r.height) - 0.5) * -5;
                var ry = ((x / r.width) - 0.5) * 5;
                card.style.transform = 'perspective(1000px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(-4px)';
            });
            card.addEventListener('mouseleave', function () {
                card.style.transform = '';
            });
        });

        // Magnetic Pill Buttons
        document.querySelectorAll('[data-magnetic]').forEach(function (btn) {
            btn.addEventListener('mousemove', function (e) {
                var r = btn.getBoundingClientRect();
                var dx = (e.clientX - (r.left + r.width / 2)) * 0.14;
                var dy = (e.clientY - (r.top + r.height / 2)) * 0.14;
                btn.style.transform = 'translate(' + dx.toFixed(1) + 'px, ' + dy.toFixed(1) + 'px)';
            });
            btn.addEventListener('mouseleave', function () {
                btn.style.transform = '';
            });
        });
    }
});
