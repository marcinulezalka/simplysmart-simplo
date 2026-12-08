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

/*
 * Strona powitalna witryny (`/`): film Polygon, a po nim przejście na artykuły (`/artykuly`). Trasa zastępuje `/`
 * projektu, bo provider ładuje ją po trasach aplikacji; bez middleware, więc bez sesji i ciasteczek.
 */
Route::view('/', 'simplysmart::welcome.show')->name('simplysmart.welcome');
