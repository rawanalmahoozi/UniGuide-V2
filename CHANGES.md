# UniGuide — what changed (December 2026)

## Update 2 (12 Dec 2026)

- **Original look is back:** Instrument Sans font, light grey background, white rounded cards, black buttons,
  pill navigation, centered "Welcome to UniGuide" hero, centered section titles, green chatbot,
  black "best match" card and green thank-you card on the results page. The page structure stays.
- **Sign up for universities** (`/register`): staff of a new or already-listed university send a request.
  Nothing is created until an admin approves it in **Requests → Sign-ups**. Approving creates the
  account (and the university, if it is new). Students still don't need accounts.
- **Explanatory videos:** the program form has an upload / replace / remove video field.
  Videos are saved in `public/Videos/uploads/`. A video sent with a rejected request is deleted.
- **Simpler admin area:** a lighter sidebar with Dashboard, Requests, Universities, Scholarships, Users and Reports.
  The dashboard shows only what needs attention plus quick actions; Insights and the change log moved
  to Reports. Arabic fields are folded into an optional "Arabic version" section on every form.
- **Bug fix:** an old migration had made `universities.overview` required on fresh installs; it is nullable again.

### Allow large video uploads (important)
PHP's default upload limit is 2 MB, so bigger videos fail. In `php.ini` (find it with `php --ini`) set:
```
upload_max_filesize = 100M
post_max_size = 110M
```
then restart `php artisan serve`.

---


## How to run it

```bash
composer install            # only if vendor/ is missing
npm install                 # needed only if you edit CSS/JS (public/build is already built)
php artisan migrate         # adds the new tables/columns (your existing data is kept)
php artisan db:seed --class=DemoAccountsSeeder   # demo logins, local use only
php artisan serve
```

Demo logins (local only, password `password`):
- `admin@uniguide.test`: UniGuide reviewer (admin)
- `uob@uniguide.test`: University of Bahrain representative

On a real server, create an admin instead: `php artisan uniguide:make-admin you@example.com`

Run the tests: `php vendor/pestphp/pest/bin/pest` (24 tests).

---

## 1. Bugs fixed

| Problem | Where | Fix |
|---|---|---|
| `.env` had a broken line (`SESSION_D` / `OMAIN=null`), so `php artisan` commands failed | `.env` | Joined back into `SESSION_DOMAIN=null` |
| Homepage universities were **hardcoded** in the controller, so the database was ignored | `UniController@index` | Reads from the database; public/private is now a `type` column |
| Quiz feedback updated `student_responses::latest()`, which could be **another student's row** | `AIController@feedback` | The response id is stored in the visitor's session, and feedback updates that row only |
| If the Python AI service was down, the quiz showed an **error page** | `AIController@predict` | Timeout + friendly message; the answers are kept |
| Chatbot "explain a major" failed when Ollama wasn't running | `ChatBotController` | Falls back to the major's description from the database |
| AI URLs were hardcoded (Railway / localhost) | controllers | Moved to `config/services.php` (`AI_PREDICT_URL`, `AI_CHATBOT_URL` in `.env`) |
| Chatbot inserted replies with `innerHTML` (HTML injection risk) | layout | Uses `textContent` |
| University URLs used the full name (`/university/University of Bahrain`) | routes | Uses slugs (`/university/university-of-bahrain`); old links redirect |
| College with 0 majors returned 404 | `CollegeController` | Shows an empty state |
| "Apply Now" button did nothing | scholarship page | Links to the official page if one is set; otherwise explains how to apply |
| Questionnaire was 626 lines of copy-pasted HTML | `questionnaire.blade.php` | Questions moved to `config/questionnaire.php` (English + Arabic), view loops over them |
| Typos in the UI ("Scholerships", "Acedimic", "intrested"…) | views | Fixed |
| Unused leftovers (`HomeController`, `AcademicController`, `welcome.blade.php`, auth views from laravel/ui with no routes) | | Removed |
| No rate limiting on chatbot/quiz/login | routes | Added `throttle` |

The Python service (`AI-Services/`) was **not changed**.

## 2. Management portal (`/manage`)

There are two kinds of accounts. Students don't need one.

**UniGuide reviewer (admin)**
- Dashboard: pending reviews, recent activity, data completeness per university
- Review queue: current and proposed values side by side → approve (publishes) or reject (a note is required)
- Edit any university, college or program directly (published immediately and logged)
- Scholarships: add/edit/hide/delete
- Accounts: create reviewer and university-representative accounts, deactivate accounts
- Change log: every action, who did it and when
- Insights: quiz totals, % of students who disagreed with their top match, most-recommended majors, chatbot questions the database couldn't answer

**University representative**
- Can edit **only their own university**: profile, colleges, programs (add / edit / request removal)
- Every edit goes to the review queue as *pending* and is **not public until approved**
- Sees the status of their submissions and the reviewer's notes

Approving a change (or an admin edit) sets the university's **"Verified · month year"** stamp on its public page. Universities nobody has checked yet show "Awaiting verification".

Key files:
- `app/Services/ChangeRequestService.php`: the review workflow (submit / approve / reject)
- `app/Http/Controllers/Manage/*`
- `resources/views/manage/*`

## 3. English + Arabic

- Language switch in the top bar (`/language/ar`, `/language/en`); Arabic uses right-to-left layout.
- All interface text is translated in `lang/ar.json`.
- Content (university overview, fees, majors…) has optional Arabic columns (`overview_ar`, `name_ar`…). When empty, the English text is shown. **No Arabic content was invented**: universities fill it in through the portal.

## 4. Database changes (new migrations only; old ones untouched)

- `universities`: `slug`, `type`, `website`, `verified_at`, Arabic columns
- `colleges`, `majors`, `scholarships`: Arabic columns; scholarships also get `provider`, `website`, `is_active`
- `users`: `role`, `university_id`, `is_active`, `last_login_at`
- new tables: `change_requests` (review queue), `activity_logs` (change log), `chatbot_logs` (anonymous questions for Insights)

## 5. Design

- New institutional look: navy + one crimson accent, formal header with utility bar, breadcrumbs, verified stamps, footer disclaimer.
- Its own UniGuide logo (`components/logo.blade.php`). It does **not** use the Kingdom's emblem or any ministry's branding.
- Fonts (IBM Plex Sans + IBM Plex Sans Arabic) are bundled, so the site works offline.
- daisyUI CDN removed; plain Tailwind with a few components in `resources/css/app.css`.

## Known limits

- The chatbot understands English questions only (its matching rules are English keywords).
- Laravel's built-in validation messages are still in English on the Arabic site (add `lang/ar/validation.php` to translate them).
- 104 of 175 majors still have no description. The "Data completeness" table shows exactly which universities need it.
