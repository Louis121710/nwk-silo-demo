# Silo Tracker

A small Laravel demo for tracking grain silos and the deliveries made into them.
I built it as a learning project to get hands-on with Laravel.

## What it does

- Create and delete silos (name must be unique, capacity in tonnes)
- See every silo with its current stock on one page
- Open a silo to see its deliveries and record a new one
- Refuses a delivery if the tonnes are more than the silo's free space
  (capacity minus current stock)

## What it demonstrates

- Migrations, with a foreign key and cascade delete
- Eloquent models with `$fillable` and `hasMany` / `belongsTo` relationships
- `withSum` to show stock for every silo without an N+1 query problem
- Request validation, including `unique` and `before_or_equal:today`
- A business rule enforced in the controller with a clear error message
- Blade views with a shared layout, `@csrf`, `@method('DELETE')` and `old()`
- Feature tests with PHPUnit and `RefreshDatabase`

## Tech

Laravel, PHP, Blade, PHPUnit, SQLite or MySQL

## Running it locally

```bash
git clone https://github.com/Louis121710/nwk-silo-demo.git
cd nwk-silo-demo
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Then open http://127.0.0.1:8000. If asked whether to create the SQLite
database file during `migrate`, answer yes.

## Using MySQL instead of SQLite

Create an empty database called `nwk_silo_demo`, then change the database
section of `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nwk_silo_demo
DB_USERNAME=root
DB_PASSWORD=your_password
```

Run `php artisan migrate` again. No code changes are needed.

## Running the tests

```bash
php artisan test
```

The tests use an in-memory SQLite database. They cover: a silo needs a
name, a silo can be created, a delivery is recorded when it fits, and a
delivery is refused when the silo is too full.

## Notes

This is a learning demo, so there is no login and no edit screens.
