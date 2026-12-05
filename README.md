# RunMatch

**Web-based running shoe recommendation system** built with Laravel, MySQL and Bootstrap 5.
Course project: *Tugas Pengganti UTS - Pembuatan Aplikasi Web Menggunakan Laravel*.

## Description
RunMatch helps runners choose a shoe without comparing specification tables by hand.
A user saves one or more preference profiles (purpose, budget, weight, heel drop, cushioning,
carbon plate, brand) and receives a ranked list of shoes with a matching score from 0 to 100
and a breakdown that explains the score. Administrators manage the shoe database
(49 shoes imported from `database/data/RunningShoesDataset.csv`).

## Main features
- Registration, login and logout (Laravel session authentication, hashed passwords, CSRF protection)
- Two roles: **user** and **admin** (role middleware + policies)
- User: CRUD of preference profiles, generate recommendations, ranked results with score explanation,
  shoe detail page, recommendation history (view and delete)
- Admin: dashboard, CRUD of shoes and brands, search / filter / pagination
- Redesigned interface ("RunMatch Performance"): landing page, dashboard, step-by-step preference form in plain language,
  shoe cards with match percentage and a plain-language explanation of every result, sorting and filtering of results,
  public shoe catalog with search, shoe detail page that explains each spec, and a restyled admin area
- All 49 seeded shoes include product images, store/official links, and descriptions out of the box (admins can also add or edit them with live image preview; shoes without an image display a clean placeholder)
- Form validation on every create/update form
- Recommendation history keeps a snapshot, so later edits to shoes or preferences do not change old results

## Technologies
PHP 8.2+, Laravel 12, MySQL / MariaDB (XAMPP), Eloquent ORM, Blade (with reusable components), Bootstrap 5.3 (CDN) plus `public/css/runmatch.css`, Inter font (Google Fonts), PHPUnit.

## How to run
See [INSTALL.md](INSTALL.md) for the full step-by-step guide. In short:

```bash
composer create-project laravel/laravel:^12.0 runmatch
# copy the files of this repository over the new project, then:
cp .env.example .env          # edit the DB_* values for XAMPP MySQL
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Demo accounts (created by the seeder, local use only):

| Role  | Email                | Password |
|-------|----------------------|----------|
| Admin | admin@runmatch.test  | password |
| User  | user@runmatch.test   | password |

## Database
`users` 1-N `preferences`; `users` 1-N `recommendations`; `preferences` 1-N `recommendations`;
`recommendations` 1-N `recommendation_items`; `shoes` 1-N `recommendation_items`; `brands` 1-N `shoes`.
Shoes also have optional `image_url`, `product_url`, `official_url` and `description` columns.

## Recommendation algorithm
1. **Hard filters** remove shoes completely: maximum budget (shoes without a price are excluded) and preferred brand.
2. Each remaining shoe is scored 0-1 on every criterion the user chose. "Any" criteria are skipped.
3. Base weights: purpose 35, cushioning 20, weight 15, heel drop 15, carbon plate 10, overall score 5.
   The weights of the active criteria are rescaled to total 100, so the final score is always 0-100.
4. Bands: cushioning by stack height (low < 38 mm, medium 38-41.9, high >= 42); weight (light < 230 g,
   medium 230-279.9, heavy >= 280); heel drop (low <= 6 mm, medium <= 8, high > 8).
   An exact band earns full credit, a neighbouring band half credit.
5. Purpose: exact category = full credit, related category = half credit. Cushioning combines 60% stack band
   and 40% category profile (Max Cushion = high, Daily/Stability = medium, Speed/Racing = low).
6. A missing spec never counts as a match. Results are sorted by score (ties: dataset score, then model name).

## Group members
| Name | NIM | Class | Contribution |
|------|-----|-------|--------------|
| (fill in) | (fill in) | (fill in) | (describe the work you actually did) |
| (fill in) | (fill in) | (fill in) | (describe the work you actually did) |

> Never commit `.env` or any credentials. `.env.example` is safe to commit.
