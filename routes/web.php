<?php

declare(strict_types=1);

use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
| The bare root is not a page -- it permanently redirects into the default
| language so there is exactly one canonical URL for the home page.
*/
Route::redirect('/', '/'.config('locales.default', 'ar'), 301);

Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::prefix('{locale}')
    ->whereIn('locale', array_keys(config('locales.supported', [])))
    ->middleware(SetLocale::class)
    ->group(function (): void {
        Route::get('/', [PageController::class, 'home'])->name('home');

        // The pages of the previous site, sent to the section that replaced them
        // so old links and search results keep working.
        Route::get('{page}', [PageController::class, 'retired'])
            ->whereIn('page', array_keys(PageController::RETIRED))
            ->name('retired');
    });
