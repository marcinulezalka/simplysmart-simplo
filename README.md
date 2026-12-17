# simplysmart/simplysmart

Prywatna paczka z treściami firmy simplysmart. Na razie publiczne artykuły `/artykuly/<tytuł>`: polygon daje stronę,
trasę i style (`simplysmart/polygon`, docs/artykuly.md), a ta paczka treść i obrazy.

## Strona powitalna

Trasa `/` (`simplysmart.welcome`, `src/routes/root.php`) zastępuje stronę startową projektu: film Polygon
(`src/public/welcome/polygon.mp4`) na całym ekranie, po jego końcu przejście na `/artykuly`. Bez dźwięku na start
(wymóg autoodtwarzania), z przyciskami „Włącz dźwięk” i „Pomiń film…”; przy `prefers-reduced-motion` film nie startuje
sam. Provider ładuje trasę po trasach aplikacji (`booted`), więc wygrywa z `/` z `routes/web.php` projektu.
`SIMPLYSMART_WELCOME=false` (config `simplysmart.welcome.enabled`) wyłącza trasę — na środowisku, na którym `/` należy do
innej paczki (np. witryna sklepu przy `SHOP_STOREFRONT=true`). Włączona też ustępuje nazwanej trasie `/` innej paczki
zarejestrowanej wcześniej (np. tablica TV aptis przy `APTIS_TVBOARD_HOME=true`) — zastępuje tylko stockową, bezimienną
trasę `/` projektu.

## Instalacja w projekcie

Paczka jest prywatna, więc projekt dodaje ją przez `private-packages.json` (polygon, docs/deploy.md → „Paczki prywatne”):

```json
{"require": {"simplysmart/simplysmart": "@dev"}}
```

Potem `composer private:install` i `php artisan polygon:assets` (symlink `public/vendor/simplysmart`).

## Nowy artykuł

1. Przypadek w `Articles\Article`: wartość to tytuł jako slug (`Str::slug()`), teksty w metodach.
2. Treść: `src/resources/views/articles/content/<slug>.blade.php` (diagramy w `articles/diagrams/`), hashtagi w `hashtags()`.
3. Obrazy w `src/public/articles/<slug>/`: `cover.jpg` (864 × 1152) i `og.jpg` (1200 × 630, podgląd linku).

## PDF artykułu

Checklista i artykuł w jednym PDF (`Article::pdfFile()`, link „Pobierz checklistę PDF” w treści): widok
`src/resources/views/articles/pdf/<slug>.blade.php`, plik w `src/public/articles/<slug>/` i w repozytorium. Po zmianie
treści albo stylów zbuduj go z projektu (Chromium bez interfejsu). Kwadraty checklisty na stronie 1 dostają klikalne
pola wyboru (AcroForm) z `bin/pdf-checkboxes.php`, który używa zależności deweloperskich paczki (`tecnickcom/tcpdf`,
`setasign/fpdi`), więc w katalogu paczki musi być `composer install`:

```bash
php artisan simplysmart:articles:pdf <slug> --chrome=/snap/bin/chromium   # --url=https://simplysmart.pl (stopka)
```

## Marki

Źródła graficzne marek (simplysmart, polygon) i wspólny system projektowy (logo, dostępność WCAG, kroje,
kolory motywu): `src/resources/brand/README.md`.

## Testy

`tests/Integration` uruchamiane z projektu:
`php artisan test --compact vendor/simplysmart/simplysmart/tests/Integration/Articles/ArticlesTest.php`.
Bramka paczki: `composer check` (Pint, PHPStan max).
