# SkillTrack - Laravel Vue SPA with JWT Authentication

A modern single-page application built with Laravel 12 backend and Vue 3 frontend, featuring JWT authentication, Google OAuth integration, and a clean responsive design using TailwindCSS.

## 🚀 Project Overview

**SkillTrack** is a full-stack web application that demonstrates best practices in modern web development:
- **Backend**: Laravel 12 with JWT authentication
- **Frontend**: Vue 3 SPA with Vue Router and Pinia state management
- **Authentication**: JWT tokens with Google OAuth integration
- **Styling**: TailwindCSS for modern, responsive design
- **Real-time**: Laravel Echo with Pusher support
- **Database**: MySQL/SQLite with Eloquent ORM

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

### Required Software
- **PHP** >= 8.2
- **Composer** (Latest version)
- **Node.js** >= 18.0
- **npm** >= 8.0
- **MySQL** >= 5.7 or SQLite 3
- **Git** (for version control)

### Optional but Recommended
- **Redis** (for caching and sessions)
- **Pusher** account (for real-time features)

## 🛠️ Installation Guide (A to Z)

### A. Clone the Repository
```bash
git clone <repository-url>
cd skillTrack
```

### B. Install PHP Dependencies
```bash
composer install
```

### C. Install Node.js Dependencies
```bash
npm install
```

### D. Environment Configuration
1. **Copy the environment file:**
   ```bash
   cp .env.example .env
   ```

2. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

3. **Generate JWT secret:**
   ```bash
   php artisan jwt:secret
   ```

### E. Database Setup

#### Option 1: MySQL (Recommended for Production)
1. **Create a database:**
   ```bash
   mysql -u root -p
   CREATE DATABASE skilltrack_db;
   exit;
   ```

2. **Update your `.env` file:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=skilltrack_db
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

#### Option 2: SQLite (Quick Development)
1. **Create SQLite database:**
   ```bash
   touch database/database.sqlite
   ```

2. **Update your `.env` file:**
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=/path/to/your/project/database/database.sqlite
   ```

### F. Run Database Migrations
```bash
php artisan migrate
```

### G. Storage Permissions (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### H. Build Frontend Assets
```bash
# For production
npm run build

# For development with hot reload
npm run dev
```

### I. Clear All Caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### J. Start the Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 🎯 Available Scripts

### Composer Scripts
- `composer setup` - Complete project setup (install deps, migrate, build)
- `composer dev` - Start development server with hot reload and queues
- `composer test` - Run PHPUnit tests

### NPM Scripts
- `npm run dev` - Start Vite development server with hot reload
- `npm run build` - Build production assets

### Artisan Commands
- `php artisan serve` - Start Laravel development server
- `php artisan migrate` - Run database migrations
- `php artisan jwt:secret` - Generate JWT secret key
- `php artisan queue:work` - Start queue worker
- `php artisan pail` - View real-time logs

## 🏗️ Project Structure

```
skillTrack/
├── app/
│   ├── Http/Controllers/
│   │   ├── API/
│   │   │   └── AuthController.php    # JWT Authentication
│   │   └── GoogleController.php      # Google OAuth
│   ├── Models/
│   └── Providers/
├── config/                           # Laravel configuration files
├── database/
│   ├── migrations/                   # Database schema
│   └── seeders/
├── public/
│   └── index.php                     # Application entry point
├── resources/
│   ├── js/
│   │   ├── components/
│   │   │   └── pages/
│   │   │       ├── Dashboard.vue     # Main dashboard
│   │   │       ├── Login.vue         # Login page
│   │   │       ├── Register.vue      # Registration page
│   │   │       └── Googleauthcallback.vue
│   │   ├── router/
│   │   │   └── index.js              # Vue Router configuration
│   │   ├── stores/
│   │   │   └── auth.js               # Pinia auth store
│   │   ├── services/                 # API services
│   │   ├── app.js                    # Vue app entry point
│   │   └── bootstrap.js              # Laravel bootstrap
│   ├── views/
│   │   └── welcome.blade.php         # SPA container
│   └── css/
├── routes/
│   ├── api/
│   │   ├── authRoutes.php            # Protected API routes
│   │   └── publicRoutes.php          # Public API routes
│   ├── api.php                       # API routes entry
│   └── web.php                       # Web routes (SPA fallback)
├── storage/                          # Application storage
├── tests/                            # PHPUnit tests
├── vendor/                           # Composer dependencies
├── .env.example                      # Environment template
├── composer.json                     # PHP dependencies
├── package.json                      # Node.js dependencies
├── vite.config.js                    # Vite configuration
└── artisan                           # Laravel CLI tool
```

## 🔐 Authentication Features

### JWT Authentication
- **Login**: `/api/auth/login`
- **Register**: `/api/auth/register`
- **Logout**: `/api/auth/logout` (protected)
- **Refresh Token**: `/api/auth/refresh` (protected)
- **Get User**: `/api/auth/user` (protected)
- **Deactivate Account**: `/api/auth/deactivate` (protected)
- **Reactivate Account**: `/api/auth/reactivate`
- **Check Email**: `/api/auth/checkEmail`

### Google OAuth Integration
- **Redirect to Google**: `/api/auth/google/redirect`
- **Google Callback**: `/api/auth/google/callback`

### User Model Features
- **Fields**: first_name, last_name, user_name, email, password, avatar, google_id
- **Roles**: user, admin
- **Status**: is_active (boolean)
- **Soft Deletion**: Users can deactivate/reactivate accounts

## 🎨 Frontend Features

### Vue 3 Components
- **Vue Router** for client-side routing
- **Pinia** for state management
- **Axios** for HTTP requests
- **TailwindCSS** for styling
- **Google Fonts** integration

### Available Pages
- **Dashboard** (`/`) - Protected main page
- **Login** (`/login`) - User authentication
- **Register** (`/register`) - User registration
- **Google Auth Callback** (`/auth/callback`) - OAuth handler

### Route Guards
- Automatic redirect to login for unauthenticated users
- Redirect to dashboard for authenticated users on login/register pages
- Token refresh mechanism

## 🔧 Configuration Options

### Environment Variables
Key `.env` variables to configure:

```env
# Application
APP_NAME=SkillTrack
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skilltrack_db
DB_USERNAME=root
DB_PASSWORD=

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# Redis (optional)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail Configuration
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# Pusher (for real-time features)
PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_APP_CLUSTER=mt1

