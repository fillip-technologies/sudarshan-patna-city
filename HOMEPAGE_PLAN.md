# Homepage Plan: Sudarshan Central School, Patna City

Status: **In progress** (UI & Patna City content updates underway).
Date: 2026-12-14

---

## Updated Sections (Done)
- [x] **Logo & master colour:** New logo `public/sudharsan-logo-city.png` used in header, footer, enquiry popup and layout schema (`layouts/app.blade.php`); old `public/sudharsan-logo.png` deleted; master brand blue `#00327b` (`bg-brand` / `text-brand` / `--brand`) configured in `layouts/app.blade.php`.
- [x] **School details & photo library (`SCHOOL_DETAILS.md`):** Received Patna City details (Guzri Bazar, Patna City, `+91 9204759418`, `principalscsp.city@gmail.com`, established `1st January 2001`, motto `"Learn Today, Lead Tomorrow!"`) and renamed 33 photos in `public/sudharsan-city-image/`.
- [x] **Section 0 — Top bar + header (`components/layout/header.blade.php`):** Updated top bar with Patna City phone (`+91 9204759418`), email (`principalscsp.city@gmail.com`), moving alerts (`Guzri Bazar, Patna City`, `Admissions Open for Session 2027–28`), and sticky header behaviour.
- [x] **Section 1 — Slider + news ticker (`components/home/slider.blade.php` & Admin > Slider):** Video-only homepage hero (`video/hero-video.mp4` or uploaded Admin > Slider video) with no initial image flash or text overlay; upgraded Admin > Manage Slider (`SliderController.php` & `admin/slider/*`) to support uploading/editing/previewing hero videos (MP4/WebM/OGG) and images.
- [x] **Section 3 — About + facts strip + Notice Board (`components/home/notice-board.blade.php`):** Redesigned into 3 parts:
  1. **About:** Left side content (`Sudarshan Central School, Patna City` inline heading, motto `"Learn Today, Lead Tomorrow!"`, school text, `About More` & `Admission Enquiry` buttons) and right side single image (`school-assembly-group.jpg`), cleanly aligned without rotating logo badge.
  2. **Facts strip:** 3-item blue gradient bar overlapping the notice band.
  3. **Notice Board:** Horizontal scrollable notice cards (`$vnews`) with date badge, `New` pill, and `View All` link.
- [x] **Section 4 — Mission & Vision (`components/home/mission-vision.blade.php` & `pages/home.blade.php`):** Moved directly after the Notice Board section and redesigned into 4 soft-pastel rounded cards (`Vision`, `Mission`, `Core Values`, `Governing Body`) using Patna City school details and `View >` links.
- [x] **Section 5 — Founder's Message (`components/home/founder-message.blade.php`):** Redesigned into a clean left-image (`home/founder-image.jpg`) / right-content layout on `#F5F8FD` matching the About section alignment, with quote callout, `1st January 2001` / Patna City message, and `Read Full Message` link.
- [x] **Section 7 — Facilities (`components/home/facilities.blade.php` & `resources/data/facilities.php`):** Redesigned into portrait cards (2 rows × 4 columns = 8 visible facilities); swapped Safety & Security / Skills Development / Laboratory / Classroom Activity photos to `public/sudharsan-city-image/*` and hid `Transportation`, `Smart Classes`, `Needle Work & Embroidery`, `Computer Lab`, and `Karate`.
- [x] **Section 9b — Recent Activities (`components/home/recent-activities.blade.php`):** Asymmetric Editorial Bento showcase directly before Gallery Highlights (1 large featured activity left + 2 horizontal split cards right, interactive detail viewer modal) featuring 3 Patna City activities (`science-exhibition.jpg`, `dandiya-celebration-group.jpg`, `sports-badminton.jpg`) or Admin > Events (`take(3)`).
- [x] **Section 10 — Gallery Highlights (`components/home/news-event.blade.php`):** 2-row × 4-column clean rectangular image cards (photo-only cards with no text/badges on the cards, 2-set switcher for 16 curated Patna City photos, and lightbox viewer).

---

