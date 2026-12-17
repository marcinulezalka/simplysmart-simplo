# System projektowy — część wspólna

Reguły i tokeny wspólne dla wszystkich marek przechowywanych w `resources/brand/` ([simplysmart](../simplysmart/README.md),
[polygon](../polygon/README.md)). Reguły specyficzne dla jednej marki (sygnet, konstrukcja liter, pliki) zostają
w jej własnym `README.md`.

- [Zasady użycia logo](#zasady-uzycia-logo)
- [Dostępność (WCAG)](#dostepnosc)
- [Kroje czcionek](#kroje-czcionek)
- [Kolory motywu i tokeny](#kolory-motywu)

<a name="zasady-uzycia-logo"></a>
## Zasady użycia logo

- Na stronie używaj SVG osadzonego inline z `fill="currentColor"`, żeby logo przyjmowało kolor tekstu i samo
  przełączało się z motywem (plik bazowy marki, np. `polygon/logo/polygon.svg`; simplysmart na razie ma tylko
  wariant w stałym tuszu — przy osadzaniu inline nadpisz `fill` na `currentColor` w kopii).
- PNG tylko tam, gdzie SVG nie działa (maile, dokumenty, metadane OG). Wybierz najmniejszy rozmiar, który
  w docelowym miejscu ma co najmniej 2× piksele szerokości wyświetlania (gęstość Retina/HiDPI).
- Logo jako element graficzny niosący znaczenie (nie czysto dekoracyjny) musi mieć kontrast co najmniej
  3:1 do sąsiadującego tła — WCAG 2.2, kryterium 1.4.11 *Non-text Contrast* (poziom AA). Stąd pary
  `on-light` / `on-dark`: nazwa mówi o **tle**, na którym logo stoi, nie o kolorze samego logo.
- Wokół logo zostaw wolne pole co najmniej wysokości kropki nad „i” własnego liternictwa marki.
- Nie rozciągaj, nie obracaj i nie zmieniaj proporcji logo. Nie dodawaj cieni ani gradientów poza tymi, które
  marka ma już zdefiniowane we własnym `README.md`.
- Logo użyte jako link (np. powrót na stronę główną) ma dotykowy obszar co najmniej 24×24 px CSS — patrz
  [Dostępność](#dostepnosc).

<a name="dostepnosc"></a>
## Dostępność (WCAG)

WCAG 2.2 definiuje trzy poziomy zgodności: **A** (minimum, wymogi bez progu liczbowego na kontrast), **AA**
(poziom bazowy motywów `simplysmart/polygon` — szerzej w `vendor/simplysmart/polygon/preview/wcag.md`) i
**AAA** (najwyższy, nie jako wymóg całej strony, ale dla pojedynczych elementów, którym zależy na
maksymalnej czytelności).

### Kontrast tekstu i grafiki

| Kryterium | Poziom | Tekst zwykły | Tekst duży (≥24px albo ≥18,66px pogrubiony) |
| --- | --- | --- | --- |
| 1.4.3 Contrast (Minimum) | AA | 4,5:1 | 3:1 |
| 1.4.6 Contrast (Enhanced) | AAA | 7:1 | 4,5:1 |
| 1.4.11 Non-text Contrast | AA | 3:1 (ikony, logo-jako-znaczenie, obrysy kontrolek) | — |

Poziom A nie ma własnego progu kontrastu — próg pojawia się dopiero w AA (1.4.3) i rośnie w AAA (1.4.6).

### Wariant `wcag-contrast` (żółto-czarny)

Motyw dużego kontrastu aplikacji (`Simplysmart\Polygon\Enums\ColorTheme::WcagContrast`, wymóg AAA: 7:1) ma
ciemne, prawie czarne powierzchnie (`--md-sys-color-surface-container-lowest: #000000` w
`vendor/simplysmart/polygon/src/resources/scss/polygon/wcag-contrast/theme.scss`). Logo w tym trybie dostaje
osobny wariant tuszu zamiast zwykłej czerni/bieli: **żółć `#ffff00` na czerni**.

| Para | Współczynnik kontrastu | Wymóg |
| --- | --- | --- |
| `#ffff00` na `#000000` | 19,6:1 | AAA to 7:1 — nadwyżka celowa: tekst/logo musi zostać czytelne nawet przy gorszych warunkach ekranu (odblask, niska jasność) |
| `#000000` na `#ffffff` (`on-light`) | 21:1 | AAA 7:1 |
| `#ffffff` na `#000000` (`on-dark`) | 21:1 | AAA 7:1 |

Współczynnik liczony wzorem WCAG (luminancja względna sRGB, `(L1 + 0.05) / (L2 + 0.05)`). Plik marki:
`<brand>/logo/<brand>-on-wcag-contrast.svg`.

### Rozmiar celu dotyku

| Kryterium | Poziom | Minimalny cel |
| --- | --- | --- |
| 2.5.8 Target Size (Minimum) | AA | 24×24 px CSS |
| 2.5.5 Target Size (Enhanced) | AAA | 44×44 px CSS |

Wzorzec Material Design 3 używany w `polygon` idzie dalej niż wymóg AA i stawia przyciski/ikony na 48×48 px —
patrz `vendor/simplysmart/polygon/preview/wcag.md#target`.

<a name="kroje-czcionek"></a>
## Kroje czcionek

| Krój | Licencja | Gdzie |
| --- | --- | --- |
| Roboto Flex (zmiennoprzecinkowy) | Apache 2.0 | czcionka interfejsu `polygon` (`@font-face` w `theme.scss`) |
| Red Hat Mono Medium | SIL OFL 1.1 | źródło liter logotypu „polygon” (wygenerowane programowo, nie osadzone jako czcionka strony) |
| Mole (Myles Hunt Design) | do sprawdzenia przed użyciem jako znak towarowy | inspiracja sygnetu „S” simplysmart — litera narysowana od nowa, nie wyjęta z pliku fontu |

Krój interfejsu (`Roboto Flex`) i kroje źródłowe logotypów (Red Hat Mono, Mole) to osobne warstwy: strona nie
ładuje Red Hat Mono ani Mole jako czcionek WWW — tylko jako źródło konstrukcji liter logo, zapisanych już jako
krzywe SVG.

<a name="kolory-motywu"></a>
## Kolory motywu i tokeny

Pełny system kolorów interfejsu (role Material Design 3, tryby `light`/`dark`/`wcag`/`wcag-contrast`, tabela
tokenów `--md-sys-color-*`) jest już udokumentowany w `simplysmart/polygon` i to on jest źródłem prawdy —
`vendor/simplysmart/polygon/preview/colors.md`. Tutaj tylko tokeny samej marki (nie interfejsu):

| Token | Wartość | Użycie |
| --- | --- | --- |
| `--ss-black` | `#000000` | tusz logo na jasnym tle |
| `--ss-white` | `#ffffff` | tusz logo na ciemnym tle |
| `--ss-wcag-contrast` | `#ffff00` | tusz logo w trybie `wcag-contrast` |

### `theme-color`

Meta tag `<meta name="theme-color">` (kolor paska przeglądarki/PWA) dobierz do tła strony, nie do koloru
marki — np. `#f5f5f7` dla strony w stylistyce Apple Design (tło `--bg`), `#EEF1F2` dla jasnej strony
Material Design 3 (`vendor/simplysmart/polygon/.../prelaunch.blade.php`). Marka sama nie narzuca jednego
`theme-color` — narzuca go layout strony.
