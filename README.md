# ENLOOKUP

The public Examinee Number Lookup of the Civil Service Commission Regional
Office VIII: examinees pick their examination, give their name and date of
birth, and get the examinee number they need to check their rating on OCSERGS.

It is a separate site, as the legacy `enlookup.cscro8.com` was (`../enlookup`,
reference only). It has no sign-in and no staff screens. Schedules and
examinees are managed in ERIS (`../new-eris`, ENLOOKUP Management); this app
only reads them.

## Stack

Laravel 13, PHP 8.3+, Inertia 3 + Vue 3 (JavaScript, no TypeScript),
Tailwind v4, MySQL, PHPUnit.

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate        # the visitor counter, in this app's own database
npm run build
php artisan serve --port=8050
```

| Variable | What it is |
| --- | --- |
| `DB_*` | This app's own database (`enlookup`): only the visitor total. |
| `ENLOOKUP_DB_CONNECTION` | `eris`: the connection to ERIS's database. |
| `ERIS_DB_*` | ERIS's database. In production use a MySQL user that can only `SELECT` on `enlookup_schedules` and `enlookup_examinees`. |
| `ENLOOKUP_OCSERGS_URL`, `ENLOOKUP_CONTACT_EMAIL`, `ENLOOKUP_CONTACT_PHONE` | Links and contacts on the page; blank uses the legacy values. |

## How it behaves

- Only `active` and `completed` schedules are offered or searchable.
- A match needs the schedule, last name, first name and birth date, plus the
  middle name when given. Case and accents are ignored (MySQL
  `utf8mb4_unicode_ci`). Only the examinee number and name come back.
- 10 lookups a minute per address (`throttle:lookup`).
- The visitor counter counts an address once per 30 minutes; only a hash of the
  address is kept, in the cache, for that long.
- The Data Privacy Act notice (RA 10173) must be accepted before the page can
  be used.

## Tests

`php artisan test --compact`. The tests create their own copies of the two ERIS
tables in the in-memory database (`ENLOOKUP_DB_CONNECTION=sqlite` in
`phpunit.xml`) and never touch the ERIS database.