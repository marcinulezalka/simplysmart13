<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

## Rule Precedence
- The hand-written sections below override the Boost block above and Boost-generated skills wherever they differ: texts go through `text_*` / `local_*`, never `__()` (also against `laravel-best-practices`); `make:*` generators only for project tests — package classes are written by hand after sibling files; gates run as „Quality Gates” says (not after every edit); deploy only with `composer deploy` (no Laravel Cloud).

## Development Setup
- Packages live outside the project, in `/var/www/packages/simplysmart/<package-name>` (`../packages/` from the project root), installed through the path repository `../packages/*/*` (symlinks); each is a separate Git repository. **Always edit package code there, never inside `vendor/`.** After changing a package's `composer.json`, run `composer update simplysmart/<package-name> --no-scripts` here so `composer.lock` picks it up, then `composer private:install` (a plain update drops the private packages from `vendor/`).
- Coding standards (project and packages): PHP ^8.4 — no 8.5-only syntax (servers run PHP 8.4, the local CLI may be 8.5), `declare(strict_types=1);` in every PHP file, PSR-4 autoloading, PER Coding Style via the Laravel Pint `per` preset. Own PHP files carry the copyright header from `pint.header.json`, applied to `tests/` only, because stock framework files stay untouched.
- Language: commit messages, `CHANGELOG.md`, docs and PHPDoc descriptions in Polish; identifiers, and this file, in English. Project commits that follow a package change cite it as `(polygon <sha>)` — never a private package.
- Local environment, the asset pipeline, the zone mechanism, `simplysmart/polygon`'s schema/roles/organizations and the translations cascade: [ARCHITECTURE.md](ARCHITECTURE.md). Day-to-day commands (database, deploy flags, release): [CONTRIBUTING.md](CONTRIBUTING.md).

## Secrets
- **Never print secret values of `.env.production` or `.env.staging`** — not `APP_KEY`, passwords (`DB_PASSWORD`, `MAIL_PASSWORD`, `REDIS_PASSWORD`), tokens (`GITHUB_TOKEN`, API keys) or any other value — in tool output, replies, logs, commit messages or files. The same applies to `simplysmart/deploy`'s centralized `infrastructure/deploy/vendors/*.env` (`vendor/simplysmart/deploy/infrastructure/deploy/vendors/*.env`, shared by the whole simplysmart environment, not local to this project) and to the local `.env` / `.env.local`.
- Inspect these files only by key names or masked values: `grep -oE '^[A-Z_]+=' .env.production`, `sed -E 's/=(.+)$/=<ustawione>/'`, or compare hashes (`grep '^APP_KEY=' f | sha256sum`). Never `cat`, `head`, `tail`, `less` or an unmasked `grep` on them, and never `config:show` / `tinker` output of secret config keys.
- Generate keys straight into the file (`php artisan key:generate --env=<name> --force`, or a script that writes without echoing); never `key:generate --show` or another command that prints the new key.
- Never read or print a shell's or process's environment (`env`, `printenv`, `/proc/*/environ`) unfiltered — VS Code terminals may carry `.env` values; filter to key names only.
- If a secret value appears in output anyway, say so to the user and recommend rotating it; do not repeat it.

## Packages
- **Private packages**: this repository is public, so nothing about a private package (name, purpose, classes, routes, tables, env variables) may appear in any tracked file — `composer.json`, `composer.lock`, docs, `CHANGELOG.md`, tests or commit messages. List them in the git-ignored `private-packages.json` and install with `composer private:install`; a plain `composer install/update/require/remove` removes them from `vendor/`, so run `composer private:install` again afterwards. **Before committing**, grep the diff and the commit message for the names of the private packages in `../packages/`; the result must be empty.
- **Application packages**: auto-discovered through `extra.laravel.providers`, never registered in `bootstrap/providers.php`; standalone libraries — package code never references `App\...` classes, and the project uses them only through their public API.
- Package layout, the zone mechanism, and `simplysmart/polygon`'s schema/roles/organizations: [ARCHITECTURE.md](ARCHITECTURE.md).

## Framework Footprint
Goal: upgrading Laravel stays a `composer.json` bump plus `composer update`.
- Framework files (`config/*.php`, `bootstrap/`, `routes/`, `app/Providers/`) stay as Laravel ships them; the only allowed changes are `declare(strict_types=1);` (Pint) and the user model import in `config/auth.php` (`Simplysmart\Polygon\Models\User`, because `app/Models/` is gone). Change settings through `.env` variables, not by editing these files.
- Ask the user before adding new files to `app/` or `config/` (there are no models in `app/`); shared or domain code belongs in a package.
- Package config, views, translations, migrations and routes are loaded by the package's own Service Provider; never copy or bulk-publish (`vendor:publish`) them into the project.

## Translations
- UI and application texts go through polygon's helpers `text_*` / `local_*`, never `__()`. Cascade, overrides and details: [ARCHITECTURE.md](ARCHITECTURE.md) and `vendor/simplysmart/polygon/docs/tlumaczenia.md`.

