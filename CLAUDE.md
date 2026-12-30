# ENLOOKUP

Laravel 13 + Vue 3 + Inertia 3 + Tailwind v4 + MySQL. See `README.md`.

- JavaScript only, no TypeScript. Business logic in the backend; Vue pages
  render props.
- The public Examinee Number Lookup, a separate site from ERIS
  (`../new-eris`), like the legacy `../enlookup` (reference only, never edit it).
- No sign-in, no staff screens, no writes to ERIS data: `EnlookupSchedule` and
  `EnlookupExaminee` are read-only models on the `eris` connection. Schedules
  and examinees are managed in ERIS.
- The page answers who is who, so keep it narrow: exact match only, only the
  number and name in the response, rate limited, and never list or search
  examinees.
- Tests never touch the ERIS database (`phpunit.xml` forces sqlite).