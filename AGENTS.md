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
- `composer fix` applies the automatic formatting fixes (Pint and `vp check --fix`).

A change isn't done until `composer check` passes.

A failing check means the implementation needs fixing, not the check. Don't loosen, skip or silence a check (config, baselines, `@phpstan-ignore`) to make it pass.

## Tenant data

Every expense belongs to a team. Any model that implements `App\Tenancy\TenantOwned` is tenant data.

- Query tenant data through `App\Tenancy\TenantQuery`: `$tenant->for(Expense::class)->...`. It limits every query to the current team.
- Never query a tenant-owned model directly (`Expense::query()`, `Expense::where()`, `Expense::find()` and so on), and never filter by `team_id` by hand. One missing filter shows a team another team's data.
- Before you finish a change that touches tenant data, run the tests.

## Golden examples

Copy these when you write something new.

- A controller that reads tenant data: `app/Http/Controllers/Expenses/ExpenseController.php`
- A feature test: `tests/Feature/Expenses/ListExpensesTest.php`
