<aside class="blog-sidebar blog-sidebar-highlights" aria-label="Öne çıkan yazılar">
    {{-- Ek özellik #15: Trend yazılar (son 7 gün) --}}
    <section class="sidebar-panel">
        <h2><i class="bi bi-fire"></i> Trend Rotalar (7 Gün)</h2>
        <ol class="sidebar-posts">
            @forelse ($trendingBlogs ?? [] as $trendBlog)
                <li>
                    <a href="{{ route('blogs.show', $trendBlog->slug) }}">{{ $trendBlog->title }}</a>
                    <span>
                        @if(isset($trendBlog->recent_visits))
                            {{ number_format($trendBlog->recent_visits) }} son 7 gün ziyareti
                        @else
                            {{ number_format($trendBlog->views_count) }} okunma
                        @endif
                    </span>
                </li>
            @empty
                <li class="sidebar-empty">Henüz trend yazı yok.</li>
            @endforelse
        </ol>
    </section>

    <section class="sidebar-panel">
        <h2><i class="bi bi-graph-up-arrow"></i> En Çok Okunanlar</h2>
        <ol class="sidebar-posts">
            @forelse ($mostReadBlogs as $popularBlog)
                <li>
                    <a href="{{ route('blogs.show', $popularBlog->slug) }}">{{ $popularBlog->title }}</a>
                    <span>{{ number_format($popularBlog->views_count) }} okunma · {{ $popularBlog->reading_time }} dk</span>
                </li>
            @empty
                <li class="sidebar-empty">Henüz yazı yok.</li>
            @endforelse
        </ol>
    </section>

    <section class="sidebar-panel">
        <h2><i class="bi bi-clock-history"></i> Son Yayınlananlar</h2>
        <ul class="sidebar-posts">
            @forelse ($latestBlogs as $latestBlog)
                <li>
                    <a href="{{ route('blogs.show', $latestBlog->slug) }}">{{ $latestBlog->title }}</a>
                    <span>{{ optional($latestBlog->published_at ?? $latestBlog->created_at)->format('d.m.Y') }}</span>
                </li>
            @empty
                <li class="sidebar-empty">Henüz yazı yok.</li>
            @endforelse
        </ul>
    </section>
</aside>
