# Architektura

Szczegóły architektury, na które [CLAUDE.md](CLAUDE.md) się powołuje: lokalne środowisko, assety, układ paczek,
mechanizm stref i kaskada tłumaczeń. Codzienne polecenia (baza, wdrożenie, wydanie): [CONTRIBUTING.md](CONTRIBUTING.md).

## Lokalne środowisko

simplysmart13 to aplikacja Laravel 13 (PHP ^8.4, baza MySQL 8 — lokalnie wg `.env`; testy na SQLite w pamięci
z `phpunit.xml`), serwowana lokalnie pod `https://simplysmart13.local` (`public/` to document root; vhost i pula
PHP-FPM w `infrastructure/config/`, certyfikat mkcert w `infrastructure/ssl/`). Cały katalog `infrastructure/` jest
lokalny i poza repozytorium (`.gitignore`) — nigdy go nie commitować.

## Assety

`npm run build` / `npm run dev` uruchamiają orchestrator paczki `polygon`
(`vendor/simplysmart/polygon/bin/assets.mjs`), który buduje każdą paczkę jej własnym `vite.config.js` do committowanego
`public/build/` paczki, pod katalogiem `root`, jaki ustawia jej config (`src/` w układzie paczki typu `src/` — polygon
`docs/strefy.md` → „Układ paczki”). Zależności npm (Vite, `sass` i inne, np. `iconify-icon`, które paczki importują po
nazwie) żyją wyłącznie w `package.json` tego projektu. Potem buduje się projekt swoim stockowym `vite.config.js`.
`php artisan polygon:assets` linkuje zbudowane assety do poza-repozytoryjnego `public/vendor/<paczka>` (deploy go
uruchamia); widoki stref ładują je przez `@packageAssets`, nie `@vite`.

Tryby kolorów (jasny, ciemny, WCAG, WCAG z wysokim kontrastem) i pliki `theme.scss` każdej strefy:
`vendor/simplysmart/polygon/docs/assety.md`. Ikony to nazwy Iconify `zestaw:ikona` pokazywane przez komponent webowy
`iconify-icon` (ikony interfejsu z lokalnych zestawów strefy, te wybierane przez użytkownika walidowane regułą
polygonu `Rules\IconName`; ikony w mailach wyłącznie jako PNG): `vendor/simplysmart/polygon/docs/ikony.md`.

## Układ paczek i strefy

Układ paczki (polygon `docs/strefy.md` → „Układ paczki”): klasy w `src/app/` (PSR-4: `Providers/`,
`Console/Commands/`, `Http/Controllers/`, `View/Composers/`, `Enums/`, `Support/`, katalogi domenowe), zasoby
w `src/{config,database,lang,public,resources,routes}`; katalog główny paczki trzyma tylko pliki deweloperskie
(`composer.json`, `vite.config.js` z `root: 'src'`, `phpstan.neon`, `pint.json`, `tests/`, `docs/`, `bin/`). Widoki
paczki używają jej własnego SCSS i tokenów, nigdy Tailwinda (Tailwind jest tylko dla stockowych stron projektu).

### `simplysmart/polygon`

Paczka `require` — rdzeń: każda migracja (wliczając stockowe `users`, `cache`, `jobs` Laravela), modele bazowe,
słowniki, organizacje, strefy, fakturowanie, kalendarz, assety. Mapa tematów:
`vendor/simplysmart/polygon/docs/README.md`; reguły schematu i modeli: `docs/baza-danych.md`. Reguły dla projektu:

- Brak `app/Models/`, `database/migrations/`, `database/seeders/` ani `database/factories/` tutaj. Konta strefy
  `polygon` żyją w `polygon_accounts` (guard `polygon`, `php artisan polygon:account:create {email} {name}
  [--role=*]`); `users` jest tylko dla kont frontendu (`Models\User` polygonu, guard `web`).
- Migracje tworzą wyłącznie schemat — nigdy nie wstawiają danych ani nie wołają seedera; dane referencyjne pochodzą
  z seederów każdej paczki (`DatabaseSeeder::BASE`, inne paczki przez `Database\PackageSeeders`); nowe tabele
  przechodzą listę kontrolną (§13) w paczce, która je posiada. `db:seed` stosuje też pliki instalacyjne JSON
  (`src/database/install/polygon.json` plus `POLYGON_INSTALL_FILES` projektu; `docs/instalacja.md`).
- Role: `spatie/laravel-permission` z zespołami = organizacjami, konfigurowane wyłącznie przez
  `Permissions\PermissionDefaults` (nigdy nie publikować `config/permission.php`); konto strefy może mieć różne role
  w każdej organizacji, a żądania liczą role bieżącej organizacji; `hero` i konta bez organizacji trzymają role
  globalne.
- Kontekst organizacji konta strefy: `Contracts\CurrentOrganization` (przełącznik
  `<strefa>.account.organization.switch`, domyślny `<strefa>.account.organization.default`); organizacja hero
  „Simplysmart” (`Organization::HERO_ID`) nigdy nie pokazuje się na frontendach stref (`contexts()`, `visible()`).

### Strefy

