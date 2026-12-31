<?php

declare(strict_types=1);

use App\Models\Setting;
use App\Services\SiteContent;
use App\Support\SettingsDefaults;
use Database\Seeders\EducationSeeder;
use Database\Seeders\ExperienceSeeder;
use Database\Seeders\SkillSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Replaces the live content with the text approved for the single-page site.
 *
 * The deploy never runs seeders, so without this the new page would open on the
 * previous site's wording. Everything it touches is first written to
 * storage/app/private/content-backups, and nothing is deleted.
 */
return new class extends Migration
{
    /**
     * Setting groups the new page reads. Contact details are left alone: the
     * dashboard's values are the current ones.
     */
    private const GROUPS = ['home', 'about', 'seo'];

    public function up(): void
    {
        // A fresh database gets this content from its seeders instead.
        if (! DB::table('experiences')->exists()) {
            return;
        }

        $this->backUp();

        DB::transaction(function (): void {
            (new ExperienceSeeder)->run();
            (new EducationSeeder)->run();
            (new SkillSeeder)->run();

            foreach (self::GROUPS as $group) {
                foreach (SettingsDefaults::group($group) as $key => $value) {
                    $this->store($group, $key, $value);
                }
            }

            foreach (['role_ar', 'role_en'] as $key) {
                $this->store('identity', $key, SettingsDefaults::identity()[$key]);
            }
        });

        app(SiteContent::class)->flush();
    }

    public function down(): void
    {
        // Content is restored by hand from the backup file; rolling back the
        // code must not silently overwrite later edits.
    }

    private function store(string $group, string $key, mixed $value): void
    {
        Setting::query()->updateOrCreate(['group' => $group, 'key' => $key], ['value' => $value]);
    }

    private function backUp(): void
    {
        $tables = ['settings', 'experiences', 'education_items', 'skills'];

        $written = Storage::disk('local')->put(
            'content-backups/before-single-page-'.now()->format('Y-m-d-His').'.json',
            json_encode(
                array_combine($tables, array_map(static fn (string $table) => DB::table($table)->get()->all(), $tables)),
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR,
            ),
        );

        if (! $written) {
            throw new RuntimeException('Could not write the content backup; nothing was changed.');
        }
    }
};
