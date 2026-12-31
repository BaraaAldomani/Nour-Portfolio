<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SkillCategory;
use App\Models\Skill;
use Illuminate\Database\Seeder;

/**
 * What he does, in the words of the approved CV, and where he did it. Only skills
 * with a description are published (see SiteContent::describedSkills()).
 */
final class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            [
                'key'            => 'menu-engineering',
                'category'       => SkillCategory::Business,
                'level'          => 5,
                'name_ar'        => 'تطوير قوائم الطعام',
                'name_en'        => 'Menu development',
                'description_ar' => 'يطوّر أصناف القائمة ويحافظ على ثبات جودة الطعام.',
                'description_en' => 'Develops menu items and keeps food quality consistent.',
                'applied_ar'     => 'طبّقها في مضياف',
                'applied_en'     => 'Applied at Medhyaf',
            ],
            [
                'key'            => 'food-cost',
                'category'       => SkillCategory::Business,
                'level'          => 5,
                'name_ar'        => 'ضبط تكلفة الطعام',
                'name_en'        => 'Food cost control',
                'description_ar' => 'يضبط تكلفة الطعام ويقلّل الهدر.',
                'description_en' => 'Controls food cost and reduces waste.',
                'applied_ar'     => 'طبّقها في مضياف',
                'applied_en'     => 'Applied at Medhyaf',
            ],
            [
                'key'            => 'inventory',
                'category'       => SkillCategory::Management,
                'level'          => 5,
                'name_ar'        => 'المخزون والطلبيات',
                'name_en'        => 'Inventory and ordering',
                'description_ar' => 'يتابع المخزون ويطلب المستلزمات.',
                'description_en' => 'Monitors inventory and orders supplies.',
                'applied_ar'     => 'طبّقها في مضياف',
                'applied_en'     => 'Applied at Medhyaf',
            ],
            [
                'key'            => 'leadership',
                'category'       => SkillCategory::Management,
                'level'          => 5,
                'name_ar'        => 'قيادة الفريق وتدريبه',
                'name_en'        => 'Team leadership and training',
                'description_ar' => 'يوزّع المهام اليومية، ويعدّ جداول العمل، ويدرّب الموظفين الجدد.',
                'description_en' => 'Assigns daily tasks, prepares work schedules and trains new employees.',
                'applied_ar'     => 'طبّقها في مضياف ولوسين',
                'applied_en'     => 'Applied at Medhyaf and Lusin',
            ],
            [
                'key'            => 'quality',
                'category'       => SkillCategory::Culinary,
                'level'          => 5,
                'name_ar'        => 'مراقبة الجودة',
                'name_en'        => 'Quality control',
                'description_ar' => 'يتابع التحضير وفق الوصفات المعتمدة، ويتحقق من المذاق والتقديم وأوقات التحضير.',
                'description_en' => 'Follows preparation to approved recipes, checking taste, presentation and timing.',
                'applied_ar'     => 'طبّقها في لوسين',
                'applied_en'     => 'Applied at Lusin',
            ],
            [
                'key'            => 'food-safety',
                'category'       => SkillCategory::Safety,
                'level'          => 5,
                'name_ar'        => 'سلامة الغذاء',
                'name_en'        => 'Food safety',
                'description_ar' => 'معرفة متقدمة بنظامي HACCP وGMP، وتطبيق للمعايير الصحية في مطبخ فندقي.',
                'description_en' => 'Advanced knowledge of HACCP and GMP, and health standards applied in a hotel kitchen.',
                'applied_ar'     => 'طبّق المعايير الصحية في شيراتون',
                'applied_en'     => 'Health standards applied at Sheraton',
            ],
        ];

        foreach ($skills as $index => $skill) {
            Skill::query()->updateOrCreate(
                ['key' => $skill['key']],
                [...$skill, 'sort_order' => $index + 1],
            );
        }
    }
}
