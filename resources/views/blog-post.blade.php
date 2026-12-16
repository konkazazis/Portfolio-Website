@extends('master')

@section('title', $post->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?? $post->content), 160))
@section('og_type', 'article')
@section('og_title', $post->title)
@section('canonical', route('posts.show', $post->slug))
@section('og_image', $post->coverUrl() ?? asset('images/og-default.jpg'))

@push('head')
    @vite(['resources/js/highlight.js', 'resources/js/mermaid.js'])
@endpush

@push('schema')
    <script type="application/ld+json">
    @php
        $ldContext = '@context';
        $ldType = '@type';
    @endphp
                {!! json_encode([
        $ldContext => 'https://schema.org',
        $ldType => 'BreadcrumbList',
        'itemListElement' => [
            [$ldType => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            [$ldType => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog')],
            [$ldType => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => route('posts.show', $post->slug)],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>

    <script type="application/ld+json">
    @php
        $ldContext = '@context';
        $ldType = '@type';
    @endphp
                {!! json_encode([
        $ldContext => 'https://schema.org',
        $ldType => 'BlogPosting',
        'headline' => $post->title,
        'description' => \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?? $post->content), 160),
        'url' => route('posts.show', $post->slug),
        'datePublished' => $post->published_at->toIso8601String(),
        'dateModified' => $post->updated_at->toIso8601String(),
        'author' => [
            $ldType => 'Person',
            'name' => 'Konstantinos Kazazis',
            'url' => route('about'),
        ],
        'publisher' => [
            $ldType => 'Person',
            'name' => 'Konstantinos Kazazis',
        ],
        'articleSection' => $post->category?->name,
        'wordCount' => str_word_count(strip_tags($post->content)),
        'image' => $post->coverUrl() ?? asset('images/og-default.jpg'),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
                </script>
@endpush

@section('content')
    @php
        $readingMinutes = max(1, (int) ceil(str_word_count(strip_tags($post->content)) / 200));
    @endphp

    <article class="bg-white">
        <header class="pt-16 pb-12 px-6 sm:px-8">
            <div class="max-w-6xl mx-auto">
                <a href="{{ route('blog') }}"
                   aria-label="Back to blog"
                   class="text-2xl text-stone-900 transition-transform hover:-translate-x-1 mb-10 inline-block">
                    &larr;
                </a>

                @if($post->category)
                    <a href="{{ route('blog', ['category' => $post->category->slug]) }}"
                       class="mb-6 inline-block rounded-[4px_10px_4px_12px] border-2 border-[#1C1B22] bg-[#FFE45C] px-3.5 py-1 text-xs font-semibold uppercase tracking-wide text-[#1C1B22] shadow-[3px_3px_0_#1C1B22] transition-transform hover:-translate-y-0.5 reveal">
                        {{ $post->category->name }}
                    </a>
                @endif

                <h1 class="font-serif text-4xl sm:text-5xl md:text-7xl font-bold text-stone-900 leading-tight max-w-5xl break-words reveal">
                    {{ $post->title }}
                </h1>

                @if($post->excerpt)
                    <p class="mt-6 text-xl text-stone-600 font-light leading-relaxed max-w-3xl reveal reveal-delay-1">
                        {!! $post->excerpt !!}
                    </p>
                @endif

                <dl class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6 border-y border-stone-200 py-8 reveal reveal-delay-2">
                    @if($post->user?->is_admin)
                        <div class="col-span-2 md:col-span-1">
                            <dt class="sr-only">Author</dt>
                            <dd class="flex items-center gap-3">
                                <img src="https://images.kazazis.dev/profile-pic.png" alt="Kostas"
                                     class="w-11 h-11 shrink-0 rounded-full object-cover object-top bg-white border-2 border-[#1C1B22]">
                                <span>
                                    <span class="block font-semibold text-stone-900 leading-tight">Konstantinos Kazazis</span>
                                    <a href="{{ route('about') }}" rel="author"
                                       class="text-xs text-stone-500 hover:text-stone-900 transition-colors">Software Developer</a>
                                    <x-social-links variant="byline" class="mt-2" />
                                </span>
                            </dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs uppercase tracking-[0.25em] text-stone-500">Published</dt>
                        <dd class="mt-2 font-semibold text-stone-900">
                            <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('M d, Y') }}</time>
                            @if($post->updated_at->gt($post->published_at))
                                <span class="block mt-1 text-xs font-normal text-stone-500">
                                    Updated <time datetime="{{ $post->updated_at->toIso8601String() }}">{{ $post->updated_at->format('M d, Y') }}</time>
                                </span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.25em] text-stone-500">Reading time</dt>
                        <dd class="mt-2 font-semibold text-stone-900">{{ $readingMinutes }} min</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.25em] text-stone-500">Share</dt>
                        <dd class="mt-2 flex items-center gap-1.5">
                            <a href="https://twitter.com/intent/tweet?url={{ rawurlencode(route('posts.show', $post->slug)) }}&text={{ rawurlencode($post->title) }}"
                               target="_blank" rel="noopener noreferrer" aria-label="Share on X"
                               class="w-7 h-7 grid place-items-center rounded-full border-2 border-[#1C1B22] bg-white text-[#1C1B22] shadow-[2px_2px_0_#1C1B22] transition-transform hover:-translate-y-0.5">
                                <i class="fa-brands fa-x-twitter text-xs"></i>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ rawurlencode(route('posts.show', $post->slug)) }}"
                               target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"
                               class="w-7 h-7 grid place-items-center rounded-full border-2 border-[#1C1B22] bg-white text-[#1C1B22] shadow-[2px_2px_0_#1C1B22] transition-transform hover:-translate-y-0.5">
                                <i class="fa-brands fa-linkedin-in text-xs"></i>
                            </a>
                            <button type="button" id="copy-post-link" aria-label="Copy link"
                                    class="w-7 h-7 grid place-items-center rounded-full border-2 border-[#1C1B22] bg-white text-[#1C1B22] shadow-[2px_2px_0_#1C1B22] transition-transform hover:-translate-y-0.5 cursor-pointer">
                                <i class="fa-solid fa-link text-xs"></i>
                            </button>
                        </dd>
                    </div>
                </dl>
            </div>
        </header>

        @if($post->coverUrl())
            <figure class="px-6 sm:px-8">
                <div class="max-w-6xl mx-auto">
                    <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}"
                         class="w-full rounded-[6px_18px_8px_22px] border-[3px] border-[#1C1B22] object-cover shadow-[6px_6px_0_#1C1B22]">
                </div>
            </figure>
        @endif

        <div class="pt-12 pb-24 px-6 sm:px-8">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-[1fr_3fr] gap-12 lg:gap-20">
                <div class="lg:sticky lg:top-36 self-start order-last lg:order-first">
                    <div class="rounded-[6px_18px_8px_22px] border-[3px] border-[#1C1B22] bg-[#8EE3C8] p-6 text-[#1C1B22] shadow-[6px_6px_0_#1C1B22]">
                        <p class="font-serif text-2xl leading-tight">Need a website?</p>
                        <p class="mt-2 text-sm leading-relaxed">I build custom sites for freelancers and small businesses, {{ $availability['total'] }} a month.</p>
                        <p class="mt-3 text-sm font-semibold">{{ $availability['summary'] }}.</p>
                        <a href="{{ route('contact') }}"
                           class="mt-4 inline-flex items-center gap-2 text-sm font-semibold border-b-2 border-[#1C1B22] pb-0.5 hover:gap-3 transition-all">
                            Start a project <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="prose prose-stone md:prose-lg max-w-[72ch] min-w-0 text-stone-700 leading-relaxed
                            prose-headings:text-stone-900 prose-a:text-stone-900 prose-a:decoration-[#FFE45C] prose-a:decoration-2 prose-a:underline-offset-4 hover:prose-a:decoration-4
                            prose-blockquote:border-l-brand prose-blockquote:font-light prose-img:rounded-xl">
                    {!! $post->content !!}
                </div>
            </div>
        </div>

        @if($related->isNotEmpty())
            <section class="border-t border-stone-200 px-6 sm:px-8" aria-label="Related articles">
                <div class="max-w-6xl mx-auto py-16">
                    <h2 class="text-xs uppercase tracking-[0.25em] text-stone-500">Related articles</h2>
                    <div class="mt-6 grid gap-6 md:grid-cols-3">
                        @foreach($related as $relatedPost)
                            <a href="{{ route('posts.show', $relatedPost->slug) }}"
                               class="group rounded-[6px_18px_8px_22px] border-[3px] border-[#1C1B22] bg-white p-5 shadow-[6px_6px_0_#1C1B22] transition-transform duration-300 hover:-translate-y-1">
                                <time datetime="{{ $relatedPost->published_at->toDateString() }}" class="text-xs uppercase tracking-[0.25em] text-stone-500">
                                    {{ $relatedPost->published_at->format('M d, Y') }}
                                </time>
                                <span class="mt-2 block font-serif text-xl font-bold text-stone-900 leading-snug break-words underline decoration-transparent decoration-4 underline-offset-4 transition-colors group-hover:decoration-[#FFE45C]">
                                    {{ $relatedPost->title }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($next)
            <nav class="border-t border-stone-200 px-6 sm:px-8" aria-label="Next article">
                <a href="{{ route('posts.show', $next->slug) }}" class="group block max-w-6xl mx-auto py-16">
                    <span class="text-xs uppercase tracking-[0.25em] text-stone-500">Next article</span>
                    <span class="mt-3 flex items-center justify-between gap-6 font-serif text-3xl md:text-5xl font-bold text-stone-900 break-words">
                        {{ $next->title }}
                        <span class="transition-transform duration-300 group-hover:translate-x-2" aria-hidden="true">&rarr;</span>
                    </span>
                </a>
            </nav>
        @endif
    </article>

    <x-cta />
@endsection

@push('scripts')
    <script>
        document.getElementById('copy-post-link')?.addEventListener('click', async (event) => {
            const button = event.currentTarget;
            try {
                await navigator.clipboard.writeText(window.location.href);
                button.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
                setTimeout(() => { button.innerHTML = '<i class="fa-solid fa-link text-xs"></i>'; }, 2000);
            } catch {
                window.prompt('Copy the link:', window.location.href);
            }
        });
    </script>
@endpush
