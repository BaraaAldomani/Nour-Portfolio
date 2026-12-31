<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Finder\Finder;
use Tests\TestCase;

/**
 * Guards the design-system rules that are easy to break by accident and hard to
 * notice once broken.
 */
final class DesignSystemTest extends TestCase
{
    /**
     * @return array<int, string>
     */
    private function bladeFiles(): array
    {
        $files = [];

        foreach (Finder::create()->files()->in(resource_path('views'))->name('*.blade.php') as $file) {
            $files[$file->getRelativePathname()] = $file->getContents();
        }

        return $files;
    }

    #[Test]
    public function blade_templates_contain_no_raw_hex_colours(): void
    {
        $offenders = [];

        foreach ($this->bladeFiles() as $name => $contents) {
            if (preg_match_all('/#[0-9a-fA-F]{3,8}\b/', $contents, $matches)) {
                $offenders[$name] = array_unique($matches[0]);
            }
        }

        $this->assertSame(
            [],
            $offenders,
            'Colours belong in app.css. Found raw hex in: '.json_encode($offenders),
        );
    }

    #[Test]
    public function blade_templates_use_logical_properties_not_physical_sides(): void
    {
        // RTL is a first-class layout here, not a mirror hack. Physical
        // left/right utilities do not flip and would strand elements on the
        // wrong side in Arabic.
        $offenders = [];

        foreach ($this->bladeFiles() as $name => $contents) {
            // Strip Blade comments so guidance prose does not trip the check.
            $stripped = preg_replace('/\{\{--.*?--\}\}/s', '', $contents) ?? $contents;

            // Matched on utility *shape*, not bare prefixes -- "pr" would
            // otherwise match inside "priority" and "pl" inside "plate".
            $patterns = [
                '/\b[mp][lr]-(?:\d+(?:\.\d+)?|px|auto|full|\[[^\]]+\])\b/', // ml-4, pr-px, pl-[3rem]
                '/\brounded-[lr](?:-|\b)/',                                  // rounded-l, rounded-r-md
                '/\bborder-[lr](?:-\d+)?\b/',                                // border-l, border-r-2
                '/\btext-(?:left|right)\b/',
                '/\b(?:left|right)-(?:\d+(?:\.\d+)?|px|auto|full|\[[^\]]+\])\b/', // left-0, right-1/2
            ];

            $found = [];

            foreach ($patterns as $pattern) {
                if (preg_match_all($pattern, $stripped, $matches)) {
                    $found = [...$found, ...$matches[0]];
                }
            }

            if ($found !== []) {
                $offenders[$name] = array_values(array_unique($found));
            }
        }

        $this->assertSame(
            [],
            $offenders,
            'Use logical utilities (ms/me, ps/pe, text-start/end, border-s/e). Found: '.json_encode($offenders),
        );
    }

    #[Test]
    public function reduced_motion_is_honoured(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));
        $js  = file_get_contents(resource_path('js/app.js'));

        $this->assertStringContainsString('prefers-reduced-motion: reduce', $css);
        $this->assertStringContainsString('prefers-reduced-motion: reduce', $js);
    }

    #[Test]
    public function reveal_states_are_scoped_to_the_fx_class(): void
    {
        // If a hidden state were not scoped to html.fx, content would be stuck
        // at opacity 0 for anyone without JavaScript, and for crawlers.
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('.fx [data-rise]{opacity:0', $css);
        $this->assertDoesNotMatchRegularExpression('/(^|[}\s,])\[data-rise\]\{/', str_replace('.fx [data-rise]', '', $css));
    }

    #[Test]
    public function styles_use_logical_properties_not_physical_sides(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertDoesNotMatchRegularExpression(
            '/[;{\s](?:left|right|(?:margin|padding|border)-(?:left|right))\s*:/',
            $css,
            'The page is served in both directions, so sides must be logical.',
        );
    }
}