# Google OAuth (optional)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/api/auth/google/callback
```

## 🧪 Testing

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter UserTest

# Run with coverage
php artisan test --coverage
```

### Test Structure
- Tests are located in the `tests/` directory
- Feature tests for API endpoints
- Unit tests for models and services

## 🚀 Deployment

### Production Setup Checklist

1. **Environment Configuration:**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Optimize Application:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan optimize
   ```

3. **Set Production Permissions:**
   ```bash
   chmod -R 755 storage
   chmod -R 755 bootstrap/cache
   ```

4. **Build Frontend Assets:**
   ```bash
   npm run build
   ```

5. **Database Setup:**
   ```bash
   php artisan migrate --force
   ```

### Server Requirements
- PHP >= 8.2
- MySQL >= 5.7 or PostgreSQL >= 9.6
- Node.js >= 18.0
- Composer
- Web server (Nginx/Apache) with PHP-FPM

## 🐛 Common Issues & Solutions

### 1. JWT Secret Not Found
```bash
php artisan jwt:secret
```

### 2. Permission Issues
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 3. Database Connection Failed
- Verify database credentials in `.env`
- Ensure database server is running
- Check database exists

### 4. Vite Build Issues
```bash
rm -rf node_modules package-lock.json
npm install
npm run build
```

### 5. Cache Issues
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## 📚 API Documentation

### Authentication Endpoints

#### Public Routes
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/checkEmail` - Check if email exists
- `POST /api/auth/reactivate` - Reactivate deactivated account
- `GET /api/auth/google/redirect` - Redirect to Google OAuth
- `GET /api/auth/google/callback` - Google OAuth callback

#### Protected Routes (JWT Required)
- `GET /api/auth/user` - Get current user info
- `POST /api/auth/logout` - Logout user
- `POST /api/auth/refresh` - Refresh JWT token
- `POST /api/auth/deactivate` - Deactivate user account

### Request/Response Examples

#### Register
```json
POST /api/auth/register
{
  "first_name": "John",
  "last_name": "Doe",
  "user_name": "johndoe",
  "email": "john@example.com",
  "password": "password123"
}
```

#### Login
```json
POST /api/auth/login
{
  "email": "john@example.com",
  "password": "password123"
}
```

Response:
```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": {
    "id": 1,
    "first_name": "John",
    "last_name": "Doe",
    "user_name": "johndoe",
    "email": "john@example.com",
    "role": "user",
    "is_active": true
  }
}
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature-name`
3. Commit changes: `git commit -am 'Add feature'`
4. Push to branch: `git push origin feature-name`
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

If you encounter any issues or have questions:

1. Check the [Common Issues](#-common-issues--solutions) section
2. Review the [API Documentation](#-api-documentation)
3. Create an issue in the repository
4. Check Laravel and Vue documentation

## 🔄 Updates & Maintenance

### Keeping Dependencies Updated
```bash
# Update PHP dependencies
composer update

# Update Node.js dependencies
npm update
```

### Regular Maintenance Tasks
- Clear caches regularly in development
- Run tests after major changes
- Update dependencies for security patches
- Backup database before major updates

---

**Happy Coding! 🎉**

Built with ❤️ using Laravel 12, Vue 3, and modern web technologies.
