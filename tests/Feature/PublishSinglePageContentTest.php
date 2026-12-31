<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\Setting;
use App\Models\Skill;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * The migration that swaps the previous site's wording for the approved text on
 * a database that already has content.
 */
final class PublishSinglePageContentTest extends TestCase
{
    use RefreshDatabase;

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_31_000002_publish_single_page_content.php');
    }

    #[Test]
    public function it_backs_up_then_replaces_the_previous_content_without_deleting_anything(): void
    {
        Storage::fake('local');

        Experience::create([
            'key' => 'medhyaf', 'company_ar' => 'مطعم مضياف', 'company_en' => 'Medhyaf Restaurant',
            'role_ar' => 'شيف تنفيذي', 'role_en' => 'Executive Chef', 'start_date' => '2026-05-01', 'is_current' => true,
        ]);
        Skill::create(['key' => 'plating', 'name_ar' => 'التقديم', 'name_en' => 'Plating', 'category' => 'culinary', 'level' => 5]);
        Setting::create(['group' => 'contact', 'key' => 'whatsapp', 'value' => '966500000000']);

        $this->migration()->up();

        $files = Storage::disk('local')->files('content-backups');
        $this->assertCount(1, $files);
        $this->assertStringContainsString('Executive Chef', (string) Storage::disk('local')->get($files[0]));

        $this->assertSame('Head Chef', Experience::query()->where('key', 'medhyaf')->value('role_en'));
        $this->assertSame(3, Experience::query()->count());
        $this->assertDatabaseHas('skills', ['key' => 'plating']);

        $this->get(route('home', ['locale' => 'en']))
            ->assertOk()
            ->assertSeeText('Head Chef')
            ->assertDontSeeText('Executive Chef')
            ->assertDontSeeText('Plating')
            // A number edited in the dashboard is not overwritten.
            ->assertSee('https://wa.me/966500000000', false);
    }

    #[Test]
    public function it_leaves_an_empty_database_to_the_seeders(): void
    {
        Storage::fake('local');

        $this->migration()->up();

        $this->assertSame(0, Experience::query()->count());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    #[Test]
    public function the_headline_number_is_updated_where_it_was_already_stored(): void
    {
        Setting::create(['group' => 'home', 'key' => 'progress_number', 'value' => '22']);
        Setting::create(['group' => 'home', 'key' => 'hero_lead_ar', 'value' => 'نص من لوحة التحكم']);

        (require database_path('migrations/2026_12_31_000003_show_years_of_experience.php'))->up();

        $this->assertSame('3', setting('home.progress_number'));
        $this->assertSame('نص من لوحة التحكم', setting('home.hero_lead_ar'));
        $this->assertSame(2, Setting::query()->count());
    }
}
