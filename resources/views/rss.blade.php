{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>{{ $settings->site_name }}</title>
    <link>{{ url('/') }}</link>
    <description>{{ $settings->site_description ?: $settings->tagline }}</description>
    <language>tr-TR</language>
    <atom:link href="{{ route('rss') }}" rel="self" type="application/rss+xml" />
    <lastBuildDate>{{ now()->toRfc2822String() }}</lastBuildDate>
    @foreach ($blogs as $blog)
    <item>
        <title><![CDATA[{{ $blog->title }}]]></title>
        <link>{{ route('blogs.show', $blog->slug) }}</link>
        <guid isPermaLink="true">{{ route('blogs.show', $blog->slug) }}</guid>
        <description><![CDATA[{{ $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 220) }}]]></description>
        <pubDate>{{ optional($blog->published_at ?? $blog->created_at)->toRfc2822String() }}</pubDate>
        @foreach($blog->categories as $category)
        <category><![CDATA[{{ $category->name }}]]></category>
        @endforeach
    </item>
    @endforeach
</channel>
</rss>
