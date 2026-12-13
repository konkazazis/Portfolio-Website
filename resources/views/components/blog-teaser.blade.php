@props(['posts', 'title' => 'From the blog'])

@if($posts->isNotEmpty())
    <section aria-label="{{ $title }}" class="border-t border-stone-200 px-6 sm:px-8">
        <div class="max-w-6xl mx-auto py-16">
            <div class="flex items-end justify-between gap-6">
                <h2 class="text-xs uppercase tracking-[0.25em] text-stone-500">{{ $title }}</h2>
                <a href="{{ route('blog') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-stone-900 border-b-[1.5px] border-stone-300 pb-0.5 hover:border-[#FFE45C] transition-colors">
                    All articles <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
            <ul class="mt-6 divide-y divide-stone-200">
                @foreach($posts as $post)
                    <li>
                        <a href="{{ route('posts.show', $post->slug) }}"
                           class="group grid grid-cols-[auto_1fr_auto] items-baseline gap-x-6 py-4">
                            <time datetime="{{ $post->published_at->toDateString() }}"
                                  class="text-xs uppercase tracking-[0.2em] text-stone-500 whitespace-nowrap">
                                {{ $post->published_at->format('M d, Y') }}
                            </time>
                            <span class="font-serif text-xl font-bold text-stone-900 leading-snug break-words underline decoration-transparent decoration-4 underline-offset-4 transition-colors group-hover:decoration-[#FFE45C]">
                                {{ $post->title }}
                            </span>
                            <span class="text-stone-900 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
