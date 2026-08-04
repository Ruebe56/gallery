# Gallery

A small photo gallery with an admin area, built for Iqbal Media. PHP and MySQLi
on the back, Tailwind on the front, no framework in between.

## What it does

A public gallery page with photos grouped into categories, and a password-
protected admin area to manage them.

**Public** — `index.php` and `gallery.php`.

**Admin** — login, dashboard, photo management, category management, and site
settings (titles and display options live in the database rather than in code,
so the client can change them without a deploy).

## Schema

Four tables: `admin`, `categories`, `photos`, `site_settings`.

Full schema in [`database/init.sql`](database/init.sql).

## Running it

```bash
mysql -u root gallery < database/init.sql

npm install
npm run watch    # tailwind css/input.css -> css/app.css, during development
npm run build    # minified, for deploy
```

Serve the directory with PHP 8.x. Tailwind is the only build step and it only
produces a stylesheet — there is no bundler and no JavaScript framework, so
what you deploy is what you wrote.

## Notes

Auth is a session guard in `admin/incl/auth.php`, included at the top of every
admin page. Layout partials (`head.php`, `sidebar.php`) are shared the same way.
Small, but the pattern scales further than people expect for content-managed
sites of this size.
