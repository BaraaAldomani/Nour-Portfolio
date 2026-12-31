<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Experience;
use App\Models\Skill;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function the_page_renders_in_both_languages(): void
    {
        $this->get(route('home', ['locale' => 'ar']))
            ->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false)
            ->assertSeeText('نور الدين الدوماني')
            ->assertSeeText('مايو 2026 – حتى الآن')
            ->assertSeeText('بكالوريوس في إدارة الفنادق');

        $this->get(route('home', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('lang="en" dir="ltr"', false)
            ->assertSeeText('Nour Aldeen Aldomani')
            ->assertSeeText('May 2026 – Present')
            ->assertSeeText('B.Sc. in Hotel Management');
    }

    #[Test]
    public function each_workplace_lists_its_duties_as_labelled_entries(): void
    {
        $html = $this->get(route('home', ['locale' => 'en']))->getContent();

        $this->assertSame(3, substr_count($html, 'class="job"'));
        $this->assertStringContainsString('<dt>Team</dt><dd>Leads, trains and supports the kitchen team', $html);
    }

    #[Test]
    public function a_duty_written_without_a_label_still_renders(): void
    {
        Experience::query()->where('key', 'lusin')->firstOrFail()
            ->update(['highlights_en' => ['Ran the evening shift']]);

        $this->get(route('home', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('<dt></dt><dd>Ran the evening shift</dd>', false);
    }

    #[Test]
    public function a_skill_without_a_description_is_not_published(): void
    {
        Skill::create(['key' => 'draft', 'name_ar' => 'مهارة مسودة', 'name_en' => 'Draft skill', 'category' => 'culinary', 'level' => 3]);

        $this->get(route('home', ['locale' => 'en']))->assertDontSee('Draft skill');
    }

    #[Test]
    public function no_dish_appears_on_the_public_page(): void
    {
        $this->assertNotSame(0, Dish::query()->count());

        foreach (['ar', 'en'] as $locale) {
            $response = $this->get(route('home', ['locale' => $locale]))->assertDontSee('images/dishes', false);

            foreach (Dish::all() as $dish) {
                $response->assertDontSeeText($dish->localized('title', $locale));
            }
        }
    }

    #[Test]
    public function the_downloads_and_the_whatsapp_link_work(): void
    {
        $response = $this->get(route('home', ['locale' => 'ar']))
            ->assertSee('href="https://wa.me/966504325762"', false);

        foreach (config('site.cv') as $file) {
            $response->assertSee(asset($file), false);
            $this->assertFileExists(public_path($file));
        }

        $this->assertFileExists(public_path('images/chef.webp'));
        $this->assertFileExists(public_path(config('site.images.og')));
    }

    #[Test]
    #[DataProvider('retiredPages')]
    public function pages_of_the_previous_site_redirect_to_their_section(string $page, string $section): void
    {
        foreach (['ar', 'en'] as $locale) {
            $this->get("/{$locale}/{$page}")->assertStatus(301)->assertRedirect("/{$locale}{$section}");
        }
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function retiredPages(): array
    {
        return [
            'about'      => ['about', '#edu'],
            'portfolio'  => ['portfolio', ''],
            'experience' => ['experience', '#work'],
            'services'   => ['services', '#skills'],
            'contact'    => ['contact', '#talk'],
        ];
    }

    #[Test]
    public function the_sitemap_lists_only_the_page_in_each_language(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertSame(2, substr_count($xml, '<loc>'));
    }

    #[Test]
    public function the_root_redirects_permanently_to_the_default_locale(): void
    {
        $this->get('/')->assertRedirect('/ar')->assertStatus(301);
    }

    #[Test]
    public function an_unsupported_locale_is_not_routable(): void
    {
        $this->get('/fr')->assertNotFound();
    }

    #[Test]
    public function every_page_declares_both_hreflang_alternates_and_x_default(): void
    {
        $response = $this->get(route('home', ['locale' => 'en']));

        $response->assertSee('hreflang="ar"', false);
        $response->assertSee('hreflang="en"', false);
        $response->assertSee('hreflang="x-default"', false);
    }

    #[Test]
    public function pages_carry_a_canonical_url_for_their_own_locale(): void
    {
        $this->get(route('home', ['locale' => 'en']))
            ->assertSee('rel="canonical" href="'.route('home', ['locale' => 'en']).'"', false);
    }

    #[Test]
    public function the_home_page_emits_valid_person_json_ld(): void
    {
        $html = $this->get(route('home', ['locale' => 'ar']))->getContent();

        $this->assertMatchesRegularExpression(
            '#<script type="application/ld\+json">(.+?)</script>#s',
            $html,
        );

        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $matches);

        $decoded = json_decode($matches[1], true);

        $this->assertIsArray($decoded, 'JSON-LD did not parse.');
        $this->assertSame('Person', $decoded['@type']);
        $this->assertNotEmpty($decoded['name']);
        $this->assertNotEmpty($decoded['jobTitle']);
    }

    #[Test]
    public function the_self_hosted_fonts_are_actually_emitted(): void
    {
        // The failure this guards against is silent: without @fonts in the
        // layout the CSS still asks for Readex Pro, nothing ever defines it,
        // and the whole site falls back to a system font.
        // Every other check still passes, so only this one catches it.

        // When the Vite dev server is running (public/hot exists), @fonts
        // emits dev-server tags with a different shape. Emission is asserted
        // against the build manifest -- which is what CI and production use.
        if (file_exists(public_path('hot'))) {
            $this->markTestSkipped('Vite dev server running; font emission is asserted against the build manifest in CI.');
        }

        $html = $this->get(route('home', ['locale' => 'ar']))->getContent();

        $this->assertStringContainsString('@font-face', $html, 'No @font-face rules were emitted.');

        $this->assertStringContainsString('Readex Pro', $html, 'Readex Pro was not emitted into the page.');
        $this->assertStringContainsString('U+0600-06FF', $html, 'The Arabic part of the font is missing.');

        $this->assertMatchesRegularExpression(
            '/<link[^>]+rel="preload"[^>]+as="font"/',
            $html,
            'Fonts are not being preloaded.',
        );
    }

    #[Test]
    public function content_is_readable_without_javascript(): void
    {
        // Hidden states are scoped to html.fx, which only a script can set, so
        // the server must never send that class or an inline hidden state.
        $html = $this->get(route('home', ['locale' => 'ar']))->getContent();

        $this->assertStringNotContainsString('class="fx', $html);
        $this->assertStringNotContainsString('style="opacity:0', $html);
    }
}
