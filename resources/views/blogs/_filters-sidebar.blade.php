<aside class="blog-sidebar blog-sidebar-filters" aria-label="Blog filtreleri">
    <section class="sidebar-panel">
        <h2><i class="bi bi-folder2-open"></i> Kategoriler</h2>
        <ul class="sidebar-links">
            @forelse ($categories as $category)
                <li><a href="{{ route('blogs.index', ['kategori' => $category->slug]) }}">{{ $category->name }}</a></li>
            @empty
                <li class="sidebar-empty">Henüz kategori yok.</li>
            @endforelse
        </ul>
    </section>

    {{-- Ek özellik #13: Etiket bulutu --}}
    <section class="sidebar-panel">
        <h2><i class="bi bi-tags"></i> Etiket Bulutu</h2>
        <div class="tag-cloud">
            @forelse ($tagCloud ?? [] as $item)
                <a class="tag-weight-{{ $item['weight'] }}" href="{{ route('blogs.index', ['etiket' => $item['name']]) }}">
                    #{{ $item['name'] }} <small>({{ $item['count'] }})</small>
                </a>
            @empty
                <span class="sidebar-empty">Henüz etiket yok.</span>
            @endforelse
        </div>
    </section>

    {{-- Ek özellik #14: Yıl / Ay Arşivi --}}
    <section class="sidebar-panel">
        <h2><i class="bi bi-calendar3"></i> Arşiv</h2>
        <ul class="sidebar-links">
            @forelse ($archives ?? [] as $arch)
                <li>
                    <a href="{{ route('blogs.index', ['yil' => $arch['year'], 'ay' => $arch['month']]) }}">
                        <span>{{ $arch['label'] }}</span>
                        <small style="color:var(--muted);">({{ $arch['count'] }})</small>
                    </a>
                </li>
            @empty
                <li class="sidebar-empty">Arşiv kaydı yok.</li>
            @endforelse
        </ul>
    </section>
</aside>
