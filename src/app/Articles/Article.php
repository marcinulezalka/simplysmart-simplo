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

namespace Simplysmart\Simplysmart\Articles;

use Simplysmart\Polygon\Contracts\PublicArticle;
use Simplysmart\Simplysmart\Providers\SimplysmartServiceProvider;

/**
 * Artykuły simplysmart pod `/artykuly/<tytuł>` (silnik polygonu, docs/artykuly.md). Wartość to człon adresu z tytułu
 * i nazwa widoku treści (`resources/views/articles/content/<wartość>.blade.php`) oraz katalogu obrazów
 * (`public/articles/<wartość>/`).
 */
enum Article: string implements PublicArticle
{
    case Honeypot = 'honeypot-czyli-cyfrowa-pulapka-na-hakerow';
    case TajemnicaPustejSkrzynki = 'tajemnica-pustej-skrzynki';

    public function slug(): string
    {
        return $this->value;
    }

    public function title(): string
    {
        return match ($this) {
            self::Honeypot => 'Honeypot, czyli cyfrowa pułapka na hakerów',
            self::TajemnicaPustejSkrzynki => 'Tajemnica Pustej Skrzynki',
        };
    }

    public function topic(): string
    {
        return match ($this) {
            self::Honeypot => 'Bezpieczeństwo',
            self::TajemnicaPustejSkrzynki => 'Formularze i IT',
        };
    }

    public function lead(): string
    {
        return match ($this) {
            self::Honeypot => 'Jak wcześniej dowiedzieć się, że ktoś próbuje włamać się do firmy? Można zostawić mu fałszywy sejf podłączony do alarmu.',
            self::TajemnicaPustejSkrzynki => 'Klient kliknął „Wyślij” i nigdy nie dostał odpowiedzi. Wiadomość nie dotarła, a nikt nie wie dlaczego. Jak zaprojektować formularz kontaktowy po biznesowemu, bezpiecznie i bez gubienia zgłoszeń.',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Honeypot => 'Jak wcześniej dowiedzieć się o ataku na firmę? Prosto o tym, czym jest honeypot, co daje i jak go bezpiecznie wdrożyć.',
            self::TajemnicaPustejSkrzynki => 'Jak bezpiecznie obsłużyć formularz kontaktowy na stronie WWW w PHP: zapis w bazie, SMTP, kolejka, ochrona przed botami, CSRF i checklista dla IT.',
        };
    }

    public function publishedAt(): string
    {
        return match ($this) {
            self::Honeypot => '2026-12-08',
            self::TajemnicaPustejSkrzynki => '2026-12-15',
        };
    }

    public function readingMinutes(): int
    {
        return match ($this) {
            self::Honeypot => 4,
            self::TajemnicaPustejSkrzynki => 6,
        };
    }

    public function hashtags(): array
    {
        return match ($this) {
            self::Honeypot => ['Honeypot', 'Cyberbezpieczeństwo', 'BezpieczeństwoIT', 'Polygon', 'simplysmart'],
            self::TajemnicaPustejSkrzynki => ['FormularzKontaktowy', 'BezpieczeństwoIT', 'PHP', 'Polygon', 'simplysmart'],
        };
    }

    public function coverAlt(): string
    {
        return match ($this) {
            self::Honeypot => 'Pszczelarz w serwerowni z palcem na ustach. Napis: Zwabiamy boty w honeypoty.',
            self::TajemnicaPustejSkrzynki => 'Sherlock Holmes i doktor Watson z lupą nad skrzynką pocztową w gabinecie z tablicą śledczą. Napis: Tajemnica Pustej Skrzynki.',
        };
    }

    /** PDF z checklistą i artykułem w `public/articles/<slug>/` (simplysmart:articles:pdf). */
    public function pdfFile(): string
    {
        return match ($this) {
            self::Honeypot => 'checklista-honeypot.pdf',
            self::TajemnicaPustejSkrzynki => 'checklista-tajemnica-pustej-skrzynki.pdf',
        };
    }

    /** Ścieżka PDF z wersją z czasu zmiany pliku, żeby przeglądarka nie podała starego PDF z pamięci podręcznej. */
    public function pdfPath(): string
    {
        $file = SimplysmartServiceProvider::ROOT . '/public/articles/' . $this->value . '/' . $this->pdfFile();

        return $this->imagePath($this->pdfFile()) . '?v=' . (is_file($file) ? filemtime($file) : 0);
    }

    public function contentView(): string
    {
        return SimplysmartServiceProvider::PACKAGE . '::articles.content.' . $this->value;
    }

    public function imagePath(string $file): string
    {
        return 'vendor/' . SimplysmartServiceProvider::PACKAGE . '/articles/' . $this->value . '/' . $file;
    }
}
