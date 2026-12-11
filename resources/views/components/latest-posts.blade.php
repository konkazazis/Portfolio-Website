@props(['posts'])

@if($posts->isNotEmpty())
    <section class="py-24 px-6 sm:px-8 bg-white border-t border-stone-200" aria-label="Latest articles">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-stone-900">Latest articles</h2>
                <a href="{{ route('blog') }}"
                   class="inline-flex items-center gap-2 font-semibold text-sm text-stone-900 border-b-2 border-[#1C1B22] pb-0.5 hover:gap-3 transition-all">
                    All articles <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="mt-12 grid gap-8 md:grid-cols-3">
                @foreach($posts as $post)
                    <article class="group reveal">
                        <a href="{{ route('posts.show', $post->slug) }}"
                           class="flex h-full flex-col rounded-[6px_18px_8px_22px] border-[3px] border-[#1C1B22] bg-white p-6 shadow-[6px_6px_0_#1C1B22] transition-transform duration-300 group-hover:-translate-y-1">
                            <div class="text-xs uppercase tracking-[0.25em] text-stone-500">
                                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M d, Y') }}</time>
                                @if($post->category)
                                    <span aria-hidden="true"> · </span>
                                    <span class="text-stone-700">{{ $post->category->name }}</span>
                                @endif
                            </div>
                            <h3 class="mt-3 font-serif text-2xl font-bold text-stone-900 leading-tight break-words underline decoration-transparent decoration-4 underline-offset-[6px] transition-colors group-hover:decoration-[#FFE45C]">
                                {{ $post->title }}
                            </h3>
                            <p class="mt-3 flex-1 text-stone-600 font-light leading-relaxed">
                                {!! $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 120) !!}
                            </p>
                            <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-stone-900 border-b-2 border-[#1C1B22] pb-0.5 transition-all group-hover:gap-3">
                                Read article <span aria-hidden="true">&rarr;</span>
                            </span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
