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

namespace Simplysmart\Simplysmart\Tests\Integration\Articles;

use Illuminate\Support\Str;
use Simplysmart\Polygon\Articles\ArticleRegistry;
use Simplysmart\Polygon\Http\Controllers\Articles\ShowArticleController;
use Simplysmart\Simplysmart\Articles\Article;
use Simplysmart\Simplysmart\Providers\SimplysmartServiceProvider;
use Tests\TestCase;

/**
 * Artykuły simplysmart: zarejestrowane w polygonie, publiczne bez ciasteczek, z obrazami i adresem z tytułu.
 */
class ArticlesTest extends TestCase
{
    public function test_every_article_is_registered_public_and_sets_no_cookies(): void
    {
        foreach (Article::cases() as $article) {
            $this->assertSame($article, $this->app->make(ArticleRegistry::class)->find($article->slug()));

            $response = $this->get(route(ShowArticleController::ROUTE, ['article' => $article->slug()]));

            $response->assertOk()->assertSee($article->title())
                ->assertSee('<meta property="og:image" content="' . asset($article->imagePath('og.jpg')) . '">', false);
            $this->assertSame([], $response->headers->getCookies());

            $response->assertSee('#' . $article->hashtags()[0]);

            foreach (['cover.jpg', 'og.jpg', $article->pdfFile()] as $file) {
                $this->assertFileExists(SimplysmartServiceProvider::ROOT . '/public/articles/' . $article->slug() . '/' . $file);
            }
        }
    }

    public function test_the_address_comes_from_the_title(): void
    {
        foreach (Article::cases() as $article) {
            $this->assertSame(Str::slug($article->title()), $article->slug());
        }
    }
}
