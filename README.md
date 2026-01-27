# 1. Backend (Laravel / PHP)

Make sure you have PHP 8.3+, Composer, and a database (MySQL or SQLite).

Go to the project folder (where composer.json is):


## cd /path/to/project
## composer install --no-dev


--no-dev skips unnecessary dev packages.

Copy .env and generate the app key:

## cp .env.example .env
## php artisan key:generate




Run migrations (needed to get tables ready):

## php artisan migrate


Start Laravel server:

## php artisan serve

# 2. Frontend (Vue 3 SPA)

Make sure you have Node.js + npm.

Go to the folder with package.json (usually resources/js or frontend):

## npm install --production


--production installs only the packages needed to run the app, skips dev packages.

Compile the assets:

## npm run build


That’s it—now visit Laravel’s local URL (usually http://127.0.0.1:8000) and the SPA should work.

## Minimal Required:

PHP 8.3+

Composer

Node.js + npm

Laravel packages via composer install --no-dev

Vue packages via npm install --production

.env file + app key

Database

Compile frontend (npm run build)
