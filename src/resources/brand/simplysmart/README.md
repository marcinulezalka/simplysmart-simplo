# Marka simplysmart

Źródła marki firmy simplysmart. To źródła, nie zasoby serwisu: paczka ich nie serwuje, a do widoków,
maili i dokumentów trafiają ich kopie. Zasady użycia wspólne dla wszystkich marek: [../shared/README.md](../shared/README.md).

## Zawartość

| Plik | Do czego |
| --- | --- |
| `logo/simplysmart.svg` | wzorzec logotypu (wektor, czarny `#000000`). Z niego powstają wszystkie pozostałe wersje |
| `logo/simplysmart-on-wcag-contrast.svg` | logo w tuszu `#ffff00` (żółć) — wariant trybu `wcag-contrast` (tło czarne), patrz [../shared/README.md#dostepnosc](../shared/README.md#dostepnosc) |
| `logo/png/simplysmart-on-light-{800,1600,2400}.png` | logo czarne, na jasne tło: maile, dokumenty, prezentacje |
| `logo/png/simplysmart-on-dark-{800,1600,2400}.png` | logo białe, na ciemne tło |
| `logo/v1/*` | poprzednia wersja logo (2024–2026, przed sygnetem Mole): `simplysmart-logo.{svg,png}` (500×103), `simplysmart-sygnet.png` i `simplysmart-avatar.png` (400×400), `simplysmart-favicon.{ico,png}` (400×400 / wielorozmiarowy `.ico`), `simplysmart-email.png` (500×103). Zachowane do podpisów w archiwalnej korespondencji — nie używaj w nowych materiałach |
| `icon/simplysmart-mark-mole-on-dark.png` | sygnet „S”, biały, na ciemne tło; 1024×1024, przezroczyste tło |
| `icon/simplysmart-mark-mole-on-light.png` | sygnet „S”, czarny, na jasne tło; 1024×1024, przezroczyste tło |
| `icon/favicon.svg` | favicon strony (dwukolorowa wersja sygnetu, `#006A63` + biel) |
| `icon/favicon-32.png` | favicon, fallback bez obsługi SVG; 32×32 |
| `icon/apple-touch-icon.png` | ikona do ekranu głównego iOS/iPadOS; 180×180 |

Nazwy `on-light` / `on-dark` mówią o **tle**, na którym logo stoi, nie o kolorze logo.

## Sygnet

Litera „S” w stylu kroju Mole (Myles Hunt Design): dwie grube kreski z zaokrąglonymi końcami,
z gradientem wzdłuż kreski — górna ciemnieje na łuku i chowa się pod środkową belką, dolna belka
zanika w lewo. Narysowana od nowa na podstawie plakatu kroju, nie wyjęta z pliku fontu. Przed
użyciem jako znak towarowy sprawdź licencję kroju albo odróżnij literę od oryginalnego glifu.

## Kolory

| Nazwa | HEX | Token CSS | Kontrast do czerni/bieli |
| --- | --- | --- | --- |
| Czerń | `#000000` | `--ss-black` | 21:1 (na bieli) |
| Biel | `#ffffff` | `--ss-white` | 21:1 (na czerni) |
| Żółć (`wcag-contrast`) | `#ffff00` | `--ss-wcag-contrast` | 19,6:1 (na czerni) |

Logo w wersji standardowej występuje tylko w czerni albo bieli — bez gradientów, cieni i innych kolorów.
Wariant `wcag-contrast` to jedyny dopuszczony wyjątek, na potrzeby trybu dużego kontrastu —
patrz [../shared/README.md](../shared/README.md).
