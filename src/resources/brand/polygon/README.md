# Marka polygon

Źródła logotypu „polygon” (silnik, na którym stoi simplysmart). To źródła, nie zasoby serwisu — paczka
`simplysmart/polygon` serwuje własne kopie tych plików ze swojego `resources/brand/`. Zasady użycia wspólne
dla wszystkich marek: [../shared/README.md](../shared/README.md).

## Zawartość

| Plik | Do czego |
| --- | --- |
| `logo/polygon.svg` | logotyp w kolorze tekstu (`fill="currentColor"`) — do osadzenia inline, sam przełącza się z motywem |
| `logo/polygon-on-light.svg` | logotyp czarny (`#000000`), na jasne tło |
| `logo/polygon-on-dark.svg` | logotyp biały (`#ffffff`), na ciemne tło |
| `logo/polygon-on-wcag-contrast.svg` | logotyp w tuszu `#ffff00`, wariant trybu `wcag-contrast` (tło czarne) |

## Konstrukcja

Zapis małą literą: „polygon”, nie „Polygon”. Litery krojem Red Hat Mono Medium (SIL OFL 1.1), siatka o stałej
szerokości znaku jak w kroju (600/1000 em) — w miejscu „y” kontur błyskawicy `lucide:zap` (licencja ISC), bez
wypełnienia, między „l” i „g”, ta sama pozycja (`translate(1749.2 196.6) scale(32.7)`) niezależnie od reszty
napisu. Litery wygenerowane programowo z pliku fontu (nie ręcznie rysowane krzywe) — `opentype.js`, litera po
literze na siatce co 600 jednostek, origin w (0,0), odbite do układu SVG (y w dół) względem górnej linii
pochodzącej z wysokości „l” (727 jednostek).

## Tryby kolorystyczne

Trzy pliki (`on-light`, `on-dark`, `on-wcag-contrast`) to tusz w kolorze stałym dla osadzenia jako `<img>` lub
tła; plik bazowy (`polygon.svg`, `currentColor`) wystarcza wszędzie, gdzie logo stoi w tekście HTML i może
przyjąć kolor otoczenia — w tym przypadku **nie** trzeba dodatkowego pliku na tryb `wcag-contrast`, kolor
nadaje CSS zgodnie z aktywnym motywem (`data-theme`, tryby opisane w `vendor/simplysmart/polygon/preview/colors.md#modes`).
