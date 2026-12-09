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

return [

    /*
     * Strona powitalna na `/` (routes/root.php, po trasach aplikacji). Wyłączona (`SIMPLYSMART_WELCOME=false`) na
     * środowisku, na którym `/` należy do innej paczki, np. witryna sklepu. Nazwana trasa `/` innej paczki
     * zarejestrowana wcześniej (np. tablica TV aptis z `APTIS_TVBOARD_HOME=true`) wygrywa także przy włączonej.
     */
    'welcome' => [
        'enabled' => (bool) env('SIMPLYSMART_WELCOME', true),
    ],
];
