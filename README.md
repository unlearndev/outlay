# Outlay

Outlay is a small expense claims app for teams. Members submit their expenses, admins approve them, and owners export them for the accountant.

It's also the demo app for the Unlearn workshop, **Harness Engineering**. An agent wrote most of it. It looks finished, the tests pass and CI is green, but there's almost nothing around it to catch an agent's mistakes.

## Running it

You'll need PHP 8.3 or newer, Composer and Node 22.18 or newer. Then clone the repo and run `composer setup`, which installs everything and creates a SQLite database with some example data in it.

```bash
git clone https://github.com/unlearndev/outlay
cd outlay
composer setup
composer dev
```

Once `composer dev` is running, open http://localhost:8000.

If you ever want to start over, run `composer setup` again. It wipes the database and fills it back up with the example data.

## Signing in

Every account's password is `password`.

| Email                  | Role                     |
| ---------------------- | ------------------------ |
| `priya@northwind.test` | Owner, Northwind Studio  |
| `tom@northwind.test`   | Admin, Northwind Studio  |
| `sam@northwind.test`   | Member, Northwind Studio |
| `jordan@acme.test`     | Owner, Acme Analytics    |
| `lee@acme.test`        | Member, Acme Analytics   |

Northwind and Acme are two separate companies sharing one database, so nothing from one should ever show up for the other.

## The branches

Each branch is a point in the workshop.

| Branch              | What's on it                                                                                                  |
| ------------------- | ------------------------------------------------------------------------------------------------------------- |
| `main`              | The app as it is at the start of the workshop                                                                 |
| `export-date-range` | The agent's pull request, which lets owners export a date range. CI is green, and that's all we know about it |
| `harness`           | The same pull request with the harness added one step at a time, plus every fix it found                      |

## Following along

Every step on the `harness` branch is tagged, from `step-01` to `step-17`. To follow along, start from the agent's pull request and cherry-pick each step in order:

```bash
git switch export-date-range
git cherry-pick step-01
```

Most steps find something in the pull request, and fixing it is up to you (or your agent).

Two steps need one more command afterwards. Run `composer dump-autoload` after `step-06`, and `npm install` after `step-07`.

If you'd rather skip ahead and see where it all ends up, run `git switch harness`.

## Tests

```bash
php artisan test
```
