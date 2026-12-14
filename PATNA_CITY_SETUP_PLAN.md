# Plan: Sudarshan Central School, Patna City (reused from the Kankarbagh site)

Status: **PLANNING ONLY. Nothing has been changed yet.**
Date: 2026-12-12

---

## 1. What we have today (findings)

| Item | Current state | Problem for Patna City |
|---|---|---|
| Code | Laravel 11 app: public site + `/admin` panel (sliders, notices, events, gallery, results, TC, achievers, alumni, educators, publications, careers, feedback, enquiries) | Reusable as is ✅ |
| Folder | `htdocs/sudharsan-school-patnacity/sudharsan-school-city` is a **copy** of `htdocs/sudharsan-school` (Kankarbagh) | — |
| Git remote | `origin = fillip-technologies/Sudarshan_kankarbagh.git` | ⚠️ A `git push` from here would push Patna City changes **into the Kankarbagh repo** |
| Database | `.env` → `DB_DATABASE=u780310634_litera` (same as Kankarbagh, and the old Litera Valley name) | ⚠️ Both schools would share the same notices, results, admin users and enquiries |
| `APP_NAME` | `Laravel` in both projects | Both sites use the same session cookie `laravel_session` on localhost, so logging into one admin logs you out of the other |
| Hardcoded school content | ~120 "Sudarshan Central School" mentions, **~40 "Kankarbagh, Patna"**, phones `+91 9204759402 / 9204759408`, email `principalscskankarbagh@gmail.com`, leader/trustee photos and names (`resources/data/leaders.php`, `public/home/*`), Google Map embed, mandatory disclosure, meta titles | All of these must change for Patna City |
| Uploaded files in `public/` | `results/`, `resumes/`, `tc_files/`, `teacher_photos/`, `uploads/`, `gallery/`, `image/Home Page/` hold **Kankarbagh's uploaded data** | Must be cleared (student results and TCs must not leak across schools) |
| Admin creation | `GET /admin/store` creates `admin@gmail.com` with a hardcoded password, and it is **publicly reachable** | Security hole: replace it with a seeder |
| Junk | `literavalley.zip` (271 MB), folder `11/literavalley`, `database/database.sqlite` | Not needed |
| Migrations | 19 migrations. Two create `teachers`; the second drops and recreates the table, so it still works on a fresh DB | OK, but worth tidying |

---

## 2. Recommended approach

**A separate copy of the code with its own database and its own git repo**, plus one improvement: move all school-specific text into **one config file** (`config/school.php`, read from `.env`).

Why not one shared multi-school app (multi-tenant)? It would mean adding `school_id` to every table, controller and admin screen. That is a lot of work and risk for 2 to 3 schools. A separate copy is simpler, keeps each school isolated, and each site can be deployed on its own.

Why add `config/school.php`? Today the school name, address and phone are typed into ~60 Blade files. If we centralise them once, the **next** branch is set up in minutes (edit `.env` and swap images) instead of a find-and-replace across the codebase. We can port the same change back to Kankarbagh later.

```
                ┌──────────────────────────┐
                │ Same Laravel code (copy) │
                └────────────┬─────────────┘
          ┌──────────────────┴──────────────────┐
   Kankarbagh site                         Patna City site
   repo: Sudarshan_kankarbagh              repo: Sudarshan_patnacity (new)
   DB:   u780310634_litera                 DB:   sudarshan_patnacity (new)
   .env: SCHOOL_BRANCH=Kankarbagh          .env: SCHOOL_BRANCH=Patna City
   public/ uploads: Kankarbagh             public/ uploads: empty, fresh
```

---

## 3. Phases

### Phase 0: Safety first (5 min)
- [ ] Back up the current DB: `mysqldump u780310634_litera > backup_litera_2026-12-12.sql`
- [ ] Point git at a **new** repo (e.g. `fillip-technologies/Sudarshan_patnacity`) so nothing reaches the Kankarbagh repo:
      `git remote set-url origin https://github.com/fillip-technologies/<new-repo>.git`
- [ ] Work on a branch: `git checkout -b patna-city-setup`

