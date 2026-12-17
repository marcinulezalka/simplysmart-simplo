@php
    $article = \Simplysmart\Simplysmart\Articles\Article::TajemnicaPustejSkrzynki;
    $articleUrl = route(\Simplysmart\Polygon\Http\Controllers\Articles\ShowArticleController::ROUTE, [
        'article' => $article->slug(),
        'propozycja' => 'apple',
        'motyw' => 'biuro',
    ]);
    $articlesIndexUrl = route(\Simplysmart\Polygon\Http\Controllers\Articles\ListArticlesController::INDEX_ROUTE);
    $pdfUrl = asset($article->pdfPath());
    $ogImage = asset($article->imagePath('og.jpg'));
@endphp
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Skrzynka bez dna? Jak zrobić formularz kontaktowy dobrze i po biznesowemu — simplysmart</title>
    <meta name="description" content="{{ $article->description() }}">
    <link rel="canonical" href="{{ url('/skrzynka-bez-dna') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Skrzynka bez dna? Formularz kontaktowy na stronie WWW">
    <meta property="og:description" content="{{ $article->description() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="theme-color" content="#f5f5f7">
    <style>
        :root {
            --bg: #f5f5f7;
            --surface: #ffffff;
            --glass: rgb(255 255 255 / 0.76);
            --text: #1d1d1f;
            --muted: #6e6e73;
            --border: rgb(0 0 0 / 0.08);
            --blue: #0071e3;
            --emerald: #059669;
            --violet: #5e35b1;
            --red: #dc2626;
            --radius: 24px;
            --shadow: 0 20px 50px -24px rgb(0 0 0 / 0.16);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Helvetica Neue', sans-serif;
            font-size: 17px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        .lp-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgb(245 245 247 / 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
        }

        .lp-nav__inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0.75rem 1.25rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .lp-brand {
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: -0.02em;
            color: var(--text);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .lp-brand__dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: var(--emerald);
        }

        .lp-nav__links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1.15rem;
            font-size: 0.88rem;
        }

        .lp-nav__links a {
            color: var(--muted);
            text-decoration: none;
            font-weight: 500;
        }

        .lp-nav__links a:hover { color: var(--text); }

        .lp-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.55rem 1.1rem;
            border-radius: 9999px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.15s ease, background-color 0.15s ease;
        }

        .lp-pill:hover { transform: translateY(-1px); }
        .lp-pill--primary { background: var(--blue); color: #fff; }
        .lp-pill--dark { background: #1d1d1f; color: #fff; }
        .lp-pill--secondary { background: #fff; color: var(--text); border-color: var(--border); }

        .lp-wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: 2rem 1.25rem 4rem;
        }

        /* HERO */
        .lp-hero {
            padding: clamp(1.75rem, 4vw, 3.25rem);
            border-radius: 32px;
            background:
                radial-gradient(circle at 10% 10%, rgb(0 113 227 / 0.09), transparent 40%),
                radial-gradient(circle at 90% 85%, rgb(5 150 105 / 0.09), transparent 42%),
                linear-gradient(180deg, #ffffff 0%, #f3f4f8 100%);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            margin-bottom: 3rem;
        }

        .lp-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
            background: rgb(0 113 227 / 0.1);
            color: #005bb5;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
        }

        .lp-letters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem 0.4rem;
            margin: 0 0 1.1rem;
        }

        .lp-letters__word {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.32rem;
            margin-right: 0.85rem;
        }

        .lp-ch {
            display: inline-grid;
            place-items: center;
            min-width: 2.65rem;
            height: 3.15rem;
            padding: 0 0.5rem;
            font-size: clamp(1.6rem, 3vw, 2.25rem);
            font-weight: 800;
            border-radius: 12px;
            box-shadow: 0 8px 18px -8px rgb(0 0 0 / 0.24);
            user-select: none;
        }

        .lp-ch--glass { background: linear-gradient(135deg, rgb(255 255 255 / 0.9), rgb(210 235 255 / 0.55)); border: 1px solid #fff; color: #0a84ff; }
        .lp-ch--diamond { background: linear-gradient(135deg, #16161a 0%, #27272d 48%, #f59e0b 51%, #16161a 55%, #111114 100%); color: #fde68a; border: 1px solid #b45309; font-family: Georgia, serif; }
        .lp-ch--botanic { background: linear-gradient(160deg, #064e3b, #10b981); color: #ecfdf5; border: 1.5px solid rgb(255 255 255 / 0.55); font-family: 'Trebuchet MS', sans-serif; }
        .lp-ch--titanium { background: linear-gradient(180deg, #f4f4f5, #d4d4d8 52%, #a1a1aa); color: #18181b; border: 1px solid #a1a1aa; font-family: ui-monospace, monospace; }
        .lp-ch--knit { background: repeating-linear-gradient(45deg, #991b1b, #991b1b 4px, #b91c1c 4px, #b91c1c 8px); color: #fff5f5; border-radius: 16px; }
        .lp-ch--ruby { background: radial-gradient(circle at 30% 25%, #fca5a5, #dc2626 55%, #7f1d1d); color: #fff; font-family: Impact, sans-serif; font-weight: 400; }
        .lp-ch--crystal { background: linear-gradient(135deg, #fff7ed, #fed7aa 45%, #fb923c); color: #9a3412; border: 1px solid #fdba74; font-style: italic; font-family: Georgia, serif; }
        .lp-ch--keycap { background: #e07a5f; color: #1d1d1f; border-bottom: 4px solid #b5543c; border-radius: 9px; font-size: clamp(1.35rem, 2.5vw, 1.85rem); }
        .lp-ch--serif { background: #fff; color: #1d1d1f; border: 1px solid rgb(0 0 0 / 0.12); font-family: 'Times New Roman', Georgia, serif; font-style: italic; }
        .lp-ch--mono { background: #18181b; color: #34d399; font-family: ui-monospace, monospace; }
        .lp-ch--outline { background: transparent; color: transparent; -webkit-text-stroke: 2px #1d1d1f; box-shadow: none; border: 1.5px dashed rgb(0 0 0 / 0.22); }
        .lp-ch--blue { background: var(--blue); color: #fff; border-radius: 9999px; }

        .lp-hero__lead {
            margin: 0 0 1.65rem;
            font-size: clamp(1.1rem, 2vw, 1.38rem);
            color: #424245;
            max-width: 50rem;
            letter-spacing: -0.01em;
        }

        /* SCENA: Email z lewej -> You're this close -> Banksy niszczarka z prawej */
        .lp-stage {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.9fr) minmax(0, 1.15fr);
            gap: 1.25rem;
            align-items: center;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 24px;
            background: var(--glass);
            border: 1px solid var(--border);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .lp-mail {
            padding: 1.1rem 1.2rem;
            border-radius: 18px;
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: 0 14px 30px -14px rgb(0 0 0 / 0.14);
        }

        .lp-mail__top {
            display: flex;
            justify-content: space-between;
            font-size: 0.78rem;
            color: var(--muted);
            padding-bottom: 0.5rem;
            margin-bottom: 0.6rem;
            border-bottom: 1px solid rgb(0 0 0 / 0.06);
        }

        .lp-mail__status { color: var(--emerald); font-weight: 600; }

        .lp-close { text-align: center; padding: 0.5rem; }
        .lp-close h2 {
            margin: 0 0 0.75rem;
            font-size: clamp(1.5rem, 2.6vw, 2.05rem);
            line-height: 1.05;
            letter-spacing: -0.03em;
        }
        .lp-close h2 span { color: var(--violet); }
        .lp-close__caliper {
            width: 120px;
            height: 36px;
            margin: 0.5rem auto;
            border-top: 3px solid var(--text);
            border-bottom: 3px solid var(--text);
            border-right: 3px solid var(--text);
            border-radius: 0 12px 12px 0;
            display: grid;
            place-items: center;
            position: relative;
        }
        .lp-close__caliper::before {
            content: "";
            position: absolute;
            left: -18px;
            right: 12px;
            top: 50%;
            border-top: 1.5px dashed var(--violet);
        }
        .lp-close__tag {
            font-size: 0.72rem;
            color: var(--muted);
            background: #f9f9fb;
            padding: 0 0.4rem;
            position: relative;
            z-index: 1;
        }

        .lp-banksy { display: flex; flex-direction: column; align-items: center; }
        .lp-banksy__frame {
            width: 100%;
            padding: 0.7rem;
            border-radius: 12px 12px 4px 4px;
            background: linear-gradient(135deg, #27272a, #18181b);
            border: 3px solid #d4af37;
            box-shadow: 0 12px 26px -12px rgb(0 0 0 / 0.35);
        }
        .lp-banksy__slot {
            padding: 0.65rem 0.75rem;
            background: #fff;
            border-radius: 4px 4px 0 0;
            font-size: 0.82rem;
            border-bottom: 3px dashed var(--red);
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }
        .lp-banksy[data-saved="true"] .lp-banksy__slot {
            border-bottom: 3px solid var(--emerald);
            border-radius: 6px;
            background: #ecfdf5;
        }
        .lp-banksy__strips {
            display: grid;
            grid-template-columns: repeat(9, minmax(0, 1fr));
            gap: 3px;
            width: 92%;
            padding-top: 2px;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .lp-banksy[data-saved="true"] .lp-banksy__strips {
            opacity: 0;
            transform: translateY(-8px);
            height: 0;
            overflow: hidden;
        }
        .lp-banksy__strip {
            background: linear-gradient(180deg, #fff 0%, #f4f4f5 65%, rgb(244 244 245 / 0) 100%);
            border-left: 1px solid rgb(0 0 0 / 0.12);
            border-radius: 0 0 3px 3px;
        }
        .lp-banksy__label {
            margin-top: 0.45rem;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--red);
        }
        .lp-banksy[data-saved="true"] .lp-banksy__label { color: var(--emerald); }

        .lp-hero__actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            justify-content: space-between;
        }

        /* SEKCJE */
        .lp-section { margin-bottom: 3.5rem; }
        .lp-section__head { margin-bottom: 1.5rem; }
        .lp-section__head h2 {
            margin: 0 0 0.4rem;
            font-size: clamp(1.6rem, 3vw, 2.25rem);
            letter-spacing: -0.025em;
            line-height: 1.15;
        }
        .lp-section__head p { margin: 0; color: var(--muted); max-width: 44rem; }

        .lp-bento-5 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
        }

        .lp-card {
            padding: 1.35rem;
            border-radius: var(--radius);
            background: var(--surface);
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px -20px rgb(0 0 0 / 0.18);
        }

        .lp-card__num {
            display: inline-grid;
            place-items: center;
            width: 1.9rem;
            height: 1.9rem;
            border-radius: 999px;
            background: rgb(0 113 227 / 0.1);
            color: var(--blue);
            font-weight: 700;
            font-size: 0.85rem;
            margin-bottom: 0.75rem;
        }

        .lp-card h3 { margin: 0 0 0.4rem; font-size: 1.05rem; letter-spacing: -0.01em; }
        .lp-card p { margin: 0; font-size: 0.92rem; color: var(--muted); }

        .lp-bento-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .lp-table-wrap {
            overflow-x: auto;
            border-radius: var(--radius);
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 0.5rem 1.25rem;
        }

        table { width: 100%; border-collapse: collapse; font-size: 0.94rem; }
        th, td { padding: 1rem 0.75rem; text-align: left; border-bottom: 1px solid var(--border); vertical-align: top; }
        tr:last-child th, tr:last-child td { border-bottom: 0; }
        th { font-weight: 600; }

        /* INTERAKTYWNA CHECKLISTA */
        .lp-check-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .lp-progress {
            padding: 0.45rem 0.95rem;
            border-radius: 9999px;
            background: #fff;
            border: 1px solid var(--border);
            font-size: 0.88rem;
            font-weight: 600;
        }

        .lp-check-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.6rem; }
        .lp-check-list label {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            font-size: 0.92rem;
            cursor: pointer;
        }
        .lp-check-list input { margin-top: 0.25rem; accent-color: var(--blue); width: 1rem; height: 1rem; flex: none; }

        .lp-cta-pdf {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            padding: clamp(1.5rem, 3.5vw, 2.5rem);
            border-radius: 28px;
            background: linear-gradient(135deg, #10231c 0%, #0f5c45 100%);
            color: #fff;
        }
        .lp-cta-pdf h2 { margin: 0 0 0.35rem; font-size: 1.65rem; }
        .lp-cta-pdf p { margin: 0; color: #c6f0dc; max-width: 38rem; }

        .lp-footer {
            max-width: 1120px;
            margin: 0 auto;
            padding: 1.5rem 1.25rem 3rem;
            border-top: 1px solid var(--border);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.85rem;
            color: var(--muted);
        }
        .lp-footer a { color: var(--text); text-decoration: none; font-weight: 500; }

        @media (max-width: 860px) {
            .lp-stage, .lp-bento-2 { grid-template-columns: minmax(0, 1fr); }
        }
    </style>
</head>
<body>
    <header class="lp-nav">
        <div class="lp-nav__inner">
            <a class="lp-brand" href="{{ $articlesIndexUrl }}"><span class="lp-brand__dot"></span>simplysmart · Polygon</a>
            <nav class="lp-nav__links" aria-label="Nawigacja strony">
                <a href="#biznes">5 pytań</a>
                <a href="#droga">Droga wiadomości</a>
                <a href="#wysylka">SMTP vs mail()</a>
                <a href="#checklista">Checklista IT</a>
            </nav>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a class="lp-pill lp-pill--secondary" href="{{ $articleUrl }}">Wersja artykułu</a>
                <a class="lp-pill lp-pill--primary" href="{{ $pdfUrl }}" download>Pobierz PDF</a>
            </div>
        </div>
    </header>

    <main class="lp-wrap">
        <section class="lp-hero">
            <span class="lp-kicker">Apple Design · Poradnik biznesowo-techniczny</span>

            <h1 class="lp-letters" aria-label="Skrzynka bez dna?">
                <span class="lp-letters__word">
                    <span class="lp-ch lp-ch--glass">S</span>
                    <span class="lp-ch lp-ch--diamond">K</span>
                    <span class="lp-ch lp-ch--botanic">R</span>
                    <span class="lp-ch lp-ch--titanium">Z</span>
                    <span class="lp-ch lp-ch--knit">Y</span>
                    <span class="lp-ch lp-ch--ruby">N</span>
                    <span class="lp-ch lp-ch--crystal">K</span>
                    <span class="lp-ch lp-ch--keycap">A</span>
                </span>
                <span class="lp-letters__word">
                    <span class="lp-ch lp-ch--serif">B</span>
                    <span class="lp-ch lp-ch--mono">E</span>
                    <span class="lp-ch lp-ch--outline">Z</span>
                </span>
                <span class="lp-letters__word">
                    <span class="lp-ch lp-ch--diamond">D</span>
                    <span class="lp-ch lp-ch--glass">N</span>
                    <span class="lp-ch lp-ch--keycap">A</span>
                    <span class="lp-ch lp-ch--blue">?</span>
                </span>
            </h1>

            <p class="lp-hero__lead">Jak zrobić formularz kontaktowy na stronie WWW dobrze, bezpiecznie i „po biznesowemu” — dla stron w PHP, na hostingu współdzielonym i z kodem z AI.</p>

            <div class="lp-stage">
                <div class="lp-mail">
                    <div class="lp-mail__top">
                        <span>Formularz kontaktowy</span>
                        <span class="lp-mail__status">● Wysłano z WWW</span>
                    </div>
                    <div style="font-size: 0.88rem;">
                        <strong>Od:</strong> klient@firma.pl<br>
                        <strong>Temat:</strong> Wycena wdrożenia<br>
                        <span style="color: var(--muted);">„Dzień dobry, prosimy o kontakt…”</span>
                    </div>
                    <div style="margin-top: 0.65rem; font-size: 0.78rem; font-weight: 600; color: var(--blue);">Wchodzi z lewej →</div>
                </div>

                <div class="lp-close">
                    <h2>Jesteś<br><span>tak</span> blisko</h2>
                    <div class="lp-close__caliper">
                        <span class="lp-close__tag">baza + SMTP vs mail()</span>
                    </div>
                    <p style="margin: 0; font-size: 0.8rem; color: var(--muted);">…od formularza, który nie gubi klientów.</p>
                </div>

                <div class="lp-banksy" id="lp-banksy" data-saved="false">
                    <div class="lp-banksy__frame">
                        <div class="lp-banksy__slot" id="lp-banksy-slot">
                            <strong>PHP mail() bez kolejki</strong> — brak zapisu w bazie i brak SPF/DKIM
                        </div>
                    </div>
                    <div class="lp-banksy__strips" aria-hidden="true">
                        <span class="lp-banksy__strip" style="height: 54px;"></span>
                        <span class="lp-banksy__strip" style="height: 70px;"></span>
                        <span class="lp-banksy__strip" style="height: 46px;"></span>
                        <span class="lp-banksy__strip" style="height: 76px;"></span>
                        <span class="lp-banksy__strip" style="height: 60px;"></span>
                        <span class="lp-banksy__strip" style="height: 74px;"></span>
                        <span class="lp-banksy__strip" style="height: 50px;"></span>
                        <span class="lp-banksy__strip" style="height: 66px;"></span>
                        <span class="lp-banksy__strip" style="height: 44px;"></span>
                    </div>
                    <span class="lp-banksy__label" id="lp-banksy-label">Niszczarka: pocięte na żywo i zgubione</span>
                </div>
            </div>

            <div class="lp-hero__actions">
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <a class="lp-pill lp-pill--dark" href="#checklista">Przejdź do checklisty IT</a>
                    <a class="lp-pill lp-pill--secondary" href="{{ $pdfUrl }}" download>Pobierz checklistę PDF</a>
                </div>
                <button type="button" class="lp-pill lp-pill--primary" id="lp-toggle-shredder" aria-pressed="false">
                    Przełącz: Zapisz w bazie + SMTP
                </button>
            </div>
        </section>

        <section class="lp-section" id="biznes">
            <div class="lp-section__head">
                <h2>Najpierw biznes, potem technologia</h2>
                <p>Zanim ktokolwiek napisze linijkę kodu, firma powinna odpowiedzieć na pięć pytań. Formularz bez właściciela procesu kończy się pustą skrzynką.</p>
            </div>
            <div class="lp-bento-5">
                <article class="lp-card"><span class="lp-card__num">1</span><h3>Właściciel</h3><p>Konkretna osoba lub zespół odpowiedzialny za obsługę zapytań, a nie „ktoś z biura”.</p></article>
                <article class="lp-card"><span class="lp-card__num">2</span><h3>Czas (SLA)</h3><p>Z góry ustalony maksymalny czas odpowiedzi, np. do jednego dnia roboczego.</p></article>
                <article class="lp-card"><span class="lp-card__num">3</span><h3>Miejsce</h3><p>Gdzie trafia zgłoszenie: baza danych, CRM, system zgłoszeń i skrzynka e-mail.</p></article>
                <article class="lp-card"><span class="lp-card__num">4</span><h3>Eskalacja</h3><p>Przypomnienie lub powiadomienie przełożonego, gdy nikt nie odpowiada na czas.</p></article>
                <article class="lp-card"><span class="lp-card__num">5</span><h3>RODO</h3><p>Jak długo przechowujemy dane i kto może je usunąć na żądanie klienta.</p></article>
            </div>
        </section>

        <section class="lp-section" id="droga">
            <div class="lp-section__head">
                <h2>Droga wiadomości: od klienta do handlowca</h2>
                <p>Kluczowa zasada: nie opieraj się wyłącznie na e-mailu. Zapis w bazie danych jest kopią bezpieczeństwa i dowodem wpływu zgłoszenia.</p>
            </div>
            <div class="lp-bento-5">
                <article class="lp-card"><span class="lp-card__num">1</span><h3>Formularz</h3><p>Klient wypełnia tylko niezbędne pola na stronie WWW.</p></article>
                <article class="lp-card"><span class="lp-card__num">2</span><h3>Weryfikacja</h3><p>Serwer sprawdza token CSRF, honeypot i poprawność danych.</p></article>
                <article class="lp-card"><span class="lp-card__num">3</span><h3>Zapis w bazie</h3><p>Zgłoszenie zapisuje się w bazie ze statusem „oczekuje” przed wysyłką.</p></article>
                <article class="lp-card"><span class="lp-card__num">4</span><h3>Potwierdzenie</h3><p>Klient od razu widzi „Dziękujemy” i dostaje automatyczny e-mail.</p></article>
                <article class="lp-card"><span class="lp-card__num">5</span><h3>Kolejka i cron</h3><p>Cron wysyła przez SMTP i ponawia próbę po 5 min, godzinie i dobie.</p></article>
            </div>
        </section>

        <section class="lp-section" id="wysylka">
            <div class="lp-section__head">
                <h2>Kto fizycznie wysyła wiadomość</h2>
                <p>Porównanie trzech najczęstszych podejść na tradycyjnym hostingu współdzielonym.</p>
            </div>
            <div class="lp-table-wrap">
                <table>
                    <thead>
                        <tr><th>Metoda</th><th>Jak działa</th><th>Zalety</th><th>Ryzyka</th></tr>
                    </thead>
                    <tbody>
                        <tr><th>PHP <code>mail()</code></th><td>Wbudowana funkcja hostingu</td><td>Najprostsza na start</td><td>Wpada do spamu, brak uwierzytelnienia i zwrotek</td></tr>
                        <tr><th>SMTP + <code>noreply</code></th><td>Prawdziwa skrzynka + SPF, DKIM, DMARC</td><td>Wysoka dostarczalność, Reply-To na klienta</td><td>Wymaga konfiguracji DNS i nadzoru odpowiedzi</td></tr>
                        <tr><th>Usługa transakcyjna</th><td>Zewnętrzne API pocztowe</td><td>Statystyki doręczeń i odbić</td><td>Dodatkowy koszt i zewnętrzny dostawca</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="lp-section">
            <div class="lp-section__head">
                <h2>Ochrona przed botami, CSRF i kod z AI</h2>
                <p>Kod wygenerowany przez sztuczną inteligencję traktuj jak szkic od stażysty — przed produkcją wymaga przeglądu i testów.</p>
            </div>
            <div class="lp-bento-2">
                <article class="lp-card"><h3>Warstwy przeciw botom</h3><p>Honeypot (ukryte pole), nowoczesna CAPTCHA (np. Cloudflare Turnstile), limit zgłoszeń z jednego IP i minimalny czas wypełnienia formularza.</p></article>
                <article class="lp-card"><h3>Bezpieczeństwo aplikacji</h3><p>Token CSRF po stronie serwera, zapytania PDO (prepared statements), escapowanie HTML (XSS), HTTPS oraz hasła poza katalogiem publicznym.</p></article>
                <article class="lp-card"><h3>Pułapki kodu z AI</h3><p>AI często pomija CSRF, walidację serwerową, logowanie błędów i zostawia gołe <code>mail()</code> lub hasła wpisane na sztywno.</p></article>
                <article class="lp-card"><h3>Monitoring ciszy</h3><p>Cykliczne zgłoszenie testowe, alert po 48 godzinach bez żadnego zgłoszenia oraz comiesięczne uzgodnienie bazy z obsłużonymi sprawami.</p></article>
            </div>
        </section>

        <section class="lp-section" id="checklista">
            <div class="lp-check-head">
                <div>
                    <h2 style="margin: 0 0 0.25rem; font-size: clamp(1.6rem, 3vw, 2.2rem); letter-spacing: -0.025em;">Interaktywna checklista dla działu IT</h2>
                    <p style="margin: 0; color: var(--muted);">Odznacz punkty wdrożone na Twojej stronie lub pobierz wersję do druku.</p>
                </div>
                <span class="lp-progress" id="lp-progress">Ukończono: 0 / 12</span>
            </div>
            <div class="lp-bento-2" id="lp-checklist-box">
                <div class="lp-card">
                    <h3>Proces i RODO</h3>
                    <ul class="lp-check-list">
                        <li><label><input type="checkbox"><span>Wyznaczony właściciel biznesowy i zastępca</span></label></li>
                        <li><label><input type="checkbox"><span>Ustalony czas odpowiedzi (SLA) i eskalacja</span></label></li>
                        <li><label><input type="checkbox"><span>Klauzula RODO i osobna niezaznaczona zgoda</span></label></li>
                    </ul>
                </div>
                <div class="lp-card">
                    <h3>Zapis i wysyłka</h3>
                    <ul class="lp-check-list">
                        <li><label><input type="checkbox"><span>Zapis w bazie danych przed wysyłką e-maila</span></label></li>
                        <li><label><input type="checkbox"><span>SMTP na własnej domenie + SPF, DKIM, DMARC</span></label></li>
                        <li><label><input type="checkbox"><span>Kolejka z cronem, ponawianiem i Reply-To</span></label></li>
                    </ul>
                </div>
                <div class="lp-card">
                    <h3>Bezpieczeństwo i boty</h3>
                    <ul class="lp-check-list">
                        <li><label><input type="checkbox"><span>Token CSRF, walidacja serwerowa, PDO i XSS</span></label></li>
                        <li><label><input type="checkbox"><span>Honeypot + Turnstile/CAPTCHA + limit IP</span></label></li>
                        <li><label><input type="checkbox"><span>HTTPS oraz brak załączników (lub ścisły limit)</span></label></li>
                    </ul>
                </div>
                <div class="lp-card">
                    <h3>Kod z AI i monitoring</h3>
                    <ul class="lp-check-list">
                        <li><label><input type="checkbox"><span>Code review kodu z AI przez drugą osobę</span></label></li>
                        <li><label><input type="checkbox"><span>Alert ciszy (np. brak zgłoszeń przez 48 h)</span></label></li>
                        <li><label><input type="checkbox"><span>Cykliczny test całej ścieżki do handlowca</span></label></li>
                    </ul>
                </div>
            </div>
        </section>

        <aside class="lp-cta-pdf">
            <div>
                <h2>Pobierz pełny artykuł i checklistę PDF</h2>
                <p>Wydrukuj jednostronicową checklistę z klikalnymi polami wyboru i przekaż ją swojemu działowi IT lub agencji.</p>
            </div>
            <a class="lp-pill lp-pill--secondary" href="{{ $pdfUrl }}" download>Pobierz checklista-tajemnica-pustej-skrzynki.pdf</a>
        </aside>
    </main>

    <footer class="lp-footer">
        <span>© {{ date('Y') }} simplysmart · Polygon</span>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ $articleUrl }}">Wersja artykułu (MD3 / Flux / Apple)</a>
            <a href="{{ $articlesIndexUrl }}">Wszystkie artykuły</a>
        </div>
    </footer>

    <script>
        (() => {
            const banksy = document.getElementById('lp-banksy');
            const slot = document.getElementById('lp-banksy-slot');
            const label = document.getElementById('lp-banksy-label');
            const toggle = document.getElementById('lp-toggle-shredder');

            toggle.addEventListener('click', () => {
                const saved = banksy.dataset.saved === 'true';
                const next = !saved;
                banksy.dataset.saved = next ? 'true' : 'false';
                toggle.setAttribute('aria-pressed', next ? 'true' : 'false');
                if (next) {
                    slot.innerHTML = '<strong>Zapisano w bazie + SMTP</strong> — kolejka cron wysłała e-mail';
                    label.textContent = 'Uratowane: 100% zgłoszeń trafia do handlowca';
                    toggle.textContent = 'Pokaż: Awarię mail() (niszczarka)';
                } else {
                    slot.innerHTML = '<strong>PHP mail() bez kolejki</strong> — brak zapisu w bazie i brak SPF/DKIM';
                    label.textContent = 'Niszczarka: pocięte na żywo i zgubione';
                    toggle.textContent = 'Przełącz: Zapisz w bazie + SMTP';
                }
            });

            const boxes = [...document.querySelectorAll('#lp-checklist-box input[type="checkbox"]')];
            const progress = document.getElementById('lp-progress');
            const update = () => {
                const checked = boxes.filter((b) => b.checked).length;
                progress.textContent = `Ukończono: ${checked} / ${boxes.length}`;
            };
            boxes.forEach((b) => b.addEventListener('change', update));
        })();
    </script>
</body>
</html>
