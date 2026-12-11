<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>Kazazis — Blog</title>
    <link>{{ route('blog') }}</link>
    <atom:link href="{{ route('feed') }}" rel="self" type="application/rss+xml" />
    <description>Notes on code, design and the web by Kostas Kazazis, a web developer in Düsseldorf.</description>
    <language>en</language>
    <lastBuildDate>{{ ($posts->first()?->published_at ?? now())->toRssString() }}</lastBuildDate>
    @foreach($posts as $post)
    <item>
        <title>{{ $post->title }}</title>
        <link>{{ route('posts.show', $post->slug) }}</link>
        <guid isPermaLink="true">{{ route('posts.show', $post->slug) }}</guid>
        <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
        @if($post->category)
        <category>{{ $post->category->name }}</category>
        @endif
        <description>{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?? $post->content), 300) }}</description>
    </item>
    @endforeach
</channel>
</rss>
