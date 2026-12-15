# Changelog

Format oparty na [Keep a Changelog](https://keepachangelog.com/pl/1.1.0/).

## [Unreleased]

### Added

- Portal klienta paczki `simplysmart/board` (etap 8): strefa `board_client` pod `/portal` (`BOARD_CLIENT_SLUG`) dla
  osób klientów, z dostępem nadawanym w ustawieniach strefy `board`; wdrożenie uruchamia migrację jej tabel
  (board 351a3ce, polygon 81a0069, shop 875dac7).
- Paczka `simplysmart/board` (etap 0): strefa zespołu `board` (`BOARD_SLUG`, domyślnie `/board`), logowanie kodem
  z e-maila i PIN-em, komenda `board:account:create`, role `owner`, `manager`, `developer`, `support`; wdrożenie
  uruchamia migrację tabel strefy (board 6ad2e27).
- Strefa `board` w Fluent 2 (etap 1): własne ekrany logowania i blokady, powłoka z paskiem bocznym i navbarem, tryby
  WCAG; nowe ustawienia `BOARD_WORK_HOURS_START`, `BOARD_WORK_HOURS_END`, `BOARD_WORK_DAYS`, `BOARD_SLA_DEFAULT_CLOCK`,
  `BOARD_TIME_MAX_RUNNING_HOURS` (board 97d8fdd).
- Strefa `board`: klienci i projekty (etap 2) — wdrożenie uruchamia migrację tabel projektów, a `db:seed` dodaje
  słownik etapów projektu (board b4180d4).
- Strefa `board`: zgłoszenia i SLA (etap 3) — wdrożenie uruchamia migrację tabel zgłoszeń i kolejek (board 6175bdb).
- Strefa `board`: czas pracy (etap 4) — wdrożenie uruchamia migrację tabel czasu pracy (board 89e0e5a).
- Sejf haseł w strefie `board` (etap 5): wpisy szyfrowane osobnym kluczem `BOARD_VAULT_KEY` (`php artisan
  board:vault:key`), podgląd po PIN-ie konta, linki czasowe i dziennik dostępu; wdrożenie uruchamia migrację tabel
  sejfu, a klucz trzeba wygenerować na każdym serwerze i zachować jego kopię (board 7279bcc).
- Integracja poczty w strefie `board` (etap 6): skrzynka IMAP organizacji, synchronizacja na kolejce i w cronie
  (`board:mail:sync` w harmonogramie `polygon-cron`), import maili do zgłoszeń bez duplikatów; nowa zależność
  `webklex/php-imap` w `composer.lock` (board 6c68131).
- Import danych startowych strefy `board` (etap 7): komenda `board:import` klientów i projektów z pliku CSV
  (board 66780fb).
- Strefa `board` po przeglądzie SOLID i DRY (etap 9): wspólne rozwiązywanie rekordów formularzy, zapytania
  wstrzykiwane w kontrolery, szyfrowanie skrzynki IMAP na enumie polygonu (board 469bea9).

### Changed

- `composer deploy -- <projekt>` sprawdza bramki projektu (`check:project`: lint, analiza, testy `Unit` i `Feature`)
  oraz tylko paczkę `simplysmart/<projekt>` z paczkami, z których korzysta — każdą osobno (`vendor/bin/package-check`
  z polygon); wdrożenie polygon nie uruchamia już testów paczek, które z niego korzystają. `composer check` sprawdza
  wszystkie paczki, też każdą osobno, a zestaw PHPUnit `Packages` zniknął z `phpunit.xml`.
- `composer deploy -- <projekt>` znajduje konfigurację projektu także w dowolnym podkatalogu
  `infrastructure/deploy/vendors/<katalog>/<projekt>.env`, np. po zmianie nazwy projektu w dotychczasowym katalogu
  (polygon 4e3f1d9).
- Kalendarz polygon: długość slotu na jeden dzień z przeliczeniem kolejki wykonawcy (nowa tabela
  `resource_schedule_days` — wdrożenie uruchamia migrację), kolejka nadliczbowych od końca ostatniego pełnego slotu
  i slot grafiku od 1 minuty (polygon 210e0a9); przeliczenie kolejki jednego bloku i stała zmiana długości slotu
  z przeliczeniem wszystkich przyszłych dni (polygon e4761ea), także od wybranego dnia (polygon 4a0b32d).
- Ponowne przeliczenie kolejki tego samego dnia nie kończy się błędem bazy (polygon 18f8670).
- Stała zmiana długości slotu od wybranego dnia obejmuje wszystkie dni tygodnia wykonawcy w jednostce (polygon 90f7fd9).

### Fixed

- Strona błędu 403 pokazuje właściwy komunikat (np. z `abort_unless`) zamiast gołego kodu „403”, z przyciskiem
  „Wstecz”.

### Security

- Odbiór poczty IMAP na wspólnym kliencie polygonu (DirectoryTree/ImapEngine, nowa zależność
  `directorytree/imapengine-laravel`) zamiast webklex: połączenie zawsze szyfrowane z weryfikacją certyfikatu, treść
  maili zgłoszeń `simplysmart/board` szyfrowana w bazie, opcjonalny folder archiwum skrzynki; wdrożenie uruchamia
  migrację board (polygon b9e50c5, board dacd52a).
- Symfony 8.2.0 (`symfony/mailer`, `symfony/routing`, `symfony/http-kernel` i pozostałe): poprawki podatności — atak
  pośrodku mógł obejść `MAIL_REQUIRE_TLS` i wstrzyknąć odpowiedzi serwera po STARTTLS, a generowane adresy mogły
  wskazywać inny host.
- simplysmart/polygon z nagłówkami bezpieczeństwa każdej odpowiedzi, odporniejszym liczeniem błędnych PIN-ów
  i ochroną przed SSRF; `.env.example` ma nowe klucze `POLYGON_HMAC_KEY` i `POLYGON_TRUSTED_PROXIES`.

## [13.2.0] - 2026-11-29

### Added

- Zmienne `POLYGON_TEST_MYSQL_DATABASE`/`_USERNAME`/`_PASSWORD` (`.env.example`): osobna, pusta baza MySQL do `tests/Feature/Calendar/BookingConcurrencyTest.php` (test blokad wierszy — SQLite w pamięci nie blokuje); bez nich test jest pomijany.

### Changed

- Wzór konfiguracji wdrożenia: `vendor/simplysmart/polygon/src/resources/deploy/deploy-vendor.env.example` (polygon w układzie `src/`); plik instalacji polygonu: `vendor/simplysmart/polygon/src/database/install/polygon.json`.
- `simplysmart/polygon` 1.0.0: publiczna strona `/polygon` przed premierą z zapisem na start, zgodą na cookies
  z ustawieniami kategorii, polityką prywatności i polityką cookies, przełącznikiem trybu kolorów oraz oknem „Dostępność”
  (rozmiar tekstu A / AA / AAA, tryby WCAG i WCAG duży kontrast). Administrator danych w politykach:
  `POLYGON_PRELAUNCH_CONTROLLER` i `POLYGON_PRELAUNCH_PRIVACY_EMAIL`.
- Strona startowa (`/`): neutralna paleta szarości (Bleached Silk, First Star, Mountain Mist, Welded Iron, Black Olive) zamiast niebieskawej, w obu motywach jasnym i ciemnym.

## [13.1.0] - 2026-11-12

### Added

- Ikony Iconify (`simplysmart/polygon`, `docs/ikony.md`): web component `iconify-icon` (zależność npm projektu, `package.json`), nazwy `zestaw:ikona`, dozwolone zestawy do wyboru przez użytkownika (`POLYGON_ICON_SETS`, domyślnie lucide, fluent, tabler, healthicons) ze sprawdzaniem ikony w API Iconify (`POLYGON_ICONIFY_API`) i komendy `polygon:icons:subset` oraz `polygon:icons:png` (ikony do e-maili jako PNG).
- Reset PIN-u na stronie bezpieczeństwa konta strefy (`simplysmart/polygon`): po wpisaniu obecnego PIN-u PIN zostaje usunięty, konto wylogowane ze wszystkich urządzeń, osoba dostaje potwierdzenie e-mailem, a przy następnym logowaniu kodem z e-maila osoba ustawia nowy PIN.
- Domyślna organizacja po zalogowaniu per osoba (`simplysmart/polygon`): zapisana w `json_default_settings` konta strefy — przez samą osobę w przełączniku organizacji albo w pliku instalacji (`accounts[].defaults.organization`); bez niej, jak dotąd, najstarsze członkostwo.
- Build assetów paczek (`simplysmart/polygon`): `npm run build` / `npm run dev` budują Vite każdą paczkę z jej `vite.config.js` (SCSS przez `sass`) i projekt; `php artisan polygon:assets` udostępnia build pod `public/vendor/<paczka>`, także w deployu. Tryby kolorystyczne jasny, ciemny, WCAG i WCAG duży kontrast z osobnymi `theme.scss` strefy.
- Organizacje i personel w plikach instalacji (`simplysmart/polygon`): sekcja `organizations` (drzewo, typ jednostki, dane firmy) i `organizations` w kontach stref; nowy typ jednostki „Siedziba”; `"parent": "simplysmart"` wpina organizację pod niewidoczną we frontendzie organizację hero (root operatora).
- Wdrożenie przesyła opcjonalny plik instalacji projektu `infrastructure/deploy/vendors/<projekt>.json` do przed-produkcji i na serwer, a po migracjach uruchamia typy jednostek (`polygon:organizations:seed`) i pliki instalacji (`polygon:install`).
- Role kont stref per organizacja (`simplysmart/polygon`): konto może mieć w każdej organizacji inne role (np. właściciel w jednej, lekarz w drugiej), a uprawnienia liczą się w bieżącej organizacji z przełącznika; w plikach instalacji `accounts[].organizations` jako `{"<organizacja>": ["<rola>"]}`. Hero i konta bez organizacji mają role globalne.
- Strona startowa po zalogowaniu wybierana przez strefę (`simplysmart/polygon`, klucz `home` configu strefy): np. pulpit roli konta w bieżącej organizacji; bez niej — jak dotąd pulpit strefy.

### Changed

- Rezerwacje nadliczbowe (`simplysmart/polygon`) dostają własne, kolejne godziny po końcu bloku grafiku (co długość slotu, na jeden slot) zamiast wspólnej godziny końca bloku; zapisane wcześniej porządkuje jednorazowo `php artisan polygon:calendar:overflow-repair`. Grafiku z przyszłymi rezerwacjami nadliczbowymi nie można już usunąć.
- `composer deploy` przed wdrożeniem uruchamia pełne bramki jakości — nowy `composer check` (lint, PHPStan, wszystkie zestawy testów oraz `composer check` zainstalowanych paczek) — i zatrzymuje się przy pierwszym błędzie, także z `--dry-run`.
- Wdrożenie czyści cache konfiguracji, tras i widoków zaraz po instalacji paczek, restartuje workery kolejki i może przeładować PHP-FPM poleceniem `DEPLOY_RELOAD` / `PREPRODUCTION_RELOAD` z konfiguracji projektu (`simplysmart/polygon`), żeby opcache nie serwował starego kodu.
- README opisuje system biznesowo (dla kogo, co zyskuje firma na starcie, jakość wdrożeń); opis techniczny — stos, baza danych, testy, standardy kodu i wdrożenie — przeniesiony do `CONTRIBUTING.md` i zaktualizowany (role spatie z zespołami-organizacjami, oba układy konfiguracji wdrożeń, seed typów jednostek i organizacji hero przy każdym wdrożeniu).
- Wolne terminy dnia dzisiejszego (`simplysmart/polygon`): cały grafik dnia, także sloty, których godzina już minęła — nie znikają w trakcie dnia i można na nie zapisać, także nadliczbowo po końcu bloku; terminów nie ma tylko w dniach wcześniejszych niż dziś.
- Zestaw testów `Packages` uruchamia testy integracyjne tylko paczek zainstalowanych w projekcie (`vendor/simplysmart/*/tests/Integration`) zamiast wszystkich paczek z `../packages/simplysmart/`.

### Fixed

- Strefa z pustym slugiem (np. `BOARD_SLUG=`) zajmuje stronę główną `/` zamiast stockowej strony powitalnej
  Laravela (polygon 9c85623).
- `APP_TIMEZONE` z `.env` działa (`simplysmart/polygon`): stockowy `config/app.php` ma na sztywno UTC, więc aplikacja liczyła czas o godzinę (latem dwie) wcześniej niż czas polski — np. wolne sloty, które już minęły, były pokazywane jako przyszłe.

## [13.0.0] - 2026-11-06

Pierwsze wydanie simplysmart-13 (numer wersji głównej zgodny z Laravel 13).

### Added

- Licencja Simplysmart Restricted Source License 1.0 po polsku (`LICENSE.md`, wersja wiążąca) z tłumaczeniem angielskim (`LICENSE.en.md`) i linkami między nimi; wzór zgłoszenia użytku komercyjnego w `THIRD_PARTY.md`.
- Czysta instalacja Laravel 13.
- Pliki środowiskowe `.env.local`, `.env.staging`, `.env.production` (poza repozytorium; w repozytorium tylko szablon `.env.example`).
- Logi zapisywane dziennie (`LOG_STACK=daily`, plik `storage/logs/laravel-RRRR-MM-DD.log`, retencja 14 dni) we wszystkich środowiskach.
- Laravel Boost i skille agentów jak w skeleton13 (`changelog-before-commit`, `docs-after-tests`, `solid-dry` jako własne skille w lokalnym `.claude/skills/` poza zarządzaniem Boost i poza repozytorium; `laravel-best-practices`, `testing-best-practices`, `infer-conventions`, `tailwindcss-development` z Boost).
- Wdrożenie projektu `composer deploy -- <projekt>`: przed-produkcja na komputerze deweloperskim, potem po potwierdzeniu produkcja przez SSH; paczki lokalne trafiają na serwery z ich repozytoriów git przez świeży manifest wdrożeniowy (`composer.deploy.json` / `.lock`, git-ignorowany); konfiguracje w lokalnym `infrastructure/deploy/vendors/` (wzór `vendor/simplysmart/polygon/resources/deploy/deploy-vendor.env.example`).
- Katalog `infrastructure/` (vhost, pula PHP-FPM, certyfikat mkcert, konfiguracje wdrożeń) jest lokalny i poza repozytorium.
- Podgląd wydania `composer release -- --dry-run`.
- Paczka `simplysmart/polygon` (lokalnie z `../packages/simplysmart/polygon`): narzędzia wydań i wdrożeń oraz rdzeń bazy danych — tabela `users` z kolumnami standardowymi i historią, tabele strefy `polygon_*` i słowniki lokalizacji (`php artisan polygon:localization:seed`).
- Role i uprawnienia `spatie/laravel-permission` (bez zespołów; tabele i konfiguracja z `simplysmart/polygon`).
- Zakładanie kont strefy `polygon` (`polygon_accounts`): `php artisan polygon:account:create {email} {name} [--role=*] [--skip-existing]`; `users` zostaje dla kont frontendu.
- Specyfikacja bazy danych (z `simplysmart/polygon`): odczyty i zarządzanie słownikami, przejścia stanu wiersza, etykiety kolumn każdego modelu w pl i en.
- Domyślna konfiguracja systemu z plików instalacji JSON (`php artisan polygon:install`, także w `db:seed`): role strefy polygon (`guest`, `support`, `owner`, `hero` — root) i konto `support@simplysmart.pl` z rolą `hero` z losowym id poniżej 1000; własne pliki projektu przez `POLYGON_INSTALL_FILES` (wpis w `.env.example`).
- Dni wolne Polski 2026–2027 i kursy NBP walut CHF, EUR, GBP, USD (29.10–05.11.2026) w słownikach (`HolidaysSeeder`, `ExchangeRatesSeeder` z `simplysmart/polygon`, dane jak w skeleton13).
- Polskie komunikaty Laravela (walidacja, logowanie, hasła, paginacja), helpery `text_*` / `local_*` oraz szablon i import tłumaczeń JSON z `simplysmart/polygon`.
- Strona startowa `/` z kartą instalacji simplysmart (funkcje systemu, „Zbudowane na Laravel”), stylami inline i wersją z najnowszego wydania w CHANGELOG.md.
- Pełna historia zmian każdej tabeli danych z aktorem zmian (użytkownik żądania `web`, zadanie kolejki) z `simplysmart/polygon`.
- Strefy i logowanie kodem z e-maila + PIN z `simplysmart/polygon` (blokady, limity, zaufane urządzenia, blokada ekranu, zmiana PIN-u, zapasowy e-mail) z testami mechanizmu na strefach testowych `alpha`, `beta` i `open` (`tests/Fixtures/Zones`); katalog ról każdej strefy w plikach instalacji (dodatkowo `registration`, `doctor`, `accountant`, `analyst`, `manager`).
- Organizacje z `simplysmart/polygon`: typy jednostek, członkostwo kont stref i kontekst organizacji konta zalogowanego w strefie (przełączenie `POST /<strefa>/account/organization`); `db:seed` zakłada organizację hero „Simplysmart” dla kont z rolą `hero`, ukrytą we frontendzie stref. Migracje nie wstawiają danych — dane referencyjne dają wyłącznie seedery (bazowe polygon i seedery paczek).
- Zestaw testów `Packages` w `phpunit.xml`: testy integracyjne lokalnych paczek (`../packages/simplysmart/*/tests/Integration`).
- Zasady ochrony sekretów w `CLAUDE.md` (bez wypisywania wartości z `.env.production`, `.env.staging` i konfiguracji wdrożeń).
- Kontrola jakości: `composer lint`, `composer format` (Pint PER, `strict_types`), `composer analyse` (PHPStan/Larastan, poziom `max`).

### Changed

- Język aplikacji polski: `APP_LOCALE=pl`, `APP_FALLBACK_LOCALE=pl`, `APP_FAKER_LOCALE=pl_PL` oraz nowe `APP_LOCALES=pl`, `APP_COUNTRY=PL`, `APP_CURRENCY=PLN` w `.env.example` i plikach środowisk `.env`, `.env.local`, `.env.staging`, `.env.production` (słowniki po polsku, Polska, złoty, polskie stawki VAT).
- Licencja projektu w `composer.json`: `proprietary` zamiast `MIT`.
- Projekt w `composer.json` jako `simplysmart/simplysmart-13` (opis, słowa kluczowe, autor) zamiast stockowego `laravel/laravel`; `APP_NAME="simplysmart-13"` w `.env.example`.
- Kolejka domyślnie synchroniczna w `.env.example` (`QUEUE_CONNECTION=sync` zamiast `database`).
- Wymagana wersja PHP podniesiona do `^8.4`.
- Narzędzia wydań i wdrożeń (wcześniej `scripts/version-release.php`) dostarcza paczka `simplysmart/polygon` (`vendor/bin/version-release`, `vendor/bin/deploy`); w projekcie zostają tylko lokalne konfiguracje w `infrastructure/deploy/vendors/`.
- Migracje, seedery, fabryki i model użytkownika dostarcza `simplysmart/polygon` (projekt nie ma własnych `database/migrations/`, `database/seeders/`, `database/factories/` ani `app/Models/`; `php artisan db:seed` uruchamia seeder paczki, a `config/auth.php` wskazuje model `Simplysmart\Polygon\Models\User`).
