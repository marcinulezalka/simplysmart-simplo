# Changelog

Format: [Keep a Changelog](https://keepachangelog.com/pl/1.1.0/), wersje: [SemVer](https://semver.org/lang/pl/).

## [Unreleased]

### Added

- Przełącznik strony powitalnej `SIMPLYSMART_WELCOME` (config `simplysmart.welcome.enabled`, domyślnie włączona):
  wyłączona zostawia `/` innej paczce, np. witrynie sklepu na jej środowisku. Włączona też ustępuje, gdy `/` zajęła
  już nazwana trasa innej paczki (np. tablica TV aptis z `APTIS_TVBOARD_HOME=true`).
- Strona powitalna `/` (`simplysmart.welcome`): film Polygon na całym ekranie, po nim przejście na `/artykuly`;
  przyciski „Włącz dźwięk” i „Pomiń film”, pasy obok filmu w kolorze krawędzi klatki, bez sesji i ciasteczek.
- Paczka z treściami simplysmart na silniku artykułów polygonu: artykuł „Honeypot, czyli cyfrowa pułapka na hakerów”
  (`/artykuly/honeypot-czyli-cyfrowa-pulapka-na-hakerow`) z okładką, podglądem linku, diagramem i hashtagami oraz PDF
  z checklistą pytań do działu IT (klikalne pola wyboru) i artykułem (komenda `simplysmart:articles:pdf`).
