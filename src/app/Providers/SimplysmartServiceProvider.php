<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/simplysmart.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Simplysmart\Providers;

use Illuminate\Support\ServiceProvider;
use Simplysmart\Polygon\Articles\ArticleRegistry;
use Simplysmart\Polygon\Assets\PackageAssets;
use Simplysmart\Simplysmart\Articles\Article;
use Simplysmart\Simplysmart\Console\Commands\BuildArticlePdf;

/**
 * Provider paczki simplysmart (auto-discovery): widoki `simplysmart::`, katalog `public/` z obrazami artykułów
 * (Assets\PackageAssets polygonu, `public/vendor/simplysmart/`) i artykuły publiczne w Articles\ArticleRegistry
 * polygonu (`/artykuly/<tytuł>`), strona powitalna `/` z filmem i przejściem na artykuły (routes/root.php, po trasach
 * aplikacji, więc zastępuje `/` projektu) oraz komenda `simplysmart:articles:pdf` (PDF artykułu z checklistą).
 */
final class SimplysmartServiceProvider extends ServiceProvider
{
    public const string PACKAGE = 'simplysmart';

    public const string ROOT = __DIR__ . '/../..';

    public function register(): void
    {
        $this->loadViewsFrom(self::ROOT . '/resources/views', self::PACKAGE);
        $this->callAfterResolving(PackageAssets::class, static fn(PackageAssets $assets) => $assets->add(self::PACKAGE, self::ROOT . '/public'));
        $this->callAfterResolving(ArticleRegistry::class, static fn(ArticleRegistry $articles) => $articles->add(...Article::cases()));

        $this->app->booted(fn() => $this->loadRoutesFrom(self::ROOT . '/routes/root.php'));

        if ($this->app->runningInConsole()) {
            $this->commands([BuildArticlePdf::class]);
        }
    }
}
