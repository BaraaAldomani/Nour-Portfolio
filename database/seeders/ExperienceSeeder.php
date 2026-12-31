<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

/**
 * Straight from the approved CV: three roles, most recent first. Each highlight
 * is "Term: text"; the page prints the term as a label (see Experience::duties()).
 */
final class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            [
                'key'           => 'medhyaf',
                'company_ar'    => 'مضياف',
                'company_en'    => 'Medhyaf',
                'role_ar'       => 'رئيس الطهاة',
                'role_en'       => 'Head Chef',
                'location_ar'   => 'مطعم في الرياض',
                'location_en'   => 'Restaurant in Riyadh',
                'start_date'    => '2026-05-01',
                'end_date'      => null,
                'is_current'    => true,
                'summary_ar'    => 'يدير مطبخ المطعم بالكامل: التشغيل والقائمة والتكلفة والفريق.',
                'summary_en'    => 'Runs the whole restaurant kitchen: operations, menu, cost and team.',
                'highlights_ar' => [
                    'التشغيل: إدارة جميع عمليات المطبخ والإشراف عليها، والتنسيق مع الإدارة لتحقيق الأهداف التشغيلية.',
                    'القائمة: تطوير أصناف القائمة والحفاظ على ثبات جودة الطعام.',
                    'التكلفة: ضبط تكلفة الطعام وتقليل الهدر، ومتابعة المخزون وطلب المستلزمات.',
                    'الفريق: قيادة فريق المطبخ وتدريبه ودعمه، وتوزيع المهام اليومية.',
                    'الخدمة: الحفاظ على سرعة الخدمة وتنظيم المطبخ.',
                ],
                'highlights_en' => [
                    'Operations: Manages and supervises all kitchen operations, working with management to meet operational goals.',
                    'Menu: Develops menu items and keeps food quality consistent.',
                    'Cost: Controls food cost, reduces waste, monitors inventory and orders supplies.',
                    'Team: Leads, trains and supports the kitchen team, and assigns daily tasks.',
                    'Service: Keeps service fast and the kitchen organised.',
                ],
            ],
            [
                'key'           => 'lusin',
                'company_ar'    => 'لوسين',
                'company_en'    => 'Lusin',
                'role_ar'       => 'سو شيف',
                'role_en'       => 'Sous Chef',
                'location_ar'   => 'مطعم في الرياض',
                'location_en'   => 'Restaurant in Riyadh',
                'start_date'    => '2025-09-01',
                'end_date'      => '2026-05-01',
                'is_current'    => false,
                'summary_ar'    => 'أشرف على التشغيل اليومي للمطبخ، وتابع الجودة والفريق وأوقات التحضير.',
                'summary_en'    => 'Supervised the daily running of the kitchen: quality, team and preparation times.',
                'highlights_ar' => [
                    'التشغيل: الإشراف على العمليات اليومية وسير العمل في المطبخ، وتوزيع المهام على الفريق.',
                    'الجودة: متابعة التحضير وفق الوصفات المعتمدة، والتحقق من الجودة والمذاق والتقديم.',
                    'الفريق: إعداد جداول العمل وإدارة الحضور، وتدريب الموظفين الجدد.',
                    'الوقت: مراقبة أوقات التحضير لضمان تقديم الطلبات في وقتها.',
                ],
                'highlights_en' => [
                    'Operations: Supervised daily operations and workflow, and assigned duties to kitchen staff.',
                    'Quality: Oversaw preparation to approved recipes, checking quality, taste and presentation.',
                    'Team: Prepared work schedules, managed attendance and trained new employees.',
                    'Timing: Monitored preparation times so that orders went out on time.',
                ],
            ],
            [
                'key'           => 'sheraton',
                'company_ar'    => 'شيراتون',
                'company_en'    => 'Sheraton',
                'role_ar'       => 'شيف في جميع أقسام المطبخ',
                'role_en'       => 'Chef, all kitchen sections',
                'location_ar'   => 'فندق',
                'location_en'   => 'Hotel',
                'start_date'    => '2024-07-01',
                'end_date'      => '2025-07-01',
                'is_current'    => false,
                'summary_ar'    => 'سنة كاملة في مطبخ فندقي، عمل فيها في جميع الأقسام.',
                'summary_en'    => 'A full year in a hotel kitchen, working in every section.',
                'highlights_ar' => [
                    'الأقسام: التحضير والطهي والتقديم في كل قسم من أقسام المطبخ.',
                    'السلامة: تطبيق المعايير الصحية في بيئة مطبخ فندقي.',
                ],
                'highlights_en' => [
                    'Sections: Preparation, cooking and serving in every section of the kitchen.',
                    'Safety: Applied health standards in a hotel kitchen environment.',
                ],
            ],
        ];

        foreach ($experiences as $index => $experience) {
            Experience::query()->updateOrCreate(
                ['key' => $experience['key']],
                [...$experience, 'sort_order' => $index + 1],
            );
        }
    }
}
