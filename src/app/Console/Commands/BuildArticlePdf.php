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

namespace Simplysmart\Simplysmart\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\View\Factory as ViewFactory;
use RuntimeException;
use Simplysmart\Polygon\Assets\PackageAssets;
use Simplysmart\Polygon\Theme\ThemeAssets;
use Simplysmart\Simplysmart\Articles\Article;
use Simplysmart\Simplysmart\Providers\SimplysmartServiceProvider;
use Symfony\Component\Process\Process;

/**
 * Buduje PDF artykułu (Article::pdfFile()) z widoku `simplysmart::articles.pdf.<slug>`: HTML z wbudowanymi stylami
 * polygonu (ThemeAssets::ARTICLE) i obrazami, drukowany do PDF przez Chromium bez interfejsu. Kwadraty `.pdf-box`
 * strony 1 dostają klikalne pola wyboru (bin/pdf-checkboxes.php, TCPDF i FPDI z vendor/ paczki): ich położenie mierzy
 * ten sam Chromium na stronie o szerokości obszaru druku. Plik trafia do `public/articles/<slug>/` paczki i jest
 * w repozytorium, więc serwer go nie buduje.
 */
final class BuildArticlePdf extends Command
{
    /** Marginesy strony PDF w mm (lewy, górny) — jak `@page` w widoku PDF. */
    private const float MARGIN_LEFT = 16.0;

    private const float MARGIN_TOP = 14.0;

    /** Szerokość obszaru druku A4 w px CSS (210 mm − 2 × 16 mm przy 96 dpi). */
    private const int PRINT_WIDTH = 673;

    private const float MM_PER_PX = 25.4 / 96;

    protected $signature = 'simplysmart:articles:pdf
        {article : Slug artykułu}
        {--url=https://simplysmart.pl : Adres witryny w stopce i linkach PDF}
        {--chrome=chromium : Plik Chromium albo Chrome}';

    protected $description = 'Buduje PDF artykułu (checklista i artykuł) do public/articles/<slug>/ paczki.';

    public function handle(ViewFactory $views, PackageAssets $assets): int
    {
        $article = Article::tryFrom(self::text($this->argument('article')));

        if ($article === null) {
            $this->error('Nie ma takiego artykułu.');

            return self::FAILURE;
        }

        $file = $article->pdfFile();
        $images = SimplysmartServiceProvider::ROOT . '/public/articles/' . $article->slug();
        $html = $views->make('simplysmart::articles.pdf.' . $article->slug(), [
            'article' => $article,
            'siteUrl' => rtrim(self::text($this->option('url')), '/'),
            'styles' => $this->styles($assets),
            'cover' => 'data:image/jpeg;base64,' . base64_encode((string) file_get_contents($images . '/cover.jpg')),
        ])->render();

        // Chromium ze snapa widzi tylko katalog domowy, więc pliki robocze leżą tam, a nie w /tmp.
        $work = (getenv('HOME') ?: sys_get_temp_dir()) . '/simplysmart-article-pdf-' . bin2hex(random_bytes(4));
        mkdir($work);

        try {
            $chrome = self::text($this->option('chrome'));
            file_put_contents($work . '/article.html', $html);
            (new Process([$chrome, '--headless', '--disable-gpu', '--no-pdf-header-footer', '--print-to-pdf=' . $work . '/article.pdf', 'file://' . $work . '/article.html']))->setTimeout(120)->mustRun();
            file_put_contents($work . '/fields.json', json_encode($this->checkboxes($chrome, $work), JSON_THROW_ON_ERROR));
            (new Process([PHP_BINARY, SimplysmartServiceProvider::ROOT . '/../bin/pdf-checkboxes.php', $work . '/article.pdf', $work . '/form.pdf', $work . '/fields.json']))->setTimeout(120)->mustRun();
            rename($work . '/form.pdf', $images . '/' . $file);
        } finally {
            array_map(unlink(...), glob($work . '/*') ?: []);
            rmdir($work);
        }

        $this->info('PDF: ' . $images . '/' . $file);

        return self::SUCCESS;
    }

    /**
     * Położenie kwadratów `.pdf-box` strony 1 w mm od rogu strony: Chromium układa stronę w szerokości obszaru druku,
     * skrypt widoku zapisuje prostokąty w `data-boxes` elementu <html>, a --dump-dom oddaje gotowy DOM.
     *
     * @return list<array{page: int, x: float, y: float, size: float, name: string}>
     */
    private function checkboxes(string $chrome, string $work): array
    {
        $process = (new Process([$chrome, '--headless', '--disable-gpu', '--hide-scrollbars', '--window-size=' . self::PRINT_WIDTH . ',1200', '--virtual-time-budget=3000', '--dump-dom', 'file://' . $work . '/article.html']))->setTimeout(120)->mustRun();

        if (preg_match('/data-boxes="([^"]*)"/', $process->getOutput(), $match) !== 1) {
            throw new RuntimeException('Chromium nie zwrócił położenia pól wyboru.');
        }

        $boxes = json_decode(html_entity_decode($match[1]), true, flags: JSON_THROW_ON_ERROR);
        $fields = [];

        foreach (is_array($boxes) ? $boxes : [] as $index => $box) {
            if (is_array($box) && is_numeric($box['x'] ?? null) && is_numeric($box['y'] ?? null) && is_numeric($box['size'] ?? null)) {
                $fields[] = [
                    'page' => 1,
                    'x' => round(self::MARGIN_LEFT + (float) $box['x'] * self::MM_PER_PX, 2),
                    'y' => round(self::MARGIN_TOP + (float) $box['y'] * self::MM_PER_PX, 2),
                    'size' => round((float) $box['size'] * self::MM_PER_PX, 2),
                    'name' => 'pytanie_' . ((int) $index + 1),
                ];
            }
        }

        return $fields;
    }

    private static function text(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }

    /** Style artykułu polygonu (ThemeAssets::ARTICLE) z jego builda, w kolejności wejść. */
    private function styles(PackageAssets $assets): string
    {
        $build = ($assets->packages()['polygon'] ?? throw new RuntimeException('Brak assetów polygonu.')) . '/build/';
        $manifest = json_decode((string) file_get_contents($build . 'manifest.json'), true, flags: JSON_THROW_ON_ERROR);
        $css = '';

        foreach (ThemeAssets::ARTICLE as $entry) {
            $file = is_array($manifest) && is_array($manifest[$entry] ?? null) && is_string($manifest[$entry]['file'] ?? null)
                ? $manifest[$entry]['file']
                : throw new RuntimeException('Brak wejścia ' . $entry . ' w manifeście polygonu.');
            $css .= file_get_contents($build . $file) . "\n";
        }

        return $css;
    }
}