Każda strefa jest rejestrowana przez provider swojej paczki, rozszerzający `Zones\ZoneServiceProvider` polygonu
(strefa `polygon` też), z własnym segmentem URL, prefiksem nazw tras, guardem, modelem `<strefa>_accounts`
(`Models\ZoneAccount`) i sesją; zawsze nazywaj guard jawnie (`Auth::guard('<strefa>')`, `actingAs($konto, '<strefa>')`)
— domyślny guard `web` jest tylko dla kont frontendu `users`. Polygon nie ma własnych widoków ekranów stref (poza
layoutem Wiki/Docs/Preview, `docs/dokumentacja.md`, publiczną stroną startową przed premierą `polygon.home`,
`public.php`, i publicznymi artykułami `polygon.articles.show`, `docs/artykuly.md`): ekrany logowania, konta i maile
dostarcza paczka strefy (`views` / `mail.views`). Trasy, kontroler, widoki i rejestr źródeł Wiki/Docs/Preview są zawsze
w polygonie; samo renderowanie Markdown (`league/commonmark`) i żywych przykładów Preview jest za kontraktami
polygonu i żyje w osobnej paczce `simplysmart/wiki` — wyłącznie `require-dev`, nigdy instalowana na produkcji
(`composer install --no-dev`). Bez niej polygon serwuje artefakt wyeksportowany wcześniej komendą `wiki:export`
(`docs/dokumentacja.md` → „Renderowanie: żywe (dev) albo statyczne (produkcja)”). Role pochodzą z katalogu ról plików instalacyjnych, osobno dla
każdego guardu strefy.

Testy mechanizmu stref używają fikstur `alpha`, `beta`, `gamma` i `open` (polygon `tests/Fixtures/Zones`,
`tests/Integration/Zones/ZoneTestCase`); paczka strefy testuje swoją integrację we własnym `tests/Integration`,
uruchamianym tutaj na paczkę przez `vendor/bin/package-check` (`php artisan test
vendor/simplysmart/<paczka>/tests/Integration`) — tylko dla paczek zainstalowanych w tym projekcie, nigdy dla
każdej paczki w `../packages/`, i nigdy scalanym w jeden zestaw PHPUnit.

### `simplysmart/wiki`

Paczka `require-dev` (projektu i `polygon`) — silnik renderujący Wiki/Docs/Preview (`league/commonmark`,
`MarkdownRenderer`, `LivePageLoader`, `PreviewExample`): nigdy instalowana na produkcji
(`DEPLOY_WITHOUT=deploy,wiki` w scentralizowanej konfiguracji każdego wdrażanego projektu — `simplysmart/deploy`
niżej). Komenda
`php artisan wiki:export` zapisuje statyczny artefakt, który polygon serwuje bez niej. Szczegóły:
`vendor/simplysmart/polygon/docs/dokumentacja.md`.

### `simplysmart/deploy`

Paczka `require-dev` (projektu, bez zależności od Laravela ani innych paczek simplysmart) — narzędzia wydań
(`vendor/bin/version-release`) i wdrożeń (`vendor/bin/deploy`, `vendor/bin/composer-private`,
`vendor/bin/package-check`), wydzielone z `simplysmart/polygon`. Nigdy instalowana na produkcji — jak `wiki`,
wymaga `DEPLOY_WITHOUT=deploy,wiki` w konfiguracji każdego wdrażanego projektu. Konfiguracja wdrożeń
(`infrastructure/deploy/vendors/`, `infrastructure/deploy/package-check.json`) jest scentralizowana w samej paczce
(`vendor/simplysmart/deploy/infrastructure/`, poza repozytorium), wspólna dla całego środowiska simplysmart zamiast
osobnej kopii na projekt; `ProjectConfig::vendorsDirectory()` ją rozwiązuje, a `__DIR__`-względne stałe działają
tylko dzięki temu, że lokalne paczki są zawsze repozytorium `path` z `"symlink": true` — mechanizm nigdy nie działa
na serwerze/CI (`composer install --no-dev` go tam nie instaluje; na serwer trafia wyłącznie `remote.sh` przez
`ssh … bash -s`). Szczegóły: `vendor/simplysmart/deploy/docs/deploy.md`.

## Tłumaczenia

Teksty UI i aplikacji idą przez helpery polygonu `text_*` (`text`, `text_action`, `text_data`, `text_file`,
`text_email`) i `local_*` (`local_money`, `local_number`, `local_date`, `local_day`, `local_month`), nigdy przez
`__()`. Kaskada to paczka → polygon → `lang/` projektu → sam klucz, tylko w bieżącym locale (bez języka zapasowego),
więc brakujące tłumaczenie pokazuje swój klucz.

Polskie teksty frameworka (`validation`, `auth`, `passwords`, `pagination`) pochodzą z `src/lang/pl/` polygonu;
nadpisuj pojedynczy plik w `lang/pl/<plik>.php` projektu tylko na prośbę użytkownika. Nadpisuj tekst paczki
w `lang/vendor/<paczka>/<locale>/<plik>.php` (albo importuj wypełniony szablon przez
`php artisan polygon:translations:import`); nigdy nie publikuj masowo tłumaczeń paczki. Szczegóły:
`vendor/simplysmart/polygon/docs/tlumaczenia.md`.
