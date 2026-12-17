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

use Illuminate\Support\Facades\Route;
use Simplysmart\Polygon\Http\Middleware\RequirePublicSite;

Route::middleware(RequirePublicSite::class)->group(static function (): void {
    Route::view('skrzynka-bez-dna', 'simplysmart::landing.skrzynka-bez-dna')
        ->name('simplysmart.landing.skrzynka-bez-dna');
});
