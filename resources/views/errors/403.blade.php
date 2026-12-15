{{-- Strona błędu 403: jedyny widok z przestrzeni `errors::` w projekcie (Illuminate\Foundation\Exceptions\Handler::getHttpExceptionView szuka `errors::403` w resources/views/errors), więc Laravel renderuje ją zamiast domyślnej strony Symfony, która treść wyjątku pomija. Treść z `abort_unless(..., text(...))` dowolnego middleware'u trafia tu jako $exception->getMessage(); bez niej — tekst zastępczy z lang/pl/errors.php. Styl jak welcome.blade.php (tokeny i klasy .ss-* z systemu wizualnego simplysmart), bez assetów. Przycisk „Wstecz” cofa w historii przeglądarki; bez historii (wejście bezpośrednie) prowadzi na stronę główną. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ text('errors.403.title') }} — {{ config('app.name') }}</title>
    <style>
        :root {
            color-scheme: light dark;
            --ss-palette-bleached-silk: #f7f7f6;
            --ss-palette-first-star: #dbdad6;
            --ss-palette-mountain-mist: #a4a3a0;
            --ss-palette-welded-iron: #6e6e6c;
            --ss-palette-black-olive: #373736;
            --ss-color-bg: light-dark(var(--ss-palette-bleached-silk), var(--ss-palette-black-olive));
            --ss-color-surface: light-dark(#ffffff, color-mix(in srgb, var(--ss-palette-black-olive) 80%, var(--ss-palette-welded-iron) 20%));
            --ss-color-surface-muted: light-dark(var(--ss-palette-first-star), color-mix(in srgb, var(--ss-palette-black-olive) 65%, var(--ss-palette-welded-iron) 35%));
            --ss-color-border: light-dark(var(--ss-palette-first-star), color-mix(in srgb, var(--ss-palette-black-olive) 60%, var(--ss-palette-welded-iron) 40%));
            --ss-color-text: light-dark(var(--ss-palette-black-olive), var(--ss-palette-bleached-silk));
            --ss-color-muted: light-dark(var(--ss-palette-welded-iron), var(--ss-palette-mountain-mist));
            --ss-color-accent: light-dark(var(--ss-palette-black-olive), var(--ss-palette-bleached-silk));
            --ss-radius-card: 1rem;
            --ss-radius-control: 0.875rem;
            --ss-radius-frame: 1.75rem;
            --ss-frame-padding: 0.75rem;
            --ss-shadow-frame: 0 1px 2px 0 light-dark(rgb(0 0 0 / 0.04), rgb(0 0 0 / 0.3)), 0 24px 48px -28px light-dark(rgb(0 0 0 / 0.18), rgb(0 0 0 / 0.6));
            --ss-font-sans: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            --ss-space-2: 0.5rem;
            --ss-space-3: 0.75rem;
            --ss-space-4: 1rem;
            --ss-space-8: 2rem;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--ss-color-bg);
            color: var(--ss-color-text);
            font-family: var(--ss-font-sans);
            line-height: 1.5;
        }

        .ss-muted { color: var(--ss-color-muted); }

        .ss-frame {
            --ss-radius-nested: calc(var(--ss-radius-frame) - var(--ss-frame-padding));
            display: flex;
            flex-direction: column;
            gap: var(--ss-frame-padding);
            padding: var(--ss-frame-padding);
            border: 1px solid var(--ss-color-border);
            border-radius: var(--ss-radius-frame);
            background: var(--ss-color-surface);
            box-shadow: var(--ss-shadow-frame);
        }

        .ss-card {
            padding: var(--ss-space-8);
            border: 1px solid var(--ss-color-border);
            border-radius: var(--ss-radius-nested);
            background: var(--ss-color-surface-muted);
            border-color: var(--ss-color-border);
        }

        .ss-error {
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: var(--ss-space-4);
        }

        .ss-error__card { width: 100%; max-width: 32rem; }

        .ss-error__eyebrow {
            margin: 0 0 var(--ss-space-2);
            font-size: 0.8125rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--ss-color-muted);
        }

        .ss-error__title { margin: 0 0 var(--ss-space-3); font-size: 1.25rem; font-weight: 600; }
        .ss-error__lead { max-width: 28rem; margin: 0 0 var(--ss-space-8); }

        .ss-button {
            display: inline-flex;
            gap: var(--ss-space-2);
            align-items: center;
            padding: var(--ss-space-2) var(--ss-space-4);
            border: 1px solid var(--ss-color-border);
            border-radius: var(--ss-radius-control);
            background: var(--ss-color-surface);
            color: var(--ss-color-text);
            font: inherit;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
        }

        .ss-button svg { width: 1rem; height: 1rem; }
    </style>
</head>
<body>
    <div class="ss-error">
        <main class="ss-frame ss-error__card">
            <section class="ss-card">
                <p class="ss-error__eyebrow">{{ text('errors.403.eyebrow') }}</p>
                <h1 class="ss-error__title">{{ text('errors.403.title') }}</h1>
                <p class="ss-error__lead ss-muted">{{ $exception->getMessage() !== '' ? $exception->getMessage() : text('errors.403.lead') }}</p>

                <a href="{{ url('/') }}" class="ss-button" onclick="if (window.history.length > 1) { window.history.back(); return false; }">
                    <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="m12 19-7-7 7-7"></path></svg>
                    {{ text('errors.back') }}
                </a>
            </section>
        </main>
    </div>
</body>
</html>
