{{-- Strona powitalna (`simplysmart.welcome`, routes/root.php): film Polygon na całym ekranie (public/welcome/polygon.mp4),
po jego zakończeniu przejście na artykuły. Autoodtwarzanie bez dźwięku (wymóg przeglądarek), przyciski „Pomiń film”
i „Włącz dźwięk” (WCAG 2.2.2: ruchomą treść można zatrzymać); przy prefers-reduced-motion film nie startuje sam.
Pasy obok filmu biorą kolor z krawędzi bieżącej klatki (canvas), więc zlewają się z filmem także w czarnych scenach.
Bez sesji, ciasteczek i assetów: style i skrypt inline. --}}
@php
    $articles = route(\Simplysmart\Polygon\Http\Controllers\Articles\ListArticlesController::INDEX_ROUTE);
    $video = asset('vendor/' . \Simplysmart\Simplysmart\Providers\SimplysmartServiceProvider::PACKAGE . '/welcome/polygon.mp4');
@endphp
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Polygon — simplysmart</title>
    <meta name="description" content="Polygon od simplysmart: jeden core, wiele możliwości. Zobacz film i przeczytaj artykuły.">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="preload" href="{{ $video }}" as="video" type="video/mp4">
    <style>
        /* Tło startowe jak pierwsza klatka; dalej skrypt ustawia kolor krawędzi bieżącej klatki. */
        :root { --welcome-bg: #000; }
        html, body { height: 100%; margin: 0; background: var(--welcome-bg); transition: background-color 0.25s linear; color: #10231c; font: 500 1rem/1.4 system-ui, sans-serif; }
        .welcome { position: fixed; inset: 0; }
        .welcome video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; background: transparent; }
        .welcome__bar { position: fixed; top: 1rem; right: 1rem; display: flex; flex-wrap: wrap; gap: 0.5rem; justify-content: flex-end; }
        .welcome__bar a, .welcome__bar button { display: inline-flex; align-items: center; min-height: 3rem; padding: 0 1.25rem; border: 1px solid rgb(255 255 255 / 0.55); border-radius: 999px; background: rgb(11 31 25 / 0.72); color: #fff; font: inherit; text-decoration: none; cursor: pointer; backdrop-filter: blur(6px); }
        .welcome__bar a:hover, .welcome__bar button:hover { background: rgb(16 160 106 / 0.85); }
        .welcome__bar :focus-visible { outline: 3px solid #7ee0b5; outline-offset: 3px; }
        .welcome__play[hidden] { display: none; }
    </style>
</head>
<body>
    <main class="welcome">
        <video id="welcome-video" src="{{ $video }}" muted playsinline preload="auto" aria-label="Film o Polygon od simplysmart"></video>
        <div class="welcome__bar">
            <button type="button" class="welcome__play" id="welcome-play" hidden>Odtwórz film</button>
            <button type="button" id="welcome-sound" aria-pressed="false">Włącz dźwięk</button>
            <a href="{{ $articles }}">Pomiń film i przejdź do artykułów</a>
        </div>
        <noscript><p><a href="{{ $articles }}">Przejdź do artykułów</a></p></noscript>
    </main>
    <script>
        (() => {
            const video = document.getElementById('welcome-video');
            const play = document.getElementById('welcome-play');
            const sound = document.getElementById('welcome-sound');
            const showPlay = () => { play.hidden = false; };

            // Kolor pasów: średnia z brzegów klatki zmniejszonej do 16×20 px (film z tego samego źródła, canvas czytelny).
            const canvas = document.createElement('canvas');
            canvas.width = 16;
            canvas.height = 20;
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            const root = document.documentElement.style;
            const sampleEdges = () => {
                if (video.readyState < 2) return;
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
                let r = 0, g = 0, b = 0, n = 0;
                for (let y = 0; y < canvas.height; y++) {
                    for (const x of [0, canvas.width - 1]) {
                        const i = (y * canvas.width + x) * 4;
                        r += data[i]; g += data[i + 1]; b += data[i + 2]; n++;
                    }
                }
                root.setProperty('--welcome-bg', `rgb(${Math.round(r / n)} ${Math.round(g / n)} ${Math.round(b / n)})`);
            };
            const onFrame = () => {
                sampleEdges();
                'requestVideoFrameCallback' in video ? video.requestVideoFrameCallback(onFrame) : setTimeout(onFrame, 100);
            };
            video.addEventListener('loadeddata', sampleEdges);
            onFrame();

            video.addEventListener('ended', () => location.assign(@json($articles)));
            video.addEventListener('error', () => location.assign(@json($articles)));
            play.addEventListener('click', () => { play.hidden = true; video.play(); });
            sound.addEventListener('click', () => {
                video.muted = !video.muted;
                sound.setAttribute('aria-pressed', String(!video.muted));
                sound.textContent = video.muted ? 'Włącz dźwięk' : 'Wycisz';
            });

            if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
                showPlay();
            } else {
                video.play().catch(showPlay);
            }
        })();
    </script>
</body>
</html>
