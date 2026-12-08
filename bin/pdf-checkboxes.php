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

/*
 * Pola wyboru (AcroForm) na stronie 1 PDF artykułu (Console\Commands\BuildArticlePdf): kopiuje strony PDF z Chromium
 * (FPDI) i kładzie na nich klikalne checkboxy TCPDF w miejscach narysowanych kwadratów. Zależności deweloperskie
 * paczki (tecnickcom/tcpdf, setasign/fpdi), więc działa z vendor/ paczki: `composer install` w jej katalogu.
 *
 * Użycie: php bin/pdf-checkboxes.php <wejście.pdf> <wyjście.pdf> <pola.json>
 * pola.json: [{"page": 1, "x": mm, "y": mm, "size": mm, "name": "..."}, …] (x, y — lewy górny róg w mm od rogu strony)
 */

use setasign\Fpdi\Tcpdf\Fpdi;

$autoload = __DIR__ . '/../vendor/autoload.php';

if ($argc !== 4 || ! is_file($autoload)) {
    fwrite(STDERR, is_file($autoload) ? "Użycie: php bin/pdf-checkboxes.php <wejście.pdf> <wyjście.pdf> <pola.json>\n" : "Brak vendor/ paczki: uruchom composer install w jej katalogu.\n");
    exit(2);
}

require $autoload;

[, $input, $output, $fieldsFile] = $argv;
$fields = json_decode((string) file_get_contents($fieldsFile), true, flags: JSON_THROW_ON_ERROR);

$pdf = new Fpdi('P', 'mm');
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(false);
$pdf->SetCreator('simplysmart');
$pdf->setFormDefaultProp(['lineWidth' => 0, 'borderStyle' => 'solid', 'textColor' => [16, 160, 106]]);
$pdf->SetTextColor(16, 160, 106);
$pages = $pdf->setSourceFile($input);

for ($page = 1; $page <= $pages; $page++) {
    $template = $pdf->importPage($page);
    $size = $pdf->getTemplateSize($template);
    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
    $pdf->useTemplate($template);

    foreach (is_array($fields) ? $fields : [] as $field) {
        if (is_array($field) && ($field['page'] ?? 0) === $page) {
            $pt = (float) $field['size'] * $pdf->getScaleFactor();
            // Wygląd pola: zaznaczone — zielony ptaszek w narysowanym kwadracie, niezaznaczone — nic (kwadrat jest na stronie).
            $check = sprintf('q 0.063 0.627 0.416 RG %F w 1 J 1 j %F %F m %F %F l %F %F l S Q', $pt * 0.12, $pt * 0.22, $pt * 0.52, $pt * 0.42, $pt * 0.3, $pt * 0.8, $pt * 0.74);
            $pdf->CheckBox((string) $field['name'], (float) $field['size'], false, [], ['ap' => ['n' => ['Yes' => $check, 'Off' => 'q Q']], 'mk' => ['ca' => '4']], 'Yes', (float) $field['x'], (float) $field['y']);
        }
    }
}

$pdf->Output($output, 'F');
