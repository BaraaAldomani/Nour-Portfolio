@php
    use App\Support\PageMeta;

    $locale     = app()->getLocale();
    $config     = config("locales.supported.{$locale}", []);
    $direction  = $config['direction'] ?? 'rtl';
    $alternates = PageMeta::alternates();

    $meta = $meta ?? PageMeta::for('home');
@endphp

<!DOCTYPE html>
<html lang="{{ $config['html_lang'] ?? $locale }}" dir="{{ $direction }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $meta->title }}</title>
    <meta name="description" content="{{ $meta->description }}">
    <link rel="canonical" href="{{ $meta->canonical }}">

    {{-- hreflang alternates plus x-default, so each language is indexed as a
         translation rather than as duplicate content. --}}
    @foreach ($alternates as $key => $href)
        <link rel="alternate" hreflang="{{ $key }}" href="{{ $href }}">
    @endforeach

    {{-- Open Graph / Twitter --}}
    <meta property="og:type" content="{{ $meta->type }}">
    <meta property="og:site_name" content="{{ setting_text('identity.name') }}">
    <meta property="og:title" content="{{ $meta->title }}">
    <meta property="og:description" content="{{ $meta->description }}">
    <meta property="og:url" content="{{ $meta->canonical }}">
    <meta property="og:image" content="{{ $meta->image }}">
    <meta property="og:locale" content="{{ $config['iso'] ?? 'ar_SA' }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $meta->title }}">
    <meta name="twitter:description" content="{{ $meta->description }}">
    <meta name="twitter:image" content="{{ $meta->image }}">

    <meta name="theme-color" content="{{ config('site.theme_color') }}">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    {{-- Self-hosted @font-face rules and preload links from the Vite fonts plugin. --}}
    @fonts

    {{--
    | html.fx is what allows app.css to hide text until it "condenses". It is set
    | before first paint so nothing flashes, and taken back if the script that
    | reveals the text has not loaded within four seconds.
    --}}
    <script>
        if (window.WebGL2RenderingContext && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('fx');
            setTimeout(function () { window.STEAM_READY || document.documentElement.classList.remove('fx'); }, 4000);
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- JSON-LD: a Person, which is what this site actually describes.
         Built in PHP rather than with @json -- the directive's argument parser
         cannot handle a multi-line array with nested arrays plus flags. --}}
    @php
        $jsonLd = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => setting_text('identity.name'),
            'jobTitle' => setting_text('identity.role'),
            'description' => setting_text('seo.description'),
            'image' => image_url((string) setting('images.portrait'), 'portrait'),
            'url' => route('home'),
            'email' => setting('contact.email'),
            'telephone' => setting('contact.phone'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Riyadh',
                'addressCountry' => 'SA',
            ],
            'knowsLanguage' => ['ar', 'en'],
            // One URL per line in the dashboard.
            'sameAs' => setting_list('seo.same_as'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    @endphp
    <script type="application/ld+json">{!! $jsonLd !!}</script>
</head>
<body>
    <a class="skip" href="#main">{{ __('nav.skip') }}</a>
    {{ $slot }}
</body>
</html>
