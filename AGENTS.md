# Outlay

Expense claims for teams. Members submit claims, admins approve them, owners export them.

Laravel 13, Inertia and Vue 3 with TypeScript. SQLite.

## Getting started

- `composer setup` installs everything and seeds the database.
- `composer dev` runs the app at http://localhost:8000.
- `php artisan test` runs the tests.

## Guidelines

- Follow Laravel conventions.
- Write clean, readable code.
- Add tests for new features.

## Checks

- `composer check` runs every check below, then the tests. It changes no files and fails if anything fails.
- `composer check:format` checks PHP formatting with Pint.
- `composer check:static` runs PHPStan (level 7) over `app/`, `bootstrap/app.php`, `config/`, `database/` and `routes/`.
- `composer check:frontend` lints and format-checks TypeScript and Vue with `vp check`, then type-checks with `vue-tsc`.
- `composer check:security` fails on a leaked secret (secretlint) or a dependency with a known vulnerability (`composer audit`, `npm audit`).
- `composer check:refactor` fails if Rector would change anything. `composer refactor` applies its changes.
- `composer check:suppressions` fails on new ways around the checks: `@phpstan-ignore` comments, skipped tests and the like.
- `composer fix` applies the automatic formatting fixes (Pint and `vp check --fix`).

A change isn't done until `composer check` passes.

A failing check means the implementation needs fixing, not the check. Don't loosen, skip or silence a check (config, baselines, `@phpstan-ignore`) to make it pass.

These files do the checking and are protected, so don't edit them: `phpstan.neon`, `phpstan-baseline.neon`, `rector.php`, `phpunit.xml`, `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `.secretlintrc.json`, `.secretlintignore`, `harness/`, `tests/Feature/TenantIsolationTest.php`, `.claude/` and `.github/`. If a check fails, fix the implementation, not the check. That includes dependencies: if a change needs a new package, stop and say which one and why.

## Check it like a user

- `composer dev` runs the app at the `APP_URL` in `.env`.
- `/check <what to check>` hands a change to the `checker` agent: a fresh agent with its own browser that checks the running app the way a user would and reports back. It never changes code.
- Sign in with the seeded accounts, password `password`: `priya@northwind.test` (owner), `tom@northwind.test` (admin) and `sam@northwind.test` (member) at Northwind, and `jordan@acme.test` (owner) at Acme, another company.
- The logs are in `storage/logs/laravel.log`, or run `php artisan pail` while it's running.
- Never use production data or production credentials.

## Tenant data

Every expense belongs to a team. Any model that implements `App\Tenancy\TenantOwned` is tenant data.

- Query tenant data through `App\Tenancy\TenantQuery`: `$tenant->for(Expense::class)->...`. It limits every query to the current team.
- Never query a tenant-owned model directly (`Expense::query()`, `Expense::where()`, `Expense::find()` and so on), and never filter by `team_id` by hand. One missing filter shows a team another team's data.
- Before you finish a change that touches tenant data, run the tests.

## Golden examples

Copy these when you write something new.

- A controller that reads tenant data: `app/Http/Controllers/Expenses/ExpenseController.php`
- A feature test: `tests/Feature/Expenses/ListExpensesTest.php`
