<?php

declare(strict_types=1);

namespace App\Support;

/**
 * The one and only source of truth for singleton site copy.
 *
 * Both the seeder and every Filament settings page read from here, so there is
 * no second copy of this text in a lang file waiting to drift out of sync.
 * Structural, repeating content (dishes, services, experience) lives in its own
 * table instead -- this class is only for one-off copy and configuration.
 *
 * Group => key => value. Values that end in _ar / _en are the bilingual pairs.
 */
final class SettingsDefaults
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'theme'     => self::theme(),
            'identity'  => self::identity(),
            'pages'     => self::pages(),
            'home'      => self::home(),
            'about'     => self::about(),
            'portfolio' => self::portfolio(),
            'contact'   => self::contact(),
            'seo'       => self::seo(),
            'images'    => self::images(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function group(string $group): array
    {
        return self::all()[$group] ?? [];
    }

    /**
     * @return array<int, string>
     */
    public static function groups(): array
    {
        return array_keys(self::all());
    }

    /**
     * The three editable brand colours. Every other colour in the design system
     * is derived from these via color-mix(), so changing one of them re-themes
     * the entire site.
     *
     * @return array<string, mixed>
     */
    public static function theme(): array
    {
        return [
            'brand_primary'   => '#C8A24C', // gold -- links, CTAs, the plate ring
            'brand_secondary' => '#0F0E0C', // near-black ink and dark sections
            'brand_accent'    => '#E8DCC8', // warm beige highlight
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function identity(): array
    {
        return [
            'name_ar'     => 'نور الدين الدوماني',
            'name_en'     => 'Nour Aldeen Aldomani',
            'role_ar'     => 'رئيس طهاة',
            'role_en'     => 'Head Chef',
            'initials'    => 'N',
            'tagline_ar'  => 'إتقانٌ في كل طبق',
            'tagline_en'  => 'Precision on every plate',
            'location_ar' => 'الرياض، المملكة العربية السعودية',
            'location_en' => 'Riyadh, Saudi Arabia',
        ];
    }

    /**
     * Inner-page headers. Each public route reads its eyebrow/title/lead here.
     *
     * @return array<string, mixed>
     */
    public static function pages(): array
    {
        return [
            'about_eyebrow_ar' => 'نبذة',
            'about_eyebrow_en' => 'About',
            'about_title_ar'   => 'الشيف خلف الطبق',
            'about_title_en'   => 'The chef behind the plate',
            'about_lead_ar'    => 'من مطبخ فندقيّ إلى قيادة مطبخ مطعم، هذه هي الطريقة التي أعمل بها.',
            'about_lead_en'    => 'From a hotel kitchen to running a restaurant pass — this is how I work.',

            'portfolio_eyebrow_ar' => 'المعرض',
            'portfolio_eyebrow_en' => 'Portfolio',
            'portfolio_title_ar'   => 'أطباقٌ من مطبخي',
            'portfolio_title_en'   => 'Dishes from my kitchen',
            'portfolio_lead_ar'    => 'مختاراتٌ من أطباقٍ ساخنة وباردة، صُوِّرت كما تُقدَّم للضيف تماماً.',
            'portfolio_lead_en'    => 'A selection of hot and cold dishes, photographed exactly as they leave the pass.',

            'experience_eyebrow_ar' => 'المسيرة',
            'experience_eyebrow_en' => 'Experience',
            'experience_title_ar'   => 'المسيرة المهنية',
            'experience_title_en'   => 'Professional history',
            'experience_lead_ar'    => 'المطابخ التي عملت فيها، والمسؤوليات التي حملتها في كلٍّ منها.',
            'experience_lead_en'    => 'The kitchens I have worked in, and what I carried in each one.',

            'services_eyebrow_ar' => 'الخدمات',
            'services_eyebrow_en' => 'Services',
            'services_title_ar'   => 'ما أقدّمه',
            'services_title_en'   => 'What I bring',
            'services_lead_ar'    => 'من بناء القائمة إلى ضبط التكلفة وسلامة الغذاء — عملٌ متكاملٌ في المطبخ.',
            'services_lead_en'    => 'From menu design to cost control and food safety — the full span of a working kitchen.',

            'contact_eyebrow_ar' => 'تواصل',
            'contact_eyebrow_en' => 'Contact',
            'contact_title_ar'   => 'لنتحدّث',
            'contact_title_en'   => 'Let’s talk',
            'contact_lead_ar'    => 'مفتوحٌ لفرصٍ في المطاعم والفنادق داخل الرياض والمملكة.',
            'contact_lead_en'    => 'Open to restaurant and hotel roles in Riyadh and across the Kingdom.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function home(): array
    {
        return [
            'hero_eyebrow_ar'   => 'رئيس طهاة في الرياض',
            'hero_eyebrow_en'   => 'Head Chef in Riyadh',
            'hero_lead_ar'      => 'عمل في فندق شيراتون ومطعم لوسين، ويقود اليوم مطبخ مطعم مضياف.',
            'hero_lead_en'      => 'Formerly at Sheraton and Lusin, now leading the kitchen at Medhyaf.',
            'hero_cta_ar'       => 'شاهد الخبرة',
            'hero_cta_en'       => 'View experience',
            'hero_cta_alt_ar'   => 'تواصل معه',
            'hero_cta_alt_en'   => 'Contact him',
            'progress_number'   => '3',
            'progress_unit_ar'  => 'سنوات خبرة',
            'progress_unit_en'  => 'years of experience',
            'progress_title_ar' => 'من شيف في شيراتون إلى رئيس الطهاة في مضياف',
            'progress_title_en' => 'From chef at Sheraton to head chef at Medhyaf',
            'progress_body_ar'  => 'عمل في جميع أقسام مطبخ فندقي، ثم أشرف على التشغيل اليومي في لوسين، واليوم يقود مطبخًا كاملًا.',
            'progress_body_en'  => 'He worked every section of a hotel kitchen, supervised daily operations at Lusin, and now leads a full kitchen.',
            'cta_title_ar'      => 'تبحث عن شيف لمطبخك؟',
            'cta_title_en'      => 'Looking for a chef for your kitchen?',
            'cta_body_ar'       => 'راسل نور الدين مباشرة، أو حمّل سيرته الذاتية.',
            'cta_body_en'       => 'Message him directly, or download his CV.',
            'cta_button_ar'     => 'راسله على واتساب',
            'cta_button_en'     => 'Message him on WhatsApp',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function about(): array
    {
        return [
            'skills_title_ar'    => 'المهارات',
            'skills_title_en'    => 'Skills',
            'education_title_ar' => 'التعليم واللغات',
            'education_title_en' => 'Education and languages',
            'languages_title_ar' => 'اللغات',
            'languages_title_en' => 'Languages',
            'languages_body_ar'  => 'العربية لغته الأم، والإنجليزية بمستوى متقدم (C1).',
            'languages_body_en'  => 'Arabic is his native language. His English is advanced (C1).',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function portfolio(): array
    {
        return [
            'note_ar'         => 'جميع الصور لأطباقٍ حضّرتها وقدّمتها بنفسي في المطابخ التي عملت فيها.',
            'note_en'         => 'Every photograph is a dish I prepared and plated myself in the kitchens I have worked in.',
            'pinterest_url'   => 'https://pin.it/1qkc5weJE',
            'pinterest_label_ar' => 'المزيد على Pinterest',
            'pinterest_label_en' => 'More on Pinterest',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function contact(): array
    {
        return [
            'email'    => 'nour963dom@gmail.com',
            'phone'    => '+966504325762',
            'whatsapp' => '966504325762',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function seo(): array
    {
        return [
            'title_ar'       => 'نور الدين الدوماني، رئيس طهاة في الرياض',
            'title_en'       => 'Nour Aldeen Aldomani, Head Chef in Riyadh',
            'description_ar' => 'رئيس طهاة في الرياض يقود مطبخ مطعم مضياف. خبرته في لوسين وشيراتون، ومهاراته في القوائم والتكلفة والفريق وسلامة الغذاء، وسيرته الذاتية.',
            'description_en' => 'Head chef in Riyadh, leading the kitchen at Medhyaf after Lusin and Sheraton. Menus, food cost, team leadership and food safety. CV in Arabic and English.',
            'keywords_ar'    => 'شيف الرياض, رئيس طهاة, سو شيف, تطوير قوائم الطعام, تكلفة الطعام, سلامة الغذاء',
            'keywords_en'    => 'chef riyadh, head chef, sous chef, menu development, food cost, food safety, HACCP',
            'same_as'        => "https://pin.it/1qkc5weJE",
        ];
    }

    /**
     * Uploaded overrides for the repo-shipped imagery. Empty means "use the
     * config/site.php fallback".
     *
     * @return array<string, mixed>
     */
    public static function images(): array
    {
        return [
            'portrait' => '',
            'og'       => '',
        ];
    }
}