### Phase 1: Separate database (local XAMPP)
- [ ] Create the DB:
      `CREATE DATABASE sudarshan_patnacity CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
- [ ] (Optional) A dedicated MySQL user just for this DB instead of `root`
- [ ] Update `.env`:
      ```
      APP_NAME="Sudarshan Central School Patna City"
      APP_URL=http://localhost/sudharsan-school-patnacity/sudharsan-school-city/public
      DB_DATABASE=sudarshan_patnacity
      DB_USERNAME=<user>
      DB_PASSWORD=<password>
      SESSION_COOKIE=scs_patnacity_session
      ```
- [ ] `php artisan key:generate` (new APP_KEY, not shared with Kankarbagh)
- [ ] `php artisan migrate` (creates all 19 tables empty)
- [ ] Fix the typo `DB_COLLECTION` → `DB_COLLATION` in `.env`

### Phase 2: Admin account and security
- [ ] Remove the public `GET /admin/store` route and the `store()` method
- [ ] Add `AdminSeeder` that creates the admin from `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`), run with `php artisan db:seed`
- [ ] Check that the admin-only routes in `routes/web.php` (`result/add`, `teachers/store`, ...) sit behind the `admin` middleware
- [ ] Fix `change-password` (the controller uses `Password` / `Redirect` without importing them)

### Phase 3: Centralise school identity (the reusable part)
- [ ] Create `config/school.php`:
      ```php
      return [
        'name'      => env('SCHOOL_NAME', 'Sudarshan Central School'),
        'branch'    => env('SCHOOL_BRANCH', 'Patna City'),
        'address'   => env('SCHOOL_ADDRESS'),
        'phones'    => array_filter(explode(',', env('SCHOOL_PHONES', ''))),
        'email'     => env('SCHOOL_EMAIL'),
        'map_embed' => env('SCHOOL_MAP_EMBED'),
        'logo'      => env('SCHOOL_LOGO', 'sudharsan-logo.png'),
        'social'    => [ 'facebook' => env('SCHOOL_FACEBOOK'), 'instagram' => env('SCHOOL_INSTAGRAM'), 'youtube' => env('SCHOOL_YOUTUBE') ],
        'enquiry_mail_to' => env('SCHOOL_ENQUIRY_EMAIL'),
      ];
      ```
- [ ] Replace hardcoded values in the header, nav, footer, contact, enquiry/map partial, layouts (`<title>`, meta), admin layout and sign-in with `config('school.*')`
- [ ] Move the per-school files `resources/data/leaders.php`, `mission-vision.php` (and the facilities/gallery data if they differ) so the branch content lives in one place

### Phase 4: Patna City content
- [ ] Replace every "Kankarbagh" text (~40 places: about, history, founding date, director/principal messages, academics pages)
- [ ] New phone numbers, email, address, Google Map
- [ ] Leaders and staff: principal, headmistress, manager, trustees (names, photos, messages)
- [ ] Home page: hero/slider images, stats (students, teachers, years), founding year, campus photos
- [ ] Facilities: keep only the facilities Patna City actually has (swimming pool, auditorium, transport, ...), with its own photos
- [ ] Mandatory disclosure page (CBSE affiliation no., school code, documents): **this is legally different per branch**
- [ ] Calendar / holidays image, downloads, magazines (Campus Chronicles, Litera Times...): keep, replace or hide
- [ ] Remove leftover Litera Valley pages (`litera-times`, `literati`, `bliss`, `pasch`, `iayp`, `*.blade1.php` backups) if not used
- [ ] Favicon and logo (same logo, or a branch variant?)

### Phase 5: Clean the copied data
- [ ] Empty Kankarbagh uploads: `public/results/`, `resumes/`, `tc_files/`, `teacher_photos/`, `uploads/*`, uploaded files in `gallery/` and `image/Home Page/` (keep folders with a `.gitkeep`)
- [ ] Add those upload folders to `.gitignore` so user uploads are never committed
- [ ] Delete `literavalley.zip` (271 MB), folder `11/`, `database/database.sqlite`
- [ ] Replace the default Laravel `README.md` with setup notes for this school

### Phase 6: Test locally
- [ ] Open every public page: no "Kankarbagh", no Kankarbagh phone or email (`grep -ri kankarbagh resources` returns nothing)
- [ ] Admin: log in, then add/edit/delete one of each (slider, notice, event, gallery, result PDF, TC, achiever, alumni, educator, publication, career opening)
- [ ] Forms: enquiry, feedback, career apply, alumni registration all save into the **new** DB
- [ ] Open the Kankarbagh site alongside it: its data is unchanged and its admin session is unaffected
- [ ] `npm run build` for production CSS/JS

### Phase 7: Deploy (hosting, likely Hostinger given the `u780310634_` prefix)
- [ ] Create a new DB and user in hPanel, e.g. `u780310634_patnacity`
- [ ] Upload the code (or `git pull` from the new repo), with a production `.env` (`APP_ENV=production`, `APP_DEBUG=false`, real mail SMTP)
- [ ] `php artisan migrate --force && php artisan db:seed --class=AdminSeeder --force`
- [ ] `php artisan config:cache route:cache view:cache`
- [ ] Point the domain or subdomain, enable SSL
- [ ] Final smoke test plus a first DB backup

---

## 4. Information needed from the school (blocks Phase 4)

1. Exact school name as it should appear (e.g. "Sudarshan Central School, Patna City")
2. Full address, Google Maps location link
3. Phone numbers, WhatsApp, email(s), and where enquiry emails should go
4. Principal / headmistress / manager / trustees: names, photos, messages
5. Founding year, CBSE affiliation no., school code, mandatory disclosure documents
6. Logo (same as Kankarbagh?) and campus, event and facility photos
7. Which facilities and pages apply to Patna City (and which to hide)
8. Domain or subdomain, hosting access, new GitHub repo name
9. Social media links

---

## 5. Estimated effort

| Phase | Effort |
|---|---|
| 0 to 2: repo, DB, admin, security | ~1 hour |
| 3: centralise identity into config | ~2 to 3 hours |
| 4: content replacement | 3 to 5 hours (depends on content arriving from the school) |
| 5 to 6: clean-up and testing | ~1 to 2 hours |
| 7: deployment | ~1 hour |

## 6. Decisions to confirm
1. Separate copy + separate DB (recommended) **vs** a single multi-school app
2. New DB name: `sudarshan_patnacity` (local) / `u780310634_patnacity` (hosting)
3. New GitHub repo name for Patna City
4. Start with an **empty** DB (recommended), or copy shared content such as gallery and events from Kankarbagh
