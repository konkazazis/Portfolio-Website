@php
    // [icon, title, text, card colour]
    $safeguards = [
        ['fa-solid fa-satellite-dish', 'Watched around the clock', 'Every error, slow page and failed background job is reported to me the moment it happens. Most problems are fixed before anyone on your team notices.', '#8EE3C8'],
        ['fa-solid fa-vial-circle-check', 'Tested before every release', 'An automated test suite runs on every change, so fixing one thing never quietly breaks another.', '#FFE45C'],
        ['fa-solid fa-shield-halved', 'Scanned for security issues', 'Static analysis and security scans check the code and its dependencies on every release. Known vulnerabilities get patched, not postponed.', '#FF9EC7'],
        ['fa-solid fa-database', 'Backed up automatically', 'Your database is backed up on a schedule, so a bad day never turns into lost data.', '#C7B8FF'],
        ['fa-solid fa-arrows-rotate', 'Kept up to date', 'Framework and PHP upgrades happen as they come out, in small steps. Your app never turns into the legacy system nobody wants to touch.', '#8EE3C8'],
        ['fa-solid fa-key', 'No lock-in', 'Standard Laravel code, documented and stored in a repository you own. Any Laravel developer could pick it up, so you are never stuck with me.', '#FFE45C'],
    ];
@endphp

<section id="maintenance" class="py-24 px-6 sm:px-8 bg-[#FBF8F1] border-t border-stone-200">
    <div class="max-w-6xl mx-auto">
        <div class="max-w-2xl mb-20">
            <span class="section-label">Maintenance</span>
            <h2 class="font-serif text-5xl md:text-6xl font-bold text-stone-900 leading-tight reveal">
                Launch day is the start.
                <span class="relative inline-block">
                    <span class="relative z-10">I keep it running.</span>
                    <span aria-hidden="true" class="absolute inset-x-0 bottom-1 h-4 -rotate-1 bg-[#FFE45C] -z-0"></span>
                </span>
            </h2>
            <p class="mt-5 text-lg text-stone-600 font-light reveal reveal-delay-1">
                The usual worry with custom software is what happens after the developer moves on. With me, nothing
                breaks quietly and nothing gets left to rot. This is what every app I maintain gets:
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-14 justify-items-center">
            @foreach($safeguards as $i => [$icon, $title, $text, $color])
                <article class="relative w-full max-w-[340px] rounded-[6px_18px_8px_22px] border-[3px] border-[#1C1B22] px-7 pb-8 pt-11 text-[#1C1B22] shadow-[7px_7px_0_#1C1B22] reveal transition-transform duration-300 hover:-translate-y-1 hover:rotate-0 {{ $i % 2 ? 'rotate-[1.5deg]' : '-rotate-[2deg]' }} {{ 'reveal-delay-'.($i % 3) }}"
                         style="background-color: {{ $color }}">
                    <div aria-hidden="true" class="absolute -top-4 left-1/2 h-[30px] w-24 -translate-x-1/2 -rotate-[4deg] border-[1.5px] border-[#1C1B22]/35 bg-white/75"></div>
                    <i class="{{ $icon }} text-2xl" aria-hidden="true"></i>
                    <h3 class="mt-4 mb-2 font-serif text-[26px] font-normal leading-tight">{{ $title }}</h3>
                    <p class="text-stone-700 leading-relaxed">{{ $text }}</p>
                </article>
            @endforeach
        </div>

        <p class="mt-16 text-center text-lg text-stone-700 reveal">
            Already have an app that nobody looks after?
            <a href="{{ route('contact') }}"
               class="font-semibold underline decoration-[#FFE45C] decoration-4 underline-offset-2 hover:text-stone-900">I can take it over.</a>
        </p>
    </div>
</section>
