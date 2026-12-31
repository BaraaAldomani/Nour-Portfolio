<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\PageMeta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * The public site is a single page. Everything on it reads through the shared
 * $site instance, so the controller's only job is to pick the view and its meta.
 */
final class PageController extends Controller
{
    /**
     * Pages of the previous site, and the section each one became.
     *
     * @var array<string, string>
     */
    public const RETIRED = [
        'about'      => '#edu',
        'portfolio'  => '',
        'experience' => '#work',
        'services'   => '#skills',
        'contact'    => '#talk',
    ];

    public function home(): View
    {
        return view('pages.home', ['meta' => PageMeta::for('home')]);
    }

    public function retired(string $locale, string $page): RedirectResponse
    {
        return redirect(route('home', ['locale' => $locale]).self::RETIRED[$page], 301);
    }
}
