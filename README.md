1. Install PHP Dependencies

composer install


3. Install Node Dependencies

npm install


4. Environment Configuration: (Copy the example environment file):

cp .env.example .env


5. Generate application key

php artisan key:generate


6. Generate JWT secret

php artisan jwt:secret


7. Database Setup:

Edit .env file:

DB_CONNECTION=mysql

DB_HOST=127.0.0.1

DB_PORT=3306

DB_DATABASE=laravel_jwt

DB_USERNAME=root

DB_PASSWORD=


Then run:

Create the database first in MySQL
mysql -u root -p
CREATE DATABASE laravel_jwt;
exit;


8. Run migrations

php artisan migrate


9. Build Frontend Assets

npm run build

OR for development with hot reload:

npm run dev


10. Storage Permissions (Linux/Mac)

bashchmod -R 775 storage bootstrap/cache


11. Clear Caches

bashphp artisan config:clear

php artisan cache:clear

php artisan route:clear

php artisan view:clear

12.
php artisan serve
