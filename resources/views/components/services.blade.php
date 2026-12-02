@php
    // [icon, title, text, card colour]
    $services = [
        ['fa-solid fa-table-columns', 'Internal Tools', 'Dashboards and admin panels that replace the shared spreadsheet, with the right people seeing the right data.', '#FFE45C'],
        ['fa-solid fa-user-lock', 'Customer Portals', 'Let your customers log in to book, upload documents, check an order or pay an invoice without emailing you.', '#FF9EC7'],
        ['fa-solid fa-diagram-project', 'Automations', 'Connect the tools you already use, so nobody copies data from one screen into another by hand.', '#8EE3C8'],
        ['fa-solid fa-scissors', 'Subscription Replacements', "Paying per seat for software you barely use? Own a version that does exactly what you need, and nothing you don't.", '#C7B8FF'],
        ['fa-solid fa-shield-halved', 'Security Built In', 'User roles, encrypted data and secure logins from the first line of code, with security scans on every release.', '#FFE45C'],
        ['fa-solid fa-pen-ruler', 'Websites Too', 'Need a public face for the business as well? I build fast websites with a CMS you can run yourself.', '#FF9EC7'],
    ];
@endphp

<section id="services" class="py-24 px-6 sm:px-8 bg-white border-t border-stone-200">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-20">
            <span class="section-label">Services</span>
            <h2 class="font-serif text-5xl md:text-6xl font-bold text-stone-900">What I build</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-14 justify-items-center">
            @foreach($services as $i => [$icon, $title, $text, $color])
                <article class="relative w-full max-w-[340px] rounded-[6px_18px_8px_22px] border-[3px] border-[#1C1B22] px-7 pb-8 pt-11 text-[#1C1B22] shadow-[7px_7px_0_#1C1B22] reveal transition-transform duration-300 hover:-translate-y-1 hover:rotate-0 {{ $i % 2 ? 'rotate-[1.5deg]' : '-rotate-[2deg]' }} {{ 'reveal-delay-'.($i % 3) }}"
                         style="background-color: {{ $color }}">
                    <div aria-hidden="true" class="absolute -top-4 left-1/2 h-[30px] w-24 -translate-x-1/2 -rotate-[4deg] border-[1.5px] border-[#1C1B22]/35 bg-white/75"></div>
                    <i class="{{ $icon }} text-2xl" aria-hidden="true"></i>
                    <h3 class="mt-4 mb-2 font-serif text-[26px] font-normal leading-tight">{{ $title }}</h3>
                    <p class="text-stone-700 leading-relaxed">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
