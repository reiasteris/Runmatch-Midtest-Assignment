# RunMatch - Installation Guide (Windows + XAMPP)


## 0. Requirements
- XAMPP with **PHP 8.2 or newer** (check: open a terminal and run `C:\xampp\php\php.exe -v`).
- **Composer** (https://getcomposer.org). Check: `composer -V`.
- Internet connection (Composer download, and Bootstrap is loaded from a CDN).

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

## Troubleshooting
- `could not find driver` -> enable `extension=pdo_mysql` in `C:\xampp\php\php.ini`.
- `SQLSTATE[HY000] [1049] Unknown database` -> create the `runmatch` database (step 1).
- `Access denied for user 'root'` -> check `DB_USERNAME` / `DB_PASSWORD` in `.env`.
- `No application encryption key` -> run `php artisan key:generate`.
- Styles missing -> Bootstrap loads from a CDN, so you need internet access.
- Changed `.env` but nothing happens -> run `php artisan config:clear`.
