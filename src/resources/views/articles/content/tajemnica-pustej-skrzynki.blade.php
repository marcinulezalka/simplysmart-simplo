@php
    $designs = [
        'md3' => [
            'name' => 'Material Design 3',
            'short' => 'MD3',
            'badge' => 'Material You · Tonal Surfaces',
            'summary' => 'Tonalne powierzchnie, pigułkowe przyciski, wyraźna hierarchia typograficzna i zaokrąglenia 24–28 px spójne z silnikiem Polygon.',
            'tokens' => [
                ['name' => 'Primary', 'hex' => '#0F5C45'],
                ['name' => 'Primary Container', 'hex' => '#C6F0DC'],
                ['name' => 'Surface Low', 'hex' => '#F1F6F3'],
                ['name' => 'On Surface', 'hex' => '#171D1A'],
                ['name' => 'Outline', 'hex' => '#707974'],
            ],
            'radius' => '28px / 9999px (pill)',
            'font' => 'Roboto / System Sans, waga 400–600',
        ],
        'flux' => [
            'name' => 'Flux',
            'short' => 'Flux',
            'badge' => 'Flux UI · High-Craft SaaS',
            'summary' => 'Precyzyjne ramki 1 px, neutralna paleta zinc, kompaktowe kontrolki o promieniu 8–12 px i czytelna siatka techniczna.',
            'tokens' => [
                ['name' => 'Zinc 900', 'hex' => '#18181B'],
                ['name' => 'Emerald 600', 'hex' => '#059669'],
                ['name' => 'Zinc 50', 'hex' => '#FAFAFA'],
                ['name' => 'Zinc 200', 'hex' => '#E4E4E7'],
                ['name' => 'Zinc 500', 'hex' => '#71717A'],
            ],
            'radius' => '8px / 12px',
            'font' => 'Inter / UI Sans + JetBrains Mono',
        ],
        'apple' => [
            'name' => 'Apple Design',
            'short' => 'Apple',
            'badge' => 'Apple HIG · Liquid Glass',
            'summary' => 'Dużo światła i oddechu, półprzezroczyste szkło (backdrop-blur), mikro-linie 1 px, miękkie cienie i ciasny tracking nagłówków.',
            'tokens' => [
                ['name' => 'System Teal', 'hex' => '#0A84FF'],
                ['name' => 'Mint Accent', 'hex' => '#0D9488'],
                ['name' => 'Glass Surface', 'hex' => '#FFFFFFCC'],
                ['name' => 'Label Primary', 'hex' => '#1D1D1F'],
                ['name' => 'Separator', 'hex' => '#D2D2D7'],
            ],
            'radius' => '22px (squircle) / 9999px',
            'font' => 'SF Pro Display / -apple-system',
        ],
    ];

    $motifs = [
        'holmes' => [
            'label' => 'Sherlock Holmes',
            'kicker' => 'Śledztwo w sprawie formularza',
            'headline' => 'Tajemnica Pustej Skrzynki: kto zabrał wiadomość po kliknięciu „Wyślij”?',
            'lead' => 'Klient kliknął „Wyślij” i nigdy nie dostał odpowiedzi. Wiadomość nie dotarła, a nikt nie wie dlaczego. Przyjrzyjmy się tropom krok po kroku.',
            'cover' => 'cover-holmes.jpg',
            'alt' => 'Sherlock Holmes i doktor Watson badają z lupą pustą skrzynkę pocztową w gabinecie z tablicą śledczą.',
        ],
        'kosmos' => [
            'label' => 'Czarna dziura',
            'kicker' => 'Horyzont zdarzeń formularza',
            'headline' => 'Zagubieni w kosmosie: gdzie znikają zapytania z Twojej strony WWW?',
            'lead' => 'Formularz kontaktowy bez zapisu w bazie i kolejki działa jak czarna dziura — wiadomość przekracza horyzont zdarzeń i nigdy nie wraca.',
            'cover' => 'cover-kosmos.jpg',
            'alt' => 'Astronauta ze skrzynką pocztową pełną listów na tle czarnej dziury wciągającej koperty.',
        ],
        'biuro' => [
            'label' => 'Skrzynka bez dna',
            'kicker' => 'Praktyka IT i biznesu',
            'headline' => 'Skrzynka bez dna? Jak zrobić formularz kontaktowy dobrze i po biznesowemu',
            'lead' => 'Zakładamy stronę w PHP na tradycyjnym hostingu współdzielonym oraz kod wygenerowany przez AI. Zobacz, jak zamknąć luki, zanim znikną klienci.',
            'cover' => 'cover-biuro.jpg',
            'alt' => 'Specjalista IT w serwerowni trzyma skrzynkę na listy z kopertami pod hasłem Skrzynka bez dna.',
        ],
    ];

    $activeDesign = request()->query('propozycja', 'md3');
    if (! array_key_exists($activeDesign, $designs)) {
        $activeDesign = 'md3';
    }

    $activeMotif = request()->query('motyw', 'holmes');
    if (! array_key_exists($activeMotif, $motifs)) {
        $activeMotif = 'holmes';
    }

    $design = $designs[$activeDesign];
    $motif = $motifs[$activeMotif];
    $articleRoute = \Simplysmart\Polygon\Http\Controllers\Articles\ShowArticleController::ROUTE;
