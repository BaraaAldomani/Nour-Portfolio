@php
    $locale   = app()->getLocale();
    $other    = $locale === 'ar' ? 'en' : 'ar';
    $sections = ['work' => __('nav.work'), 'skills' => __('nav.skills'), 'talk' => __('nav.talk')];

    $cv = static fn (string $lang): string => asset((string) config("site.cv.{$lang}"));

    // "HACCP" and "GMP" inside Arabic sentences keep their own direction.
    $latin = static fn (string $text): \Illuminate\Support\HtmlString => new \Illuminate\Support\HtmlString(
        preg_replace('/[A-Za-z][A-Za-z0-9]+/', '<bdi dir="ltr">$0</bdi>', e($text)) ?? e($text),
    );
    $rich = static fn (string $text) => $locale === 'ar' ? $latin($text) : $text;
@endphp

<x-layouts.app :meta="$meta">
    <canvas id="steam" aria-hidden="true"></canvas>

    <header>
        <b>{{ setting_text('identity.name') }}</b>
        @foreach ($sections as $id => $label)
            <a href="#{{ $id }}">{{ $label }}</a>
        @endforeach
        <a class="lang" href="{{ locale_url($other) }}" hreflang="{{ $other }}" lang="{{ $other }}">{{ __('nav.other_language') }}</a>
        <a class="b" href="{{ $cv($locale) }}" download><span class="long">{{ __('nav.cv') }}</span><span class="short">{{ __('nav.cv_short') }}</span></a>
    </header>

    <main id="main">
        <div id="top">
            <img id="chef" src="{{ asset('images/chef.webp') }}" alt="{{ __('common.portrait_alt') }}" width="656" height="1280" fetchpriority="high">
            <div class="in w"><div class="copy">
                <p class="r">{{ setting_text('home.hero_eyebrow') }}</p>
                <h1>{{ setting_text('identity.name') }}</h1>
                <p>{{ setting_text('home.hero_lead') }}</p>
                <div class="btns">
                    <a class="b" href="#work">{{ setting_text('home.hero_cta') }}</a>
                    <a class="b o" href="#talk">{{ setting_text('home.hero_cta_alt') }}</a>
                </div>
            </div></div>
        </div>

        <section id="work"><div class="in w">
            <h2>{{ __('nav.work') }}</h2>

            <div class="lead">
                <div class="big"><span data-steam data-rise>{{ setting('home.progress_number') }}</span><small data-rise>{{ setting_text('home.progress_unit') }}</small></div>
                <div data-rise>
                    <b>{{ setting_text('home.progress_title') }}</b>
                    <p>{{ setting_text('home.progress_body') }}</p>
                </div>
            </div>

            @foreach ($site->experiences() as $job)
                <article class="job">
                    <div>
                        <h3 data-steam data-rise>{{ $job->localized('company') }}</h3>
                        <div class="role" data-rise>
                            <b>{{ $job->localized('role') }}</b>
                            <span>{{ $job->period() }}</span>
                            <span>{{ $job->localized('location') }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="sum" data-rise>{{ $job->localized('summary') }}</p>
                        <dl class="duty">
                            @foreach ($job->duties() as $duty)
                                <div data-rise><dt>{{ $duty['term'] }}</dt><dd>{{ $duty['text'] }}</dd></div>
                            @endforeach
                        </dl>
                    </div>
                </article>
            @endforeach
        </div></section>

        <section id="skills"><div class="in w">
            <h2>{{ setting_text('about.skills_title') }}</h2>
            <dl class="rows">
                @foreach ($site->describedSkills() as $skill)
                    <div>
                        <dt data-steam data-rise>{{ $skill->localized('name') }}</dt>
                        <dd data-rise>
                            <p>{{ $rich($skill->localized('description')) }}</p>
                            @if ($applied = $skill->localized('applied'))
                                <span>{{ $applied }}</span>
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div></section>

        <section id="edu"><div class="in w">
            <h2>{{ setting_text('about.education_title') }}</h2>
            <dl class="rows">
                @foreach ($site->educationItems() as $item)
                    <div>
                        <dt data-rise>{{ $item->title() }}</dt>
                        <dd data-rise><p>{{ $item->institutionLine() }}</p><span>{{ $item->completed_on?->format('Y') }}</span></dd>
                    </div>
                @endforeach
                <div>
                    <dt data-rise>{{ setting_text('about.languages_title') }}</dt>
                    <dd data-rise><p>{{ $rich(setting_text('about.languages_body')) }}</p></dd>
                </div>
            </dl>
        </div></section>

        <section id="talk"><div class="in w">
            <h2 data-steam data-rise>{{ setting_text('home.cta_title') }}</h2>
            <p data-rise>{{ setting_text('home.cta_body') }}</p>
            <div class="btns">
                <a class="b" href="https://wa.me/{{ preg_replace('/\D/', '', (string) setting('contact.whatsapp')) }}" target="_blank" rel="noopener">{{ setting_text('home.cta_button') }}</a>
                <a class="b o" href="{{ $cv('ar') }}" download>{{ __('nav.cv_ar') }}</a>
                <a class="b o" href="{{ $cv('en') }}" download>{{ __('nav.cv_en') }}</a>
            </div>
        </div></section>
    </main>

    <nav class="tabs" aria-label="{{ __('nav.menu') }}">
        @foreach ($sections as $id => $label)
            <a href="#{{ $id }}">{{ $label }}</a>
        @endforeach
    </nav>
</x-layouts.app>
