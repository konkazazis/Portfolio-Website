@extends('master')

@section('title', 'Kazazis - Custom Software Developer in Düsseldorf')
@section('meta_description', 'Custom web applications for small businesses, built and maintained by Kostas Kazazis in Düsseldorf. Replace spreadsheets and subscriptions with software you own.')
@section('og_title', 'Kazazis - Custom Software Developer in Düsseldorf')

@push('schema')
    <script type="application/ld+json">
    @php
        $ldContext = '@context';
        $ldType = '@type';
        $ldGraph = '@graph';
        $ldId = '@id';
        $ldAddress = [
            $ldType => 'PostalAddress',
            'addressLocality' => 'Düsseldorf',
            'addressCountry' => 'DE',
        ];
    @endphp
    {!! json_encode([
        $ldContext => 'https://schema.org',
        $ldGraph => [
            [
                $ldType => 'WebSite',
                'name' => 'Kazazis',
                'alternateName' => 'kazazis.dev',
                'url' => route('home'),
            ],
            [
                $ldType => 'Person',
                $ldId => route('home').'/#person',
                'name' => 'Konstantinos Kazazis',
                'url' => route('about'),
                'image' => asset('images/profile-pic.webp'),
                'jobTitle' => 'Full-Stack Software Developer',
                'email' => 'kostas@kazazis.dev',
                'address' => $ldAddress,
                'sameAs' => [
                    'https://github.com/konkazazis',
                    'https://www.linkedin.com/in/konstantinos-kazazis-32a470228/',
                ],
            ],
            [
                $ldType => 'ProfessionalService',
                'name' => 'Kazazis',
                'url' => route('home'),
                'image' => asset('images/og-default.jpg'),
                'description' => 'Custom web applications and long-term software maintenance for small businesses.',
                'email' => 'kostas@kazazis.dev',
                'address' => $ldAddress,
                'founder' => [$ldId => route('home').'/#person'],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush

@section('content')

    <x-hero />

    <x-why-custom />

    <x-services />

    <x-process />

    <x-maintenance />

    <x-pricing :plans="$plans" :disclaimers="$pricingDisclaimers" />

    <x-testimonials />

    <x-latest-posts :posts="$latestPosts" />

    <x-cta />

@endsection
