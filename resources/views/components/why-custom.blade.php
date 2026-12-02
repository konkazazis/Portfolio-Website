@php
    // [topic, with off-the-shelf subscriptions, with software built for you]
    $comparison = [
        ['Cost', 'Per-seat fees that go up every year, for a hundred features when you use five.', 'You pay once to build it, then a flat monthly fee to keep it running. Add as many users as you like.'],
        ['Fit', 'Your team bends its routine around the tool, and spreadsheets cover the gaps.', 'The software follows the way you already work, and the spreadsheets go away.'],
        ['Your data', 'Split across five vendors, each with its own export button and its own terms.', 'One database that belongs to you, in one place.'],
        ['Changes', 'You post a feature request and hope it makes the roadmap.', 'You tell me what you need and I build it.'],
    ];
@endphp

<section id="why" class="py-24 px-6 sm:px-8 bg-[#FBF8F1] border-t border-stone-200">
    <div class="max-w-6xl mx-auto">
        <div class="max-w-2xl mb-16">
            <span class="section-label">Why now</span>
            <h2 class="font-serif text-5xl md:text-6xl font-bold text-stone-900 leading-tight reveal">
                Custom software used to be for big companies.
                <span class="relative inline-block">
                    <span class="relative z-10">Not anymore.</span>
                    <span aria-hidden="true" class="absolute inset-x-0 bottom-1 h-4 -rotate-1 bg-[#FFE45C] -z-0"></span>
                </span>
            </h2>
            <p class="mt-5 text-lg text-stone-600 font-light reveal reveal-delay-1">
                A few years ago, software built around your business meant a team of developers, a six-figure budget and a
                year of waiting. Small businesses had no choice but to rent whatever came closest.
            </p>
            <p class="mt-4 text-lg text-stone-600 font-light reveal reveal-delay-1">
                Modern frameworks and AI-assisted development have changed that. One experienced developer can now
                build in weeks what used to take a team months. I review and test every line myself, so the speed
                doesn't cost you quality.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="rounded-[6px_18px_8px_22px] border-[3px] border-[#1C1B22] bg-white p-7 text-[#1C1B22] shadow-[7px_7px_0_#1C1B22] reveal">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500">Renting off-the-shelf tools</p>
                <dl class="mt-6 space-y-5">
                    @foreach($comparison as [$topic, $rented])
                        <div class="relative pl-8">
                            <dt class="font-semibold">
                                <i class="fa-solid fa-xmark w-4 text-center text-stone-400 absolute left-0 top-1" aria-hidden="true"></i>
                                {{ $topic }}
                            </dt>
                            <dd class="text-stone-600">{{ $rented }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="rounded-[6px_18px_8px_22px] border-[3px] border-[#1C1B22] bg-[#FFE45C] p-7 text-[#1C1B22] shadow-[7px_7px_0_#1C1B22] reveal reveal-delay-1">
                <p class="text-xs font-semibold uppercase tracking-[0.2em]">Software built for you</p>
                <dl class="mt-6 space-y-5">
                    @foreach($comparison as [$topic, , $owned])
                        <div class="relative pl-8">
                            <dt class="font-semibold">
                                <i class="fa-solid fa-check w-4 text-center absolute left-0 top-1" aria-hidden="true"></i>
                                {{ $topic }}
                            </dt>
                            <dd class="text-stone-800">{{ $owned }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        <p class="mt-14 text-center text-lg text-stone-700 reveal">
            Got a spreadsheet everyone is afraid to touch, or a process held together by copy and paste?
            <a href="{{ route('contact') }}"
               class="font-semibold underline decoration-[#FFE45C] decoration-4 underline-offset-2 hover:text-stone-900">That's where I start.</a>
        </p>
    </div>
</section>