## Release & Deployment
- One release/deploy implementation: `simplysmart/deploy` (`require-dev`, no Laravel or other simplysmart package dependency). Never add a second one to the project.
- **Never push or deploy unless the user asks.**
- Commands, flags, server cron setup and other deploy mechanics: [CONTRIBUTING.md](CONTRIBUTING.md) and `vendor/simplysmart/deploy/docs/deploy.md`.

## Skills Ownership
- `.claude/` (and `.ai/`, if Boost ever creates it) is local and git-ignored (like `infrastructure/`) — never commit it.
- **Project skills** (`changelog-before-commit`, `docs-after-tests`, `solid-dry`) live directly in `.claude/skills/` as plain directories and are not listed in `boost.json`, so `boost:update` neither overwrites nor removes them. Never add them back to `boost.json` without restoring a `.ai/skills/` source — Boost deletes tracked skills it cannot find.
- **Boost skills** (`laravel-best-practices`, `testing-best-practices`, `tailwindcss-development`, `infer-conventions`) in `.claude/skills/` are generated by Laravel Boost (`boost.json`) — do not edit them by hand; refresh with `php artisan boost:update`.
- `AGENTS.md` only points to this file; project rules belong here, outside the `<laravel-boost-guidelines>` block, which Boost regenerates.

## Quality Gates
Run from the root of the repository you changed:
- `composer lint` — PER style plus `declare(strict_types=1);` in every PHP file (`composer format` fixes both).
- `composer analyse` — PHPStan + Larastan at level `max` (`phpstan.neon`). Fix the cause; do not add ignores or a baseline.
- Intelephense — no diagnostics (errors, warnings, hints) in changed PHP files. Fix the cause; never `@intelephense-ignore` or disabled diagnostics. VS Code's Problems panel (`getDiagnostics`) only shows files Intelephense has analyzed, so an empty result for an unopened file is not proof.
- `composer test` — PHPUnit of the project only, the suites in `phpunit.xml`: `Unit` and `Feature` (no `defaultTestSuite`). The project keeps only wiring tests (`tests/Feature`: welcome page, package wiring); every package tests its own logic in its own repository — framework-free unit tests in its `tests/` (`composer test`), Laravel-dependent tests in its `tests/Integration`, run here per package by `check:packages` (polygon's fixtures, including the fixture zones, live in `vendor/simplysmart/polygon/tests/Fixtures`, autoloaded through this project's `autoload-dev`).
- `composer check` — all of the above in one run: `check:project` (`lint`, `analyse`, `test`), then `check:packages` (`simplysmart/deploy`'s `vendor/bin/package-check`: every installed package in `vendor/simplysmart/*` separately, in dependency order — its `composer check` when it defines one, then its `tests/Integration`; `composer check:packages -- <project>` limits it to package `simplysmart/<project>` and the packages it requires).

### When to run them
Each gate runs once per moment below, never after every edit — repeated runs only burn time and context.
- **While working:** no gates. Only the single test file being written may be rerun.
- **Before a commit (once, in one batch):** only what covers the change.
  - `vendor/bin/pint --dirty --format agent` (plus `vendor/bin/pint --config=pint.header.json <changed tests/ files>`), `vendor/bin/phpstan analyse --memory-limit=1G <changed PHP files>`, Intelephense on the changed files, and `php artisan test --compact <selected test files>`.
  - Select tests: the changed test files, plus tests that name a changed class (one `grep -rlE 'ClassA|ClassB' tests/`). For a changed base class, contract or trait, add the classes that use it to the pattern — a test may name only a subclass, an alias or a mock. Add tests in the directory mirroring the changed file's path, and the route or command name when the change touches one.
  - A package change: Pint and PHPStan on the changed files in the package's repository; its own unit tests selected the same way (`composer test -- <files>`, when the package has a `test` script); its integration tests from the project root (`php artisan test --compact vendor/simplysmart/<package>/tests/Integration/<file>`); plus project tests that use the changed classes.
  - Changes without code (CHANGELOG, docs, `.env.example`): no tests. Changed code that no test covers: write the missing test (`testing-best-practices`) instead of running the whole suite.
  - Keep output short: `--compact`, trim long output (`| tail -n 40`); after a failure rerun only the failing tests (`--filter`).
- **Before a deploy:** `composer deploy -- <project>` runs `check:project` and then `package-check --changed <project>` — the gates of package `simplysmart/<project>` (or the packages in the deploy config's `DEPLOY_PACKAGES`) and of the packages it requires, never of packages that only use it (deploying `polygon` does not run another package's tests); a project without its own package and without `DEPLOY_PACKAGES` checks every package. With `--changed` a package whose current commit already passed (this project's own section of `simplysmart/deploy`'s centralized `infrastructure/deploy/package-check.json`, kept separate per project) is skipped unless a package it requires was checked; each package declares its gates in `extra.simplysmart.deploy` (`check`, `tests`) and its server publications in `artisan`. Deploy also sends the env templates `<project>.env.production` (server) and `<project>.env.local` (pre-production) as `.env.production`. It stops on any failure, so never run them by hand before it. `--dry-run` runs them too.
