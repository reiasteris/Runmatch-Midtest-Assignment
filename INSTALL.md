# RunMatch - Installation Guide (Windows + XAMPP)

This zip contains only the **RunMatch application files** (models, controllers, views, migrations,
seeders, routes, tests, README). You create a fresh Laravel project first, then copy these files over it.

## 0. Requirements
- XAMPP with **PHP 8.2 or newer** (check: open a terminal and run `C:\xampp\php\php.exe -v`).
  If it is older, install a newer XAMPP.
- **Composer** (https://getcomposer.org). Check: `composer -V`.
- Internet connection (Composer download, and Bootstrap is loaded from a CDN).
- Tip: add `C:\xampp\php` to your Windows PATH so `php` works in any terminal.

## 1. Start MySQL
Open the XAMPP Control Panel and start **Apache** and **MySQL**.
Open http://localhost/phpmyadmin, click **New**, create a database named `runmatch`
with collation `utf8mb4_unicode_ci`.

## 2. Create the Laravel project
Open a terminal (for example in `C:\xampp\htdocs`) and run:

```
composer create-project laravel/laravel:^12.0 runmatch
cd runmatch
```

## 3. Copy the RunMatch files over the project
Unzip `runmatch-source.zip`. Copy **everything inside the `runmatch-source` folder** into the `runmatch`
project folder and choose **Replace the files in the destination** when asked.
Or in a terminal (adjust the path to where you unzipped):

```
xcopy /E /Y C:\path\to\runmatch-source\* C:\xampp\htdocs\runmatch\
```

Files that get replaced: `routes/web.php`, `app/Models/User.php`, `app/Providers/AppServiceProvider.php`,
`database/seeders/DatabaseSeeder.php`, `resources/views/welcome.blade.php`, `README.md`.
The zip also contains a `public/` folder (`public/css/runmatch.css`). It must be copied too, or the pages will have no styling.

## 4. Configure the database
Open the `.env` file in the project and set (Laravel 12 defaults to SQLite, so this step is required):

```
APP_NAME=RunMatch
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=runmatch
DB_USERNAME=root
DB_PASSWORD=
```

(XAMPP's default MySQL user is `root` with an empty password.)

## 5. Generate the key, create tables, import data
```
php artisan key:generate
php artisan migrate:fresh --seed
```
You should see `Imported 49 shoes.`

> Already have a database from the earlier version? You do not need `migrate:fresh`. Run `php artisan migrate`:
> the new migration only adds four empty columns to `shoes` (image link, store link, official link, description)
> and keeps all existing data. To undo it: `php artisan migrate:rollback --step=1`.

## 6. Run the app
```
php artisan serve
```
Open http://127.0.0.1:8000

| Role  | Email                | Password |
|-------|----------------------|----------|
| Admin | admin@runmatch.test  | password |
| User  | user@runmatch.test   | password |

## 7. Run the automated tests (optional but recommended)
```
php artisan test
```
Tests use an in-memory SQLite database, so the `pdo_sqlite` extension must be enabled in
`C:\xampp\php\php.ini` (`extension=pdo_sqlite` and `extension=sqlite3`, no leading `;`).

## 8. Manual test checklist
1. Open `/dashboard` while logged out: you are sent to the login page.
2. Register a new account: you land on the user dashboard.
3. As a user, open `/admin`: you get 403 Forbidden.
4. Create a profile with **Save & see matches**, then open **See how it matched** on a result card.
5. Create two preferences, then check that editing a preference by changing the ID in the URL to
   someone else's returns 403.
6. Log in as admin: add, edit, search, filter and delete a shoe; add and delete a brand.
7. A profile with Stability + budget Rp2.000.000 shows the "No shoes matched this time" message.
8. Admin: edit a shoe, paste a real product image link and check the preview; save, then open the shoe
   page and see the photo and the link buttons. A shoe with no links must show no link buttons.
9. Open `/shoes` while logged out: the catalog works. Try search, brand/category filters and sorting.
10. Narrow the browser window (or use the phone view) and check the menu, the cards and the preference form.

## 9. Push to GitHub
```
git init
git add .
git commit -m "Initial RunMatch commit"
git branch -M main
git remote add origin https://github.com/<your-account>/<repo>.git
git push -u origin main
```
`.env` is already listed in Laravel's `.gitignore`. Do not remove it. Both group members should
commit from their own accounts so the history reflects real contributions.

## Troubleshooting
- `could not find driver` -> enable `extension=pdo_mysql` in `C:\xampp\php\php.ini`.
- `SQLSTATE[HY000] [1049] Unknown database` -> create the `runmatch` database (step 1).
- `Access denied for user 'root'` -> check `DB_USERNAME` / `DB_PASSWORD` in `.env`.
- `No application encryption key` -> run `php artisan key:generate`.
- Styles missing -> Bootstrap loads from a CDN, so you need internet access.
- Changed `.env` but nothing happens -> run `php artisan config:clear`.
