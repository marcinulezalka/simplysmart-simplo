# Changelog

Format: [Keep a Changelog](https://keepachangelog.com/pl/1.1.0/), wersje: [SemVer](https://semver.org/lang/pl/).

## [Unreleased]

### Changed

- Paczka przemianowana z `simplysmart/simplysmart` na `simplysmart/simplo` (repo
  `marcinulezalka/simplysmart-simplo`): tożsamość pakietu — namespace `Simplysmart\Simplo`, `SimploServiceProvider`,
  config `simplo.php`, widoki `simplo::`, trasy `simplo.*`, komenda `simplo:articles:pdf`, assety
  `public/vendor/simplo/`. Firma simplysmart i branding w `resources/brand/simplysmart/` zostają bez zmian — to był
  pakiet, nie marka. Zmienna środowiskowa `SIMPLYSMART_WELCOME` zostaje pod starą nazwą (już ustawiona na configach
  wdrożeniowych innych projektów).

### Added

- Przełącznik strony powitalnej `SIMPLYSMART_WELCOME` (config `simplo.welcome.enabled`, domyślnie włączona):
  wyłączona zostawia `/` innej paczce, np. witrynie sklepu na jej środowisku. Włączona też ustępuje, gdy `/` zajęła
  już nazwana trasa innej paczki (np. tablica TV aptis z `APTIS_TVBOARD_HOME=true`).
- Strona powitalna `/` (`simplo.welcome`): film Polygon na całym ekranie, po nim przejście na `/artykuly`;
  przyciski „Włącz dźwięk” i „Pomiń film”, pasy obok filmu w kolorze krawędzi klatki, bez sesji i ciasteczek.
- Paczka z treściami simplysmart na silniku artykułów polygonu: artykuł „Honeypot, czyli cyfrowa pułapka na hakerów”
  (`/artykuly/honeypot-czyli-cyfrowa-pulapka-na-hakerow`) z okładką, podglądem linku, diagramem i hashtagami oraz PDF
  z checklistą pytań do działu IT (klikalne pola wyboru) i artykułem (komenda `simplo:articles:pdf`).
- Artykuł „Tajemnica Pustej Skrzynki” (`/artykuly/tajemnica-pustej-skrzynki`) o formularzu kontaktowym na stronie WWW
  po biznesowemu: trzy warianty wizualne do podglądu (`?propozycja=md3|flux|apple` — Material Design 3, Flux, Apple
  Design) i trzy motywy okładki (`?motyw=holmes|kosmos|biuro`), interaktywna checklista dla IT oraz PDF z checklistą
  i artykułem.
- Strona `/skrzynka-bez-dna` (`simplo.landing.skrzynka-bez-dna`, trasy paczki w `src/routes/landing.php` za
  middleware `RequirePublicSite` polygonu): samodzielna strona lądowania w wariancie Apple Design / motyw „biuro”
  tego samego artykułu, bez sesji i ciasteczek.
- Globalny magazyn źródeł marek `src/resources/brand/`, podzielony per brand (`simplysmart/`, `polygon/`) z
  częścią wspólną w `shared/`: zasady użycia logo, dostępność (WCAG A/AA/AAA, w tym wariant dużego kontrastu
  żółto-czarnego `#ffff00` na `#000000`, 19,6:1), kroje czcionek i tokeny kolorów motywu. Nowe pliki logo
  `*-on-wcag-contrast.svg` dla simplysmart i polygon.