@endphp

<style>
    .ss-tps {
        --tps-bg: #ffffff;
        --tps-surface: #f1f6f3;
        --tps-surface-alt: #e6efe9;
        --tps-text: #171d1a;
        --tps-muted: #4b5550;
        --tps-accent: #0f5c45;
        --tps-accent-text: #ffffff;
        --tps-accent-soft: #c6f0dc;
        --tps-accent-soft-text: #0a3829;
        --tps-border: #cfd8d3;
        --tps-radius: 24px;
        --tps-radius-sm: 14px;
        --tps-btn-radius: 9999px;
        --tps-shadow: 0 8px 24px -8px rgb(15 29 22 / 0.14);
        --tps-font: inherit;
        font-family: var(--tps-font);
        color: var(--tps-text);
    }

    .ss-tps[data-design="flux"] {
        --tps-bg: #ffffff;
        --tps-surface: #fafafa;
        --tps-surface-alt: #f4f4f5;
        --tps-text: #18181b;
        --tps-muted: #52525b;
        --tps-accent: #18181b;
        --tps-accent-text: #ffffff;
        --tps-accent-soft: #ecfdf5;
        --tps-accent-soft-text: #065f46;
        --tps-border: #e4e4e7;
        --tps-radius: 12px;
        --tps-radius-sm: 8px;
        --tps-btn-radius: 8px;
        --tps-shadow: 0 1px 3px rgb(0 0 0 / 0.08), 0 1px 2px rgb(0 0 0 / 0.04);
        --tps-font: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
    }

    .ss-tps[data-design="apple"] {
        --tps-bg: rgb(255 255 255 / 0.78);
        --tps-surface: rgb(245 245 247 / 0.85);
        --tps-surface-alt: rgb(255 255 255 / 0.65);
        --tps-text: #1d1d1f;
        --tps-muted: #6e6e73;
        --tps-accent: #0071e3;
        --tps-accent-text: #ffffff;
        --tps-accent-soft: rgb(0 113 227 / 0.1);
        --tps-accent-soft-text: #005bb5;
        --tps-border: rgb(0 0 0 / 0.1);
        --tps-radius: 22px;
        --tps-radius-sm: 14px;
        --tps-btn-radius: 9999px;
        --tps-shadow: 0 18px 40px -16px rgb(0 0 0 / 0.14);
        --tps-font: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Helvetica Neue', sans-serif;
    }

    .ss-tps__switcher {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem 1.25rem;
        align-items: center;
        justify-content: space-between;
        padding: 0.9rem 1.1rem;
        margin-bottom: 1.75rem;
        background: var(--tps-surface);
        border: 1px solid var(--tps-border);
        border-radius: var(--tps-radius-sm);
        box-shadow: var(--tps-shadow);
    }

    .ss-tps[data-design="apple"] .ss-tps__switcher {
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
    }

    .ss-tps__switch-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        align-items: center;
    }

    .ss-tps__switch-label {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--tps-muted);
        margin-right: 0.35rem;
    }

    .ss-tps__pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.42rem 0.85rem;
        border-radius: var(--tps-btn-radius);
        border: 1px solid var(--tps-border);
        background: var(--tps-bg);
        color: var(--tps-text);
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
    }

    .ss-tps__pill:hover {
        border-color: var(--tps-accent);
    }

    .ss-tps__pill[aria-current="page"] {
        background: var(--tps-accent);
        border-color: var(--tps-accent);
        color: var(--tps-accent-text);
        font-weight: 600;
    }

    .ss-tps__hero {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.85fr);
        gap: 2rem;
        align-items: center;
        padding: clamp(1.5rem, 3.5vw, 2.5rem);
        margin-bottom: 2.25rem;
        background: var(--tps-surface);
        border: 1px solid var(--tps-border);
        border-radius: var(--tps-radius);
        box-shadow: var(--tps-shadow);
    }

    .ss-tps[data-design="flux"] .ss-tps__hero {
        background-image: radial-gradient(var(--tps-border) 1px, transparent 1px);
        background-size: 18px 18px;
    }

    .ss-tps[data-design="apple"] .ss-tps__hero {
        background: linear-gradient(135deg, rgb(255 255 255 / 0.92), rgb(240 246 252 / 0.85));
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
    }

    .ss-tps__badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.3rem 0.75rem;
        border-radius: var(--tps-btn-radius);
        background: var(--tps-accent-soft);
        color: var(--tps-accent-soft-text);
        font-size: 0.8rem;
        font-weight: 600;
    }

    .ss-tps__hero h2.ss-tps__hero-title {
        margin: 0.85rem 0 0.75rem;
        font-size: clamp(1.65rem, 3vw, 2.35rem);
        line-height: 1.14;
        font-weight: 600;
    }

    .ss-tps[data-design="apple"] .ss-tps__hero h2.ss-tps__hero-title {
        letter-spacing: -0.025em;
        font-weight: 700;
    }

    .ss-tps__hero-lead {
        margin: 0 0 1.25rem;
        color: var(--tps-muted);
        font-size: 1.05rem;
        line-height: 1.55;
    }

    .ss-tps__hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .ss-tps__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.65rem 1.2rem;
        border-radius: var(--tps-btn-radius);
        font-size: 0.92rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .ss-tps__btn--primary {
        background: var(--tps-accent);
        color: var(--tps-accent-text);
    }

    .ss-tps__btn--secondary {
        background: var(--tps-bg);
        color: var(--tps-text);
        border-color: var(--tps-border);
    }

    .ss-tps__hero-cover {
        margin: 0;
    }

    .ss-tps__hero-cover img {
        display: block;
        width: 100%;
        height: auto;
        border-radius: var(--tps-radius-sm);
        box-shadow: var(--tps-shadow);
    }

    .ss-tps__starter {
        padding: 1.5rem;
        margin-bottom: 2.5rem;
        background: var(--tps-bg);
        border: 1px solid var(--tps-border);
        border-radius: var(--tps-radius);
        box-shadow: var(--tps-shadow);
    }

    .ss-tps__starter-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 0.75rem;
        align-items: baseline;
        margin-bottom: 1.15rem;
        padding-bottom: 0.9rem;
        border-bottom: 1px solid var(--tps-border);
    }

    .ss-tps__starter-head h2 {
        margin: 0;
        font-size: 1.35rem;
    }

    .ss-tps__starter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .ss-tps__kit-card {
        padding: 1rem;
        background: var(--tps-surface);
        border: 1px solid var(--tps-border);
        border-radius: var(--tps-radius-sm);
    }

    .ss-tps__kit-card h3 {
        margin: 0 0 0.75rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--tps-muted);
    }

    .ss-tps__swatches {
        display: grid;
        gap: 0.5rem;
    }

    .ss-tps__swatch {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.85rem;
    }

    .ss-tps__swatch i {
        display: inline-block;
        width: 1.5rem;
        height: 1.5rem;
        border-radius: 6px;
        border: 1px solid rgb(0 0 0 / 0.14);
        flex: none;
    }

    .ss-tps__demo-form {
        display: grid;
        gap: 0.55rem;
    }

    .ss-tps__demo-input {
        width: 100%;
        padding: 0.5rem 0.7rem;
        border-radius: var(--tps-radius-sm);
        border: 1px solid var(--tps-border);
        background: var(--tps-bg);
        color: var(--tps-text);
        font: inherit;
        font-size: 0.85rem;
    }

    .ss-tps__journey {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
        margin: 1.5rem 0 2rem;
    }

    .ss-tps__step {
        padding: 1rem;
        background: var(--tps-surface);
        border: 1px solid var(--tps-border);
        border-radius: var(--tps-radius-sm);
    }

    .ss-tps__step b {
        display: inline-grid;
        place-items: center;
        width: 1.65rem;
        height: 1.65rem;
        border-radius: var(--tps-btn-radius);
        background: var(--tps-accent);
        color: var(--tps-accent-text);
        font-size: 0.82rem;
        margin-bottom: 0.5rem;
    }

    .ss-tps__step strong {
        display: block;
        margin-bottom: 0.25rem;
    }

    .ss-tps__step p {
        margin: 0;
        font-size: 0.9rem;
        color: var(--tps-muted);
    }

    .ss-tps__callout {
        padding: 1.15rem 1.35rem;
        margin: 1.5rem 0;
        background: var(--tps-accent-soft);
        color: var(--tps-accent-soft-text);
        border-radius: var(--tps-radius-sm);
        border-left: 4px solid var(--tps-accent);
    }

    .ss-tps__checklist-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin: 1.5rem 0 2rem;
    }

    .ss-tps__check-card {
        padding: 1.15rem;
        background: var(--tps-surface);
        border: 1px solid var(--tps-border);
        border-radius: var(--tps-radius-sm);
    }

    .ss-tps__check-card h3 {
        margin: 0 0 0.75rem;
        font-size: 1.05rem;
    }

    .ss-tps__check-card ul {
        margin: 0;
        padding-left: 1.2rem;
        font-size: 0.92rem;
    }

    @media (max-width: 820px) {
        .ss-tps__hero,
        .ss-tps__starter-grid,
        .ss-tps__journey,
        .ss-tps__checklist-grid {
            grid-template-columns: minmax(0, 1fr);
        }
        .ss-apple-stage {
            grid-template-columns: minmax(0, 1fr) !important;
        }
    }

    /* Indywidualny projekt Apple Design: litery każda w innym typie + niszczarka Banksy'ego + motyw "You're this close" */
    .ss-apple-hero {
        position: relative;
        overflow: hidden;
        padding: clamp(1.5rem, 4vw, 2.75rem);
        margin-bottom: 2.25rem;
        border-radius: 28px;
        background:
            radial-gradient(circle at 12% 15%, rgb(0 113 227 / 0.08), transparent 42%),
            radial-gradient(circle at 88% 82%, rgb(16 185 129 / 0.08), transparent 45%),
            linear-gradient(180deg, #fbfbfd 0%, #f2f2f7 100%);
        border: 1px solid rgb(0 0 0 / 0.08);
        box-shadow: 0 24px 60px -24px rgb(0 0 0 / 0.16);
    }

    .ss-apple-hero__top {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .ss-apple-letters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem 0.38rem;
        margin: 0 0 1rem;
        line-height: 1;
    }

    .ss-apple-letters__word {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.28rem;
        margin-right: 0.75rem;
    }

    .ss-ch {
        display: inline-grid;
        place-items: center;
        min-width: 2.35rem;
        height: 2.85rem;
        padding: 0 0.45rem;
        font-size: clamp(1.45rem, 2.8vw, 2.05rem);
        font-weight: 800;
        border-radius: 10px;
        user-select: none;
        box-shadow: 0 6px 14px -6px rgb(0 0 0 / 0.22);
    }

    /* Każda litera w innym stylu/materiale (inspirowane załącznikami) */
    .ss-ch--glass {
        background: linear-gradient(135deg, rgb(255 255 255 / 0.85), rgb(210 235 255 / 0.5));
        border: 1px solid rgb(255 255 255 / 0.9);
        color: #0a84ff;
        backdrop-filter: blur(10px);
        font-family: -apple-system, BlinkMacSystemFont, sans-serif;
    }
    .ss-ch--diamond {
        background: linear-gradient(135deg, #16161a 0%, #27272d 48%, #f59e0b 51%, #16161a 55%, #111114 100%);
        color: #fde68a;
        border: 1px solid #b45309;
        font-family: Georgia, serif;
        text-shadow: 0 0 10px rgb(245 158 11 / 0.55);
    }
    .ss-ch--botanic {
        background: linear-gradient(160deg, #064e3b, #10b981);
        color: #ecfdf5;
        border: 1.5px solid rgb(255 255 255 / 0.55);
        font-family: 'Trebuchet MS', sans-serif;
    }
    .ss-ch--titanium {
        background: linear-gradient(180deg, #f4f4f5, #d4d4d8 52%, #a1a1aa);
        color: #18181b;
        border: 1px solid #a1a1aa;
        font-family: ui-monospace, monospace;
    }
    .ss-ch--knit {
        background: repeating-linear-gradient(45deg, #991b1b, #991b1b 4px, #b91c1c 4px, #b91c1c 8px);
        color: #fff5f5;
        border-radius: 14px;
        font-family: 'Arial Rounded MT Bold', system-ui, sans-serif;
    }
    .ss-ch--ruby {
        background: radial-gradient(circle at 30% 25%, #fca5a5, #dc2626 55%, #7f1d1d);
        color: #ffffff;
        border: 1px solid rgb(255 255 255 / 0.45);
        font-family: Impact, Haettenschweiler, sans-serif;
        font-weight: 400;
    }
    .ss-ch--crystal {
        background: linear-gradient(135deg, #fff7ed, #fed7aa 45%, #fb923c);
        color: #9a3412;
        border: 1px solid #fdba74;
        font-style: italic;
        font-family: Georgia, serif;
    }
    .ss-ch--keycap {
        background: #e07a5f;
        color: #1d1d1f;
        border-bottom: 4px solid #b5543c;
        border-radius: 8px;
        font-family: ui-sans-serif, system-ui, sans-serif;
        font-size: clamp(1.25rem, 2.3vw, 1.7rem);
    }
    .ss-ch--serif {
        background: #ffffff;
        color: #1d1d1f;
        border: 1px solid rgb(0 0 0 / 0.12);
        font-family: 'Times New Roman', Georgia, serif;
        font-style: italic;
    }
    .ss-ch--mono {
        background: #18181b;
        color: #34d399;
        font-family: ui-monospace, SFMono-Regular, monospace;
    }
    .ss-ch--outline {
        background: transparent;
        color: transparent;
        -webkit-text-stroke: 2px #1d1d1f;
        box-shadow: none;
        border: 1.5px dashed rgb(0 0 0 / 0.2);
    }
    .ss-ch--blue {
        background: #0071e3;
        color: #ffffff;
        border-radius: 9999px;
    }

    .ss-apple-hero__sub {
        margin: 0 0 1.5rem;
        font-size: clamp(1.05rem, 1.8vw, 1.28rem);
        color: #424245;
        max-width: 48rem;
        line-height: 1.45;
    }

    /* Scena: Email z lewej -> You're this close w środku -> Niszczarka Banksy'ego z prawej */
    .ss-apple-stage {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.9fr) minmax(0, 1.15fr);
        gap: 1.15rem;
        align-items: center;
        padding: 1.35rem;
        margin-bottom: 1.5rem;
        border-radius: 22px;
        background: rgb(255 255 255 / 0.72);
        border: 1px solid rgb(0 0 0 / 0.08);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
    }

    .ss-mail-in {
        padding: 1rem 1.1rem;
        border-radius: 16px;
        background: #ffffff;
        border: 1px solid rgb(0 0 0 / 0.09);
        box-shadow: 0 12px 28px -12px rgb(0 0 0 / 0.14);
        position: relative;
    }

    .ss-mail-in__head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.75rem;
        color: #6e6e73;
        margin-bottom: 0.5rem;
        padding-bottom: 0.45rem;
        border-bottom: 1px solid rgb(0 0 0 / 0.06);
    }

    .ss-mail-in__dot {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        color: #059669;
        font-weight: 600;
    }

    .ss-mail-in__body {
        font-size: 0.86rem;
        line-height: 1.45;
        color: #1d1d1f;
    }

    .ss-mail-in__arrow {
        margin-top: 0.65rem;
        font-size: 0.76rem;
        font-weight: 600;
        color: #0071e3;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Motyw środkowy: You're this close */
    .ss-this-close {
        text-align: center;
        padding: 0.75rem 0.5rem;
    }

    .ss-this-close__title {
        font-size: clamp(1.35rem, 2.4vw, 1.85rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.08;
        color: #1d1d1f;
        margin: 0 0 0.75rem;
    }

    .ss-this-close__title span {
        color: #5e35b1;
    }

    .ss-this-close__gap {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.35rem;
        margin: 0.5rem auto;
    }

    .ss-this-close__caliper {
        width: 110px;
        height: 34px;
        border-top: 3px solid #1d1d1f;
        border-bottom: 3px solid #1d1d1f;
        border-right: 3px solid #1d1d1f;
        border-radius: 0 12px 12px 0;
        display: grid;
        place-items: center;
        position: relative;
    }

    .ss-this-close__caliper::before {
        content: "";
        position: absolute;
        left: -18px;
        right: 12px;
        top: 50%;
        border-top: 1.5px dashed #5e35b1;
    }

    .ss-this-close__caption {
        font-size: 0.72rem;
        color: #6e6e73;
        background: #fbfbfd;
        padding: 0 0.4rem;
        position: relative;
        z-index: 1;
    }

    /* Prawa strona: Niszczarka Banksy'ego */
    .ss-banksy {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .ss-banksy__frame {
        width: 100%;
        padding: 0.65rem;
        border-radius: 12px 12px 4px 4px;
        background: linear-gradient(135deg, #27272a, #18181b);
        border: 3px solid #d4af37;
        box-shadow: 0 10px 24px -10px rgb(0 0 0 / 0.35);
        color: #fafafa;
        position: relative;
    }

    .ss-banksy__slot {
        padding: 0.55rem 0.65rem;
        background: #ffffff;
        color: #1d1d1f;
        border-radius: 4px 4px 0 0;
        font-size: 0.78rem;
        border-bottom: 3px dashed #dc2626;
    }

    .ss-banksy__strips {
        display: grid;
        grid-template-columns: repeat(9, minmax(0, 1fr));
        gap: 3px;
        width: 92%;
        padding-top: 2px;
    }

    .ss-banksy__strip {
        background: linear-gradient(180deg, #ffffff 0%, #f4f4f5 65%, rgb(244 244 245 / 0) 100%);
        border-left: 1px solid rgb(0 0 0 / 0.12);
        border-right: 1px solid rgb(0 0 0 / 0.08);
        border-radius: 0 0 3px 3px;
        box-shadow: 0 4px 6px -4px rgb(0 0 0 / 0.25);
    }

    .ss-banksy__label {
        margin-top: 0.4rem;
        font-size: 0.74rem;
        font-weight: 600;
        color: #dc2626;
    }
</style>

<div class="ss-tps" data-design="{{ $activeDesign }}" data-motif="{{ $activeMotif }}">
    <nav class="ss-tps__switcher" aria-label="Przełącznik propozycji layoutu">
        <div class="ss-tps__switch-group">
            <span class="ss-tps__switch-label">System:</span>
            @foreach ($designs as $key => $item)
                <a class="ss-tps__pill"
                   href="{{ route($articleRoute, ['article' => $article->slug(), 'propozycja' => $key, 'motyw' => $activeMotif]) }}"
                   @if ($activeDesign === $key) aria-current="page" @endif>{{ $item['name'] }}</a>
            @endforeach
        </div>
        <div class="ss-tps__switch-group">
            <span class="ss-tps__switch-label">Motyw okładki:</span>
            @foreach ($motifs as $key => $item)
                <a class="ss-tps__pill"
                   href="{{ route($articleRoute, ['article' => $article->slug(), 'propozycja' => $activeDesign, 'motyw' => $key]) }}"
                   @if ($activeMotif === $key) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </div>
    </nav>

    @if ($activeDesign === 'apple')
        <section class="ss-apple-hero" aria-label="Sekcja Hero propozycji {{ $design['name'] }}">
            <div class="ss-apple-hero__top">
                <span class="ss-tps__badge">{{ $design['badge'] }} · {{ $motif['kicker'] }}</span>
                <span style="font-size: 0.82rem; color: #6e6e73; font-weight: 500;">Indywidualny projekt layoutu</span>
            </div>

            <h2 class="ss-apple-letters" aria-label="Skrzynka bez dna?">
                <span class="ss-apple-letters__word">
                    <span class="ss-ch ss-ch--glass">S</span>
                    <span class="ss-ch ss-ch--diamond">K</span>
                    <span class="ss-ch ss-ch--botanic">R</span>
                    <span class="ss-ch ss-ch--titanium">Z</span>
                    <span class="ss-ch ss-ch--knit">Y</span>
                    <span class="ss-ch ss-ch--ruby">N</span>
                    <span class="ss-ch ss-ch--crystal">K</span>
                    <span class="ss-ch ss-ch--keycap">A</span>
                </span>
                <span class="ss-apple-letters__word">
                    <span class="ss-ch ss-ch--serif">B</span>
                    <span class="ss-ch ss-ch--mono">E</span>
                    <span class="ss-ch ss-ch--outline">Z</span>
                </span>
                <span class="ss-apple-letters__word">
                    <span class="ss-ch ss-ch--diamond">D</span>
                    <span class="ss-ch ss-ch--glass">N</span>
                    <span class="ss-ch ss-ch--keycap">A</span>
                    <span class="ss-ch ss-ch--blue">?</span>
                </span>
            </h2>

            <p class="ss-apple-hero__sub">Jak zrobić formularz kontaktowy na stronie WWW dobrze, bezpiecznie i „po biznesowemu” — zanim kolejne zapytanie wpadnie w próżnię.</p>

            <div class="ss-apple-stage">
                <div class="ss-mail-in">
                    <div class="ss-mail-in__head">
                        <span>Nowe zapytanie z WWW</span>
                        <span class="ss-mail-in__dot">● Wysłano</span>
                    </div>
                    <div class="ss-mail-in__body">
                        <strong>Od:</strong> klient@firma.pl<br>
                        <strong>Temat:</strong> Wycena wdrożenia<br>
                        <span style="color: #6e6e73;">„Dzień dobry, chcemy zamówić…”</span>
                    </div>
                    <div class="ss-mail-in__arrow">Wchodzi z formularza →</div>
                </div>

                <div class="ss-this-close">
                    <p class="ss-this-close__title">Jesteś<br><span>tak</span> blisko</p>
                    <div class="ss-this-close__gap">
                        <div class="ss-this-close__caliper">
                            <span class="ss-this-close__caption">zapis w bazie vs spam</span>
                        </div>
                    </div>
                    <p style="margin: 0; font-size: 0.78rem; color: #6e6e73;">…od formularza, który naprawdę dowozi.</p>
                </div>

                <div class="ss-banksy">
                    <div class="ss-banksy__frame">
                        <div class="ss-banksy__slot">
                            <strong>mail() bez kolejki</strong> — brak zapisu i SPF/DKIM
                        </div>
                    </div>
                    <div class="ss-banksy__strips" aria-hidden="true">
                        <span class="ss-banksy__strip" style="height: 54px;"></span>
                        <span class="ss-banksy__strip" style="height: 68px;"></span>
                        <span class="ss-banksy__strip" style="height: 46px;"></span>
                        <span class="ss-banksy__strip" style="height: 74px;"></span>
                        <span class="ss-banksy__strip" style="height: 60px;"></span>
                        <span class="ss-banksy__strip" style="height: 72px;"></span>
                        <span class="ss-banksy__strip" style="height: 50px;"></span>
                        <span class="ss-banksy__strip" style="height: 64px;"></span>
                        <span class="ss-banksy__strip" style="height: 44px;"></span>
                    </div>
                    <span class="ss-banksy__label">Niszczarka: pocięte na żywo i zgubione</span>
                </div>
            </div>

            <div class="ss-tps__hero-actions">
                <a class="ss-tps__btn ss-tps__btn--primary" href="{{ route('simplysmart.landing.skrzynka-bez-dna') }}">Otwórz pełny Landing Page</a>
                <a class="ss-tps__btn ss-tps__btn--secondary" href="#checklista-it">Przejdź do checklisty IT</a>
                <a class="ss-tps__btn ss-tps__btn--secondary" href="#starter-kit">Zobacz Starter Kit ({{ $design['short'] }})</a>
            </div>
        </section>
    @else
        <section class="ss-tps__hero" aria-label="Sekcja Hero propozycji {{ $design['name'] }}">
            <div>
                <span class="ss-tps__badge">{{ $design['badge'] }} · {{ $motif['kicker'] }}</span>
                <h2 class="ss-tps__hero-title">{{ $motif['headline'] }}</h2>
                <p class="ss-tps__hero-lead">{{ $motif['lead'] }}</p>
                <div class="ss-tps__hero-actions">
                    <a class="ss-tps__btn ss-tps__btn--primary" href="#checklista-it">Przejdź do checklisty IT</a>
                    <a class="ss-tps__btn ss-tps__btn--secondary" href="#starter-kit">Zobacz Starter Kit ({{ $design['short'] }})</a>
                </div>
            </div>
            <figure class="ss-tps__hero-cover">
                <img src="{{ asset($article->imagePath($motif['cover'])) }}" width="864" height="1152" alt="{{ $motif['alt'] }}">
            </figure>
        </section>
    @endif

    <section class="ss-tps__starter" id="starter-kit" aria-label="Starter Kit {{ $design['name'] }}">
        <div class="ss-tps__starter-head">
            <h2>Starter Kit: {{ $design['name'] }}</h2>
            <span style="color: var(--tps-muted); font-size: 0.9rem;">{{ $design['summary'] }}</span>
        </div>
        <div class="ss-tps__starter-grid">
            <div class="ss-tps__kit-card">
                <h3>Paleta kolorów</h3>
                <div class="ss-tps__swatches">
                    @foreach ($design['tokens'] as $token)
                        <div class="ss-tps__swatch">
                            <i style="background: {{ $token['hex'] }}"></i>
                            <span><strong>{{ $token['name'] }}</strong> · <code>{{ $token['hex'] }}</code></span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="ss-tps__kit-card">
                <h3>Typografia i komponenty</h3>
                <p style="margin: 0 0 0.5rem; font-size: 0.88rem;"><strong>Font:</strong> {{ $design['font'] }}</p>
                <p style="margin: 0 0 0.85rem; font-size: 0.88rem;"><strong>Zaokrąglenia:</strong> {{ $design['radius'] }}</p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.75rem;">
                    <span class="ss-tps__btn ss-tps__btn--primary" style="padding: 0.4rem 0.85rem; font-size: 0.82rem;">Primary</span>
                    <span class="ss-tps__btn ss-tps__btn--secondary" style="padding: 0.4rem 0.85rem; font-size: 0.82rem;">Secondary</span>
                </div>
                <span class="ss-tps__badge">Status: Zapisano w bazie</span>
            </div>
            <div class="ss-tps__kit-card">
                <h3>Podgląd formularza</h3>
                <div class="ss-tps__demo-form">
                    <input class="ss-tps__demo-input" type="text" value="jan.kowalski@firma.pl" readonly aria-label="Przykładowy e-mail">
                    <input class="ss-tps__demo-input" type="text" value="Pytanie o wycenę wdrożenia..." readonly aria-label="Przykładowa wiadomość">
                    <span class="ss-tps__btn ss-tps__btn--primary" style="width: 100%; padding: 0.45rem; font-size: 0.84rem;">Wyślij zgłoszenie</span>
                </div>
            </div>
        </div>
    </section>

    <p>Formularz kontaktowy wygląda na prosty element strony, ale to jedno z najważniejszych miejsc, w którym klient zostawia nam swoje dane i zapytanie. Jeśli zawiedzie po cichu, tracimy zlecenia i nikt się o tym nie dowiaduje. Jeśli zostanie źle zabezpieczony, staje się źródłem spamu, a nawet wycieku danych.</p>
    <p>Ten tekst opisuje, jak podejść do formularza w typowej, tanio utrzymywanej firmowej stronie: napisanej w <strong>PHP</strong>, na <strong>hostingu współdzielonym</strong>, często z kodem, który wygenerowała <strong>sztuczna inteligencja</strong>.</p>

    <h2>Najpierw biznes, potem technologia</h2>
    <p>Zanim ktokolwiek napisze linijkę kodu, firma powinna odpowiedzieć na pięć pytań. Formularz bez właściciela procesu kończy się tym, że wiadomości lądują w skrzynce, której nikt nie czyta.</p>
    <ul>
        <li><strong>Kto odpowiada za obsługę zapytań?</strong> Powinna to być konkretna osoba albo zespół, a nie „ktoś z biura”.</li>
        <li><strong>Ile mamy czasu na odpowiedź?</strong> Warto ustalić SLA z góry, np. do jednego dnia roboczego.</li>
        <li><strong>Gdzie trafia zgłoszenie?</strong> Skrzynka e-mail, baza danych, CRM czy system zgłoszeń.</li>
        <li><strong>Co się dzieje, gdy nikt nie odpowiada?</strong> Potrzebne jest przypomnienie lub eskalacja do przełożonego.</li>
        <li><strong>Jak długo przechowujemy dane (RODO)?</strong> Kto może je usunąć na żądanie klienta.</li>
    </ul>

    <h2>Droga wiadomości: od klienta do handlowca</h2>
    <div class="ss-tps__journey">
        <div class="ss-tps__step"><b>1</b><strong>Klient wysyła formularz</strong><p>Wypełnia tylko niezbędne pola na stronie.</p></div>
        <div class="ss-tps__step"><b>2</b><strong>Weryfikacja serwera</strong><p>Sprawdzenie tokenu CSRF, honeypota i poprawności danych.</p></div>
        <div class="ss-tps__step"><b>3</b><strong>Zapis w bazie danych</strong><p>Najpierw trwały zapis ze statusem „oczekuje”, dopiero potem e-mail.</p></div>
        <div class="ss-tps__step"><b>4</b><strong>Potwierdzenie dla klienta</strong><p>Klient od razu widzi „Dziękujemy” i dostaje automatyczny e-mail.</p></div>
        <div class="ss-tps__step"><b>5</b><strong>Kolejka i wysyłka SMTP</strong><p>Cron wysyła zaległe wiadomości i ponawia próbę przy błędzie.</p></div>
        <div class="ss-tps__step"><b>6</b><strong>Obsługa przez handlowca</strong><p>Handlowiec odpowiada jednym kliknięciem dzięki Reply-To i zamyka sprawę.</p></div>
    </div>

    <div class="ss-tps__callout">
        <strong>Kluczowa zasada:</strong> nie opieraj się wyłącznie na e-mailu. E-mail może trafić do spamu, nie dojść albo zostać skasowany. Zapis w bazie jest naszą kopią bezpieczeństwa i dowodem, że zgłoszenie wpłynęło.
    </div>

    <h2>Kto fizycznie wysyła wiadomość</h2>
    <table>
        <thead>
            <tr>
                <th>Metoda</th>
                <th>Jak działa</th>
                <th>Zalety</th>
                <th>Ryzyka</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th scope="row">PHP <code>mail()</code></th>
                <td>Wbudowana funkcja hostingu</td>
                <td>Najprostsza do uruchomienia</td>
                <td>Często wpada do spamu, brak uwierzytelnienia i brak zwrotki</td>
            </tr>
            <tr>
                <th scope="row">SMTP + <code>noreply</code></th>
                <td>Prawdziwa skrzynka na własnej domenie + SPF, DKIM, DMARC</td>
                <td>Wysoka dostarczalność, Reply-To ustawione na klienta</td>
                <td>Wymaga konfiguracji DNS i monitorowania odpowiedzi na noreply</td>
            </tr>
            <tr>
                <th scope="row">Usługa transakcyjna</th>
                <td>Zewnętrzne API pocztowe</td>
                <td>Statystyki doręczeń, odbicia, wysoka reputacja</td>
                <td>Dodatkowy koszt i zależność od zewnętrznego dostawcy</td>
            </tr>
        </tbody>
    </table>

    <h2>Kolejka wysyłania, boty i kod z AI</h2>
    <p>Na hostingu współdzielonym wysyłka e-maila w trakcie żądania HTTP sprawia, że strona „mieli” się przy każdym zgłoszeniu, a chwilowa awaria poczty gubi wiadomość. Dlatego formularz zapisuje wiadomość w kolejce ze statusem <code>oczekuje</code>, a zadanie cykliczne (cron) co minutę wysyła zaległe wpisy i ponawia próbę po 5 minutach, godzinie i dobie.</p>
    <p>Przed botami chronią warstwy działające razem: <strong>honeypot</strong> (ukryte pole), nowoczesna CAPTCHA (np. Cloudflare Turnstile), limit zgłoszeń z jednego IP oraz minimalny czas wypełnienia. Po stronie serwera obowiązkowe są: <strong>token CSRF</strong>, walidacja, zapytania przygotowane (PDO), escapowanie (XSS), HTTPS oraz trzymanie haseł poza katalogiem publicznym. Kod wygenerowany przez AI traktuj jak szkic od stażysty — zawsze wymaga przeglądu drugiej osoby.</p>

    <h2 id="checklista-it">Checklista dla działu IT</h2>
    <div class="ss-tps__checklist-grid">
        <div class="ss-tps__check-card">
            <h3>1. Proces i RODO</h3>
            <ul>
                <li>Wskazany właściciel biznesowy i zastępca na urlop.</li>
                <li>Ustalone SLA odpowiedzi (np. 1 dzień roboczy).</li>
                <li>Klauzula RODO i osobna, niezaznaczona zgoda marketingowa.</li>
                <li>Polityka retencji i usuwania starych zgłoszeń.</li>
            </ul>
        </div>
        <div class="ss-tps__check-card">
            <h3>2. Zapis i wysyłka</h3>
            <ul>
                <li>Najpierw zapis w bazie danych, potem wysyłka e-maila.</li>
                <li>Wysyłka przez SMTP z rekordami SPF, DKIM i DMARC.</li>
                <li>Nagłówek <code>Reply-To</code> ustawiony na adres klienta.</li>
                <li>Kolejka z cronem, ponawianiem i alertem po błędach.</li>
            </ul>
        </div>
        <div class="ss-tps__check-card">
            <h3>3. Bezpieczeństwo i boty</h3>
            <ul>
                <li>Token CSRF i walidacja po stronie serwera.</li>
                <li>PDO / prepared statements oraz escapowanie HTML (XSS).</li>
                <li>Honeypot + Turnstile/CAPTCHA + limit z jednego IP.</li>
                <li>Brak załączników (lub ścisłe ograniczenia poza public).</li>
            </ul>
        </div>
        <div class="ss-tps__check-card">
            <h3>4. Kod z AI i monitoring</h3>
            <ul>
                <li>Code review drugiej osoby, brak haseł na sztywno w kodzie.</li>
                <li>Testy błędnych danych, telefonów i braku poczty.</li>
                <li>Alert, gdy przez 48 godzin nie wpłynęło żadne zgłoszenie.</li>
                <li>Comiesięczne uzgodnienie bazy z liczbą obsłużonych spraw.</li>
            </ul>
        </div>
    </div>

    <aside class="pg-article__download" style="--pg-article-download-image: url('{{ asset($article->imagePath('cta-checklista.jpg')) }}')">
        <p><strong>Checklista dla działu IT</strong>Wszystkie pytania kontrolne do wydrukowania i pełny poradnik w jednym pliku PDF.</p>
        <a class="pg-button" href="{{ asset($article->pdfPath()) }}" download>Pobierz checklistę PDF</a>
    </aside>

    <h2>Podsumowanie</h2>
    <p>Dobry formularz kontaktowy nie gubi zgłoszeń nawet wtedy, gdy zawiedzie serwer pocztowy. Zapisz wiadomość w bazie, wyślij ją przez uwierzytelnione SMTP z kolejką, chroń formularz przed botami i monitoruj ciszę — wtedy skrzynka przestanie być tajemnicą.</p>
    <p class="pg-article__meta">Okładki: ilustracje wygenerowane przez AI (motywy z rozmowy projektowej: Sherlock Holmes, Czarna dziura, Skrzynka bez dna).</p>
</div>