## Pending Sections & Tasks
- [ ] **Section 2 — Founders (`components/home/founders.blade.php`):** Confirm with the school whether Maa Ji & Acharyashri Sudarshan photos/layout stay identical for Patna City.
- [x] **Section 3 — Facts strip founding date (`components/home/notice-board.blade.php`):** Updated to `2001` / `Since 1 January` and dynamic `Years of Service` (`25+`) via `config/school.php`.
- [ ] **Section 6 — Trustees (`components/home/trustees.blade.php`):** Currently hidden in `pages/home.blade.php`; confirm whether the same 4 trustees and `truste-3.jpg` apply to Patna City before re-enabling.
- [ ] **Section 7 — Facilities photos (`resources/data/facilities.php`):** Replace temporary `facilities/*` photos on `Library`, `Computer Lab`, and `Karate` once Patna City photos arrive, and confirm whether `Transportation` / `Smart Classes` / `Needle Work` exist.
- [ ] **Section 8 — Insights (`components/home/insights.blade.php`):** Review wording (`Sanskar`, `Sanskriti`, `Virasat`, `Samridhi`) for Patna City.
- [ ] **Section 9 — Authority / leader messages (`components/home/authority.blade.php` & `resources/data/leaders.php`):** `founder` intro/date updated to `1st January 2001` / `Patna City`; replace Kankarbagh Manager/Principal (`Mr. Uday Shankar`, `Ms. Divya Sharma`) once Patna City leadership names, photos, and messages arrive.
- [x] **Section 11 — Get in Touch: enquiry form + map (`components/shared/enquiry-map.blade.php` & `/contact`):** Updated to `Guzri Bazar, Near Sri Guru Govind Singh Hospital, Patna City`, `+91 9204759418`, `principalscsp.city@gmail.com`, Patna City Google Maps embed, and v3 Contact Us cards (`components/contact/contact-us.blade.php`).
- [x] **Section 12 — Footer (`partials/footer.blade.php`):** Redesigned v3 footer UI with Admissions Open CTA banner, icon-badged Facilities column, glass Contact card, and updated to Patna City details (`Guzri Bazar, Near Sri Guru Govind Singh Hospital, Patna City`, `+91 9204759418`, `principalscsp.city@gmail.com`, `Est. 2001`).
- [ ] **Section 13 — Admission popup (`layouts/app.blade.php`):** Replace `public/home/pop-upphoto.jpg` with the Patna City admission poster.
- [x] **Section 14 — SEO / Schema (`pages/home.blade.php` & `layouts/app.blade.php`):** Updated `$schoolSchema` in `layouts/app.blade.php`, homepage OG/Twitter meta descriptions and images (`sudharsan-city-image/school-assembly-group.jpg`, `campus-playground.jpg`), and remaining Kankarbagh page titles/emails/phones across `pages/*`, `partials/enquiry.blade.php`, `shared/menu.blade.php`, `careers.blade.php`, and `mandatory-disclosure.blade.php`.
- [x] **Centralise contact config (`config/school.php`):** Created `config/school.php` reading from `.env` with Patna City defaults, and wired header, footer, contact, enquiry/map, enquiry modal, drawer menu, careers, mandatory disclosure, notice-board facts, layouts, and page titles to `config('school.*')`.
- [ ] **Database & Admin content:** Verify separate `sudarshan_patnacity` DB setup, run migrations/seeders, and populate sliders, ticker news, notices, and gallery items in Admin (note: public `/admin/store` is already removed).

---

## Homepage Sections (current page order in `pages/home.blade.php`)

| # | Section (file) | Source | Status | Notes |
|---|---|---|---|---|
| 0 | Top bar + header (`components/layout/header.blade.php`) | code | ✅ Updated | Patna City phone, email, alerts, sticky header (`config/school.php`) |
| 1 | Slider + news ticker (`home/slider.blade.php`) | **DB** + code | ✅ Updated | Patna City fallback slides + `hero-video.mp4` |
| 2 | Founders (`home/founders.blade.php`) | code | ⏳ Pending | Confirm if same founders/photos apply |
| 3 | About + Facts + Notice Board (`home/notice-board.blade.php`) | **DB** + code | ✅ Updated | Layout, About text, `2001` / `Since 1 January` / `25+` facts strip |
| 4 | Mission & Vision (`home/mission-vision.blade.php`) | code | ✅ Updated | Moved after Notice Board; 4-card pastel UI |
| 5 | Founder's Message (`home/founder-message.blade.php`) | code | ✅ Updated | Left portrait image + right content (`1st January 2001`, Patna City) |
| 6 | Trustees (`home/trustees.blade.php`) | code | ⏳ Pending | Hidden in `pages/home.blade.php`; confirm trust members & `truste-3.jpg` |
| 7 | Facilities (`home/facilities.blade.php`) | `resources/data/facilities.php` | ✅ Updated | 8 visible facilities (4×2 portrait grid); `Computer Lab` & `Karate` hidden |
| 8 | Insights (`home/insights.blade.php`) | code | ⏳ Pending | Review copy if needed |
| 9 | Authority / leader messages (`home/authority.blade.php`) | `resources/data/leaders.php` | ⏳ Pending | Needs Patna City Manager & Principal details |
| 9b | Recent Activities (`home/recent-activities.blade.php`) | **DB** + code | ✅ Added | Asymmetric Bento (1 featured + 2 horizontal cards) before Gallery Highlights |
| 10 | Gallery highlights (`home/news-event.blade.php`) | **DB** + code | ✅ Updated | 2-row × 4-column image-only rectangular cards (`sudharsan-city-image/*`) |
| 11 | Get in touch: enquiry + map (`shared/enquiry-map.blade.php`) | code | ✅ Updated | Patna City address, phone, email & map embed (`config/school.php`) |
| 12 | Footer (`partials/footer.blade.php`) | code | ✅ Updated | v3 UI + Patna City phone, email, address, Est. 2001 (`config/school.php`) |
| 13 | Admission popup (`layouts/app.blade.php`) | code | ⏳ Pending | Needs Patna City poster (`home/pop-upphoto.jpg`) |
| 14 | SEO / schema (`pages/home.blade.php`, `layouts/app.blade.php`) | code | ✅ Updated | Schema, OG/Twitter tags & page titles updated to Patna City |

Already hidden (keep hidden): stats strip, campus information, quotes, highlights, alumni testimonials, Germany, partners.

---

## Needed from the school for pending items
1. Confirm founding date display (`1st January 2001`) on Notice Board facts strip & whether Founders/Trustees match Kankarbagh
2. Manager and Principal: names, photos, and messages (also needed for `truste-3.jpg` if applicable)
3. Confirmation on which facilities exist at Patna City + missing photos (library, computer lab, karate, safety/CCTV)
4. Exact Google Maps location pin & social media links
5. Patna City admission popup poster (`home/pop-upphoto.jpg`)
6. Admin DB content: slider images, news ticker items, notices, gallery photos
