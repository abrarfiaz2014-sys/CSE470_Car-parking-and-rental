<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<h1 align="center">CarPR - Parking & Vehicle Rental Platform</h1>

<p align="center">
<img src="https://img.shields.io/badge/Laravel-11.x-red" alt="Laravel">
<img src="https://img.shields.io/badge/PHP-8.2+-blue" alt="PHP">
<img src="https://img.shields.io/badge/Status-Production%20Ready-success" alt="Status">
<img src="https://img.shields.io/badge/License-MIT-green" alt="License">
</p>

## 🚀 About CarPR

CarPR is a modern parking space and vehicle rental platform built with Laravel. It features a sophisticated three-tier role-based access control system for Users, Providers, and Admins.

### ✨ Key Features

- 🔐 **Three-Tier Role System**: Admin, Provider, and User roles with distinct capabilities
- 🏢 **Provider Management**: Complete provider registration and verification workflow
- ✅ **Admin Approval System**: Admins can approve or reject provider applications
- 🎨 **Modern UI**: Built with Laravel Breeze and Tailwind CSS
- 🔒 **Secure Authorization**: Policy-based access control and custom middleware
- 📱 **Responsive Design**: Works seamlessly on all devices

---

## 📋 Role System Overview

### User Roles

1. **Admin** 👑
   - Full system access
   - Approve/reject provider applications
   - Manage all users and providers
   - View system statistics

2. **Provider** 🏢
   - List parking spaces or vehicles
   - Manage their listings
   - Requires admin verification
   - Three provider types: parking, vehicle, or both

3. **User** 👤
   - Browse and book parking spaces
   - Rent vehicles
   - Manage personal profile
   - Default role for new registrations

---

## 🛠️ Installation

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js & NPM

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd CarPR
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database**
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=carpr
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Run migrations and seed data**
```bash
php artisan migrate:fresh --seed
```

6. **Build assets**
```bash
npm run build
```

7. **Start development server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

---

## 📚 Documentation

Comprehensive documentation is available:

- **[SETUP_GUIDE.md](SETUP_GUIDE.md)** - Quick setup and testing guide
- **[ROLE_SYSTEM_DOCUMENTATION.md](ROLE_SYSTEM_DOCUMENTATION.md)** - Complete technical documentation
- **[IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)** - Implementation details
- **[STATUS.md](STATUS.md)** - Current system status and verification
- **[database/schema.sql](database/schema.sql)** - SQL schema reference

---

## 🗄️ Database Structure

### Main Tables

**roles** - System roles (admin, provider, user)
```
├── id
├── name (unique)
├── description
└── timestamps
```

**users** - User accounts with role assignments
```
├── id
├── role_id (FK)
├── name
├── email (unique)
├── password
├── phone
├── address
├── profile_photo
├── status
└── timestamps
```

**providers** - Provider-specific information
```
├── id
├── user_id (FK, unique)
├── provider_type (parking/vehicle/both)
├── verification_status (pending/approved/rejected)
├── verification_notes
└── timestamps
```

---

## 🚦 Getting Started

### Create Test Users

**Option 1: Via Registration**
1. Visit `/register`
2. Choose your role (User/Provider)
3. Fill in the form and submit

**Option 2: Via Tinker**
```bash
php artisan tinker
```
```php
// Create Admin
\App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => \Hash::make('password'),
    'role_id' => 1
]);

// Create Provider
$provider = \App\Models\User::create([
    'name' => 'Provider User',
    'email' => 'provider@example.com',
    'password' => \Hash::make('password'),
    'role_id' => 2
]);

\App\Models\Provider::create([
    'user_id' => $provider->id,
    'provider_type' => 'parking',
    'verification_status' => 'pending'
]);
```

### Verify Installation
```bash
php verify_system.php
```

---

## 🔐 Routes

### Public Routes
- `GET /` - Welcome page
- `GET /register` - Registration
- `GET /login` - Login

### Authenticated Routes
- `GET /dashboard` - User dashboard
- `GET /profile` - User profile

### Provider Routes (Auth Required)
- `GET /provider` - Provider dashboard
- `GET /provider/create` - Create provider account
- `POST /provider` - Store provider
- `PATCH /provider` - Update provider
- `DELETE /provider` - Delete provider account

### Admin Routes (Admin Role Required)
- `GET /admin/providers` - Manage providers
- `POST /admin/providers/{id}/approve` - Approve provider
- `POST /admin/providers/{id}/reject` - Reject provider

---

## 🧪 Testing

### Run Verification Script
```bash
php verify_system.php
```

### Manual Testing Workflow
1. **Register as Provider**
   - Go to `/register`
   - Select "Provider" role
   - Choose provider type
   - Submit registration

2. **Check Provider Status**
   - Login as provider
   - Visit `/provider`
   - Status should show "Pending"

3. **Admin Approval**
   - Logout and login as admin
   - Visit `/admin/providers`
   - Approve or reject the provider

4. **Verify Status Update**
   - Logout and login as provider
   - Status should reflect admin decision

---

## 🏗️ Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ProviderController.php
│   │   └── Auth/RegisteredUserController.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── Role.php
│   ├── Provider.php
│   └── User.php
└── Policies/
    └── ProviderPolicy.php

database/
├── migrations/
│   ├── 0001_01_01_000000_create_roles_table.php
│   ├── 0001_01_01_000000_create_users_table.php
│   └── 0001_01_01_000001_create_providers_table.php
└── seeders/
    └── RoleSeeder.php

resources/views/
├── auth/
│   └── register.blade.php
├── provider/
│   ├── index.blade.php
│   └── create.blade.php
└── admin/
    └── providers/
        └── index.blade.php
```

---

## 🔒 Security Features

- ✅ Policy-based authorization
- ✅ Custom role middleware
- ✅ CSRF protection
- ✅ Password hashing
- ✅ Foreign key constraints
- ✅ Input validation
- ✅ XSS protection

---

## 🎨 Tech Stack

- **Backend**: Laravel 11.x
- **Frontend**: Blade, Alpine.js, Tailwind CSS
- **Auth**: Laravel Breeze
- **Database**: MySQL/MariaDB
- **Build Tool**: Vite

---

## 📝 Available Commands

```bash
# Run migrations
php artisan migrate

# Fresh migration with seed
php artisan migrate:fresh --seed

# Create admin user
php artisan tinker

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Verify system
php verify_system.php
```

---

## 🐛 Troubleshooting

### Migration Issues
```bash
php artisan migrate:fresh --seed
```

### Class Not Found
```bash
composer dump-autoload
```

### Route Issues
```bash
php artisan route:clear
php artisan route:cache
```

For more troubleshooting, see [SETUP_GUIDE.md](SETUP_GUIDE.md)

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

---

## 📄 License

The CarPR platform is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 📞 Support

For issues or questions:
- Check the [documentation files](.)
- Review the [STATUS.md](STATUS.md) file
- Open an issue on GitHub

---

## 🙏 Acknowledgments

Built with:
- [Laravel](https://laravel.com) - The PHP Framework
- [Laravel Breeze](https://laravel.com/docs/starter-kits) - Authentication scaffolding
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript framework

---

<p align="center">Made with ❤️ for CarPR Platform</p>

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
