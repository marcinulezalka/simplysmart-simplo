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

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use Simplysmart\Polygon\Http\Controllers\Articles\ListArticlesController;
use Simplysmart\Simplysmart\Providers\SimplysmartServiceProvider;
use Tests\TestCase;

/**
 * Strona powitalna `/`: zastępuje `/` projektu, odtwarza film i po nim przechodzi na artykuły; bez ciasteczek.
 * Wyłączona (`SIMPLYSMART_WELCOME=false`) zostawia `/` innym trasom, np. witrynie sklepu; włączona ustępuje nazwanej
 * trasie `/` innej paczki zarejestrowanej wcześniej (np. tablica TV aptis).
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

    public function test_the_disabled_welcome_page_leaves_the_root_to_other_routes(): void
    {
        $this->withEnvironmentValue('SIMPLYSMART_WELCOME', 'false', function (): void {
            $this->refreshApplication();

            $this->assertFalse(Route::has('simplysmart.welcome'));
        });
    }

    public function test_the_welcome_page_leaves_the_root_to_a_named_route_of_another_package(): void
    {
        $app = require Application::inferBasePath() . '/bootstrap/app.php';
        $app->booted(static function (Application $app): void {
            $app->make(Router::class)->get('/', static fn(): string => 'other')->name('other.home');
        });
        $app->make(Kernel::class)->bootstrap();

        $routes = $app->make(Router::class)->getRoutes();
        $routes->refreshNameLookups();

        $this->assertSame('other.home', $routes->get('GET')['/']->getName());
        $this->assertNull($routes->getByName('simplysmart.welcome'));
    }

    /**
     * Zmienna środowiska na czas wywołania (aplikacja tworzona od nowa w callbacku czyta ją przy rejestracji configu).
     */
    private function withEnvironmentValue(string $key, string $value, callable $callback): void
    {
        putenv($key . '=' . $value);
        $_ENV[$key] = $_SERVER[$key] = $value;

        try {
            $callback();
        } finally {
            putenv($key);
            unset($_ENV[$key], $_SERVER[$key]);
        }
    }
}
