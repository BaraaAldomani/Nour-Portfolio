# Nour Aldeen Aldomani — Head Chef

A bilingual (Arabic / English) site for a Riyadh-based head chef.
Arabic is the default language and RTL is a first-class layout, not a mirror of
the English one.

- **Stack** — Laravel 13 · PHP 8.3 · Tailwind v4 · vanilla JS · Filament v4 admin at `/admin`
- **Local** — Docker (nginx `8082`, Postgres `5434`, Vite `5175`)
- **Production** — Hostinger + MySQL 8, deployed by GitHub Actions

---

## Running it locally

```bash
cp .env.example .env

docker compose up -d db app nginx
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan app:create-admin

# Front-end: either a one-off build...
docker compose run --rm node sh -c "npm install && npm run build"
# ...or the dev server with hot reload
docker compose up node
```

The site is at <http://localhost:8082> and the dashboard at
<http://localhost:8082/admin>.

### Two things that will bite you otherwise

**`vendor/` and `node_modules/` live in named volumes, not on the bind mount.**
Walking the ~13,000 files in `vendor/` across a Windows bind mount takes about
45 seconds; from the VM's own filesystem it is milliseconds. Since OPcache is
deliberately off in development, every single request would otherwise pay that
cost. The consequence is that the host cannot see `vendor/` — if your editor
needs it for autocomplete, run `composer install` locally as well. Both
directories are gitignored either way.

**OPcache is off in development and on in production.** Windows bind mounts do
not report file modification times reliably, so a cached opcode never
invalidates and your edits appear to do nothing.

---

## How the content works

There are two kinds of content and they are stored differently.

**Structural, repeating content** — dishes, services, experience, education,
skills, metrics, method steps — lives in its own database table, one per type,
with `{field}_ar` / `{field}_en` column pairs and a `sort_order`. These are
managed under **Content** in the dashboard and are reorderable by dragging.

**Singleton copy** — headings, hero text, contact details, SEO defaults — lives
in a `settings` table keyed by `(group, key)`. Every default is defined once in
[`app/Support/SettingsDefaults.php`](app/Support/SettingsDefaults.php), which is
read by *both* the seeder and the dashboard pages. That is the single source of
truth: add a key there and it appears in the dashboard automatically, with no
second copy in a lang file waiting to drift.

Lang files hold chrome only — navigation labels, form labels, aria strings.

### Reading it

[`App\Services\SiteContent`](app/Services/SiteContent.php) is the only read
layer. It is a singleton shared into every view as `$site`, so Blade never
touches Eloquent directly.

Two different caching strategies, on purpose:

- The **settings map** is a plain array, so it is cached persistently.
- **Content collections** are memoised per request only. Eloquent collections do
  not survive a round-trip through the database cache store — they come back as
  `__PHP_Incomplete_Class` and every property access fatals. Re-querying once per
  request is cheap; debugging that is not.

A `ContentObserver` on every content model and on `Setting` flushes the cache on
save and delete, which is why a dashboard edit is live on the very next request.

---

## The page

The public site is one page per language (`resources/views/pages/home.blade.php`):
hero, experience, skills, education, contact. The URLs of the previous site
(`/about`, `/portfolio`, `/experience`, `/services`, `/contact`) redirect to the
section that replaced them. **No dishes are shown anywhere on it**, by request;
dishes, services, metrics, method steps and the colour theme keep their data and
admin screens but are off the dashboard menu.

- **Experience** — each responsibility is typed in the dashboard as
  `Team: leads and trains the kitchen team`. The part before the colon becomes
  the label.
- **Skills** — only skills with a description are published.
- **CVs** — `public/cv/`, listed in `config/site.php`.
- **Styles** — `resources/css/app.css`, plain CSS with logical properties only, so
  the same rules serve both directions.
- **Steam** — `resources/js/app.js`, a small WebGL2 fluid simulation. Everything it
  hides is scoped to `html.fx`; without WebGL2, on slow devices, or with reduced
  motion, the page is still and fully visible.

### Content that ships with a deploy

Deploys never run seeders. When a release has to change live wording it does so in
a migration (see `2026_12_31_000002_publish_single_page_content.php`), which first
writes the old rows to `storage/app/private/content-backups/`.

## Testing

```bash
docker compose exec app php artisan test
docker compose exec app php artisan site:verify-inventory
```

`site:verify-inventory` checks the seeded row counts against the content
inventory this site was specified with. It is the quickest way to catch a seeder
that half-ran.

---

## Deploying

See [DEPLOYMENT.md](DEPLOYMENT.md).
