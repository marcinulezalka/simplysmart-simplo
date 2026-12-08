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

namespace Simplysmart\Simplysmart\Tests\Integration\Welcome;

use Simplysmart\Polygon\Http\Controllers\Articles\ListArticlesController;
use Simplysmart\Simplysmart\Providers\SimplysmartServiceProvider;
use Tests\TestCase;

/**
 * Strona powitalna `/`: zastępuje `/` projektu, odtwarza film i po nim przechodzi na artykuły; bez ciasteczek.
 */
class WelcomePageTest extends TestCase
{
    public function test_the_welcome_page_plays_the_film_and_leads_to_articles(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<video id="welcome-video" src="' . asset('vendor/simplysmart/welcome/polygon.mp4') . '"', false)
            ->assertSee('href="' . route(ListArticlesController::INDEX_ROUTE) . '"', false);
        $this->assertSame([], $response->headers->getCookies());
        $this->assertFileExists(SimplysmartServiceProvider::ROOT . '/public/welcome/polygon.mp4');
    }
}
