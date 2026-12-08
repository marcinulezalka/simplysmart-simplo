{{-- PDF artykułu o honeypotach (Console\Commands\BuildArticlePdf): strona 1 to checklista pytań do działu IT, dalej
artykuł z okładką i diagramem. Stopka na każdej stronie: znak Polygon i adres witryny. $article: Articles\Article,
$siteUrl, $styles (CSS polygonu), $cover (okładka jako data URI). --}}
@php
    $articleUrl = $siteUrl . '/artykuly/' . $article->slug();
    $site = preg_replace('#^https?://#', 'www.', $siteUrl);
    // Znak Polygon z zieloną błyskawicą (kontur w miejscu „y”): w nagłówku inline, w stopce strony jako obraz, bo
    // margines @page przyjmuje tylko obraz.
    $logoSvg = (string) preg_replace('/stroke="#000000"/', 'stroke="#10a06a"', (string) file_get_contents(\Simplysmart\Polygon\Providers\PolygonServiceProvider::ROOT . '/resources/brand/logo/polygon-on-light.svg'), 1);
    $logo = 'data:image/svg+xml;base64,' . base64_encode((string) preg_replace('/width="[^"]*" height="[^"]*"/', 'width="72" height="17"', $logoSvg, 1));
    $checklist = [
        'Wiedza o atakach' => [
            'Czy wiemy, kto i jak próbuje dostać się do naszych systemów?',
            'Czy widzimy próby logowania, skanowanie i inne podejrzane zdarzenia z ostatniego miesiąca?',
            'Które systemy są najbardziej narażone: sklep, portal klienta, panel administratora, poczta?',
        ],
        'Alarmy i reakcja' => [
            'Kto odbiera alarmy i co robi po ich otrzymaniu?',
            'Czy alarmy z pułapki trafią tam, gdzie pozostałe alerty bezpieczeństwa?',
            'Ile czasu mija od alarmu do reakcji, także w nocy i w weekend?',
        ],
        'Bezpieczeństwo pułapki' => [
            'Czy pułapka byłaby całkowicie oddzielona od danych klientów i firmowej sieci?',
            'Czy ma ograniczone połączenia z internetem, żeby nie posłużyła do ataków na innych?',
            'Czy po ataku da się ją szybko przywrócić do czystego stanu, np. razem z wdrożeniem aplikacji?',
        ],
        'Nadzór i koszty' => [
            'Kto będzie ją aktualizował i nadzorował?',
            'Jak zapobiegniemy automatycznemu blokowaniu zwykłych klientów?',
            'Jakie inne zabezpieczenia mamy obok niej: zapory, aktualizacje, testy, ograniczone dostępy?',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="pl" data-theme="light" data-font-size="default">
<head>
    <meta charset="utf-8">
    <title>{{ $article->title() }}: checklista dla działu IT — Polygon</title>
    <style>{!! $styles !!}</style>
    <style>
        @page {
            size: A4;
            margin: 14mm 16mm 20mm;
            @bottom-left { content: url("{{ $logo }}"); vertical-align: middle; }
            @bottom-right { content: "{{ $site }}  ·  " counter(page) " / " counter(pages); vertical-align: middle; color: #5f6368; font: 8.5pt Roboto, Arial, sans-serif; }
        }
        html, body.pg-body { background: #fff; }
        body { margin: 0; color: var(--md-sys-color-on-surface); font-size: 10.5pt; line-height: 1.5; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .pdf-page { display: flex; flex-direction: column; height: 262mm; break-after: page; }
        .pdf-brand svg { height: 7mm; width: auto; }
        .pdf-kicker { margin: 6mm 0 1.5mm; color: var(--md-sys-color-primary); font-size: 9pt; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
        h1 { margin: 0 0 2.5mm; font-size: 21pt; font-weight: 400; line-height: 1.15; }
        .pdf-intro { margin: 0 0 4.5mm; font-size: 9.5pt; color: var(--md-sys-color-on-surface-variant); }
        .pdf-group { margin: 0 0 3mm; padding: 2.5mm 5mm; font-size: 9.5pt; line-height: 1.4; border-radius: 4mm; background: var(--md-sys-color-surface-container-low); break-inside: avoid; }
        .pdf-group h2 { margin: 0 0 1mm; font-size: 11pt; font-weight: 600; }
        .pdf-group ul { margin: 0; padding: 0; list-style: none; }
        .pdf-group li { display: flex; gap: 3mm; margin: 1mm 0; }
        .pdf-box { flex: none; width: 4mm; height: 4mm; margin-top: 0.6mm; border: 1.5px solid var(--md-sys-color-primary); border-radius: 1mm; }
        .pdf-notes { display: flex; flex: 1; flex-direction: column; margin-top: 3mm; color: var(--md-sys-color-on-surface-variant); font-size: 9pt; }
        /* Linie jako powtarzany obraz tła: wypełniają resztę strony 1 i nie przelewają się na stronę 2 (druk dzieli bloki, ale nie tło). */
        .pdf-notes div { flex: 1; background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='26.46'%3E%3Cline x1='0' y1='26' x2='10' y2='26' stroke='%23c4c7c5' stroke-width='1'/%3E%3C/svg%3E") left top / 100% 7mm repeat-y; }
        .pdf-article .pg-article__hero { grid-template-columns: minmax(0, 1fr) 52mm; gap: 8mm; padding: 0; }
        .pdf-article .pg-article__intro { padding: 0; gap: 3mm; }
        .pdf-article h1 { font-size: 20pt; }
        .pdf-article .pg-article__lead { font-size: 11pt; }
        .pdf-article .pg-article__hero img { box-shadow: none; border-radius: 3mm; }
        .pdf-article .pg-article__text { padding: 6mm 0 0; }
        .pdf-article .pg-article__text > h2 { margin: 6mm 0 2mm; font-size: 14pt; break-after: avoid; }
        .pdf-article .pg-article__text table { font-size: 9pt; }
        .pdf-article .pg-article__figure, .pdf-article table, .pdf-article li { break-inside: avoid; }
        .pdf-article .pg-iso { mask-image: none; }
        .pdf-article .pg-iso .atk, .pdf-article .pg-iso .ans { animation: none; }
        .pdf-article .pg-article__download { display: none; }
    </style>
</head>
<body class="pg-body">
    <section class="pdf-page">
        <div class="pdf-brand">{!! $logoSvg !!}</div>
        <p class="pdf-kicker">Checklista dla działu IT lub dostawcy</p>
        <h1>Honeypot w Twojej firmie: o co zapytać?</h1>
        <p class="pdf-intro">Zaznacz pytania, na które macie już jasną odpowiedź. Każde puste pole to temat na rozmowę z działem IT albo dostawcą, zanim uruchomicie pułapkę. Cały artykuł znajdziesz na kolejnych stronach i pod adresem <a href="{{ $articleUrl }}">{{ preg_replace('#^https?://#', '', $articleUrl) }}</a>.</p>
        @foreach ($checklist as $group => $questions)
            <div class="pdf-group">
                <h2>{{ $group }}</h2>
                <ul>
                    @foreach ($questions as $question)
                        <li><span class="pdf-box"></span><span>{{ $question }}</span></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
        <div class="pdf-notes">Notatki<div></div></div>
    </section>

    <article class="pg-article pdf-article">
        <header class="pg-article__hero">
            <div class="pg-article__intro">
                <span class="pg-badge">{{ $article->topic() }}</span>
                <h1>{{ $article->title() }}</h1>
                <p class="pg-article__lead">{{ $article->lead() }}</p>
                <p class="pg-article__meta">{{ \Illuminate\Support\Carbon::parse($article->publishedAt())->locale('pl')->translatedFormat('j F Y') }} · {{ $article->readingMinutes() }} min czytania</p>
            </div>
            <img src="{{ $cover }}" alt="{{ $article->coverAlt() }}">
        </header>
        <div class="pg-article__text">
            @include($article->contentView())
            <p class="pg-article__tags">
                @foreach ($article->hashtags() as $hashtag)
                    <span>#{{ $hashtag }}</span>
                @endforeach
            </p>
        </div>
    </article>
    <script>
        // Położenie kwadratów strony 1 dla pól wyboru PDF (Console\Commands\BuildArticlePdf::checkboxes()).
        addEventListener('load', () => {
            const page = document.querySelector('.pdf-page').getBoundingClientRect();
            document.documentElement.dataset.boxes = JSON.stringify([...document.querySelectorAll('.pdf-box')].map((box) => {
                const rect = box.getBoundingClientRect();
                return { x: rect.left - page.left, y: rect.top - page.top, size: rect.width };
            }));
        });
    </script>
</body>
</html>
