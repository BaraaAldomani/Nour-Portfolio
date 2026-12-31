<?php

declare(strict_types=1);

use App\Models\Setting;
use App\Services\SiteContent;
use App\Support\SettingsDefaults;
use Illuminate\Database\Migrations\Migration;

/**
 * The headline number becomes years of experience instead of the months between
 * the first role and head chef. Stored rows win over SettingsDefaults, so the
 * live ones are updated here; a database without them already uses the defaults.
 */
return new class extends Migration
{
    private const KEYS = ['progress_number', 'progress_unit_ar', 'progress_unit_en', 'progress_body_ar', 'progress_body_en'];

    public function up(): void
    {
        $defaults = SettingsDefaults::home();

        Setting::query()
            ->where('group', 'home')
            ->whereIn('key', self::KEYS)
            ->get()
            ->each(static fn (Setting $setting) => $setting->update(['value' => $defaults[$setting->key]]));

        app(SiteContent::class)->flush();
    }

    public function down(): void
    {
        // Edited in the dashboard from here on.
    }
};
