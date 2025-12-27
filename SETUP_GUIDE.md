# CarPR Role System - Quick Setup Guide

## 🚀 Quick Start

### 1. Database Setup
```bash
# Run migrations and seed roles
php artisan migrate:fresh --seed
```

### 2. Test the System

**Option A: Use Registration Form**
- Visit: `http://localhost:8000/register`
- Choose role: User, Provider, or Admin
- Fill in the form and submit

**Option B: Create Test Users via Tinker**
```bash
php artisan tinker
```

```php
// Create Admin
$admin = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@test.com',
    'password' => \Hash::make('password'),
    'role_id' => \App\Models\Role::where('name', 'admin')->first()->id,
]);

// Create Provider
$provider = \App\Models\User::create([
    'name' => 'Provider User',
    'email' => 'provider@test.com',
    'password' => \Hash::make('password'),
    'role_id' => \App\Models\Role::where('name', 'provider')->first()->id,
]);

// Create Provider Record
\App\Models\Provider::create([
    'user_id' => $provider->id,
    'provider_type' => 'parking',
    'verification_status' => 'pending',
]);

// Create Regular User
$user = \App\Models\User::create([
    'name' => 'Regular User',
    'email' => 'user@test.com',
    'password' => \Hash::make('password'),
    'role_id' => \App\Models\Role::where('name', 'user')->first()->id,
]);
```

### 3. Test Routes

**Provider Routes (Login as provider@test.com)**
- Dashboard: `/provider`
- Create Provider: `/provider/create`

**Admin Routes (Login as admin@test.com)**
- Manage Providers: `/admin/providers`

## 📁 File Structure Created

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ProviderController.php          ✅ NEW
│   │   └── Auth/
│   │       └── RegisteredUserController.php ✅ MODIFIED
│   └── Middleware/
│       └── CheckRole.php                    ✅ NEW
├── Models/
│   ├── Role.php                             ✅ NEW
│   ├── Provider.php                         ✅ NEW
│   └── User.php                             ✅ MODIFIED
├── Policies/
│   └── ProviderPolicy.php                   ✅ NEW
└── Providers/
    └── AppServiceProvider.php               ✅ MODIFIED

bootstrap/
└── app.php                                  ✅ MODIFIED

database/
├── migrations/
│   ├── 0001_01_01_000000_create_roles_table.php     ✅ NEW
│   ├── 0001_01_01_000000_create_users_table.php     ✅ MODIFIED
│   └── 0001_01_01_000001_create_providers_table.php ✅ NEW
├── seeders/
│   ├── RoleSeeder.php                       ✅ NEW
│   └── DatabaseSeeder.php                   ✅ MODIFIED
└── schema.sql                               ✅ NEW (Reference)

resources/views/
├── auth/
│   └── register.blade.php                   ✅ MODIFIED
├── provider/
│   ├── index.blade.php                      ✅ NEW
│   └── create.blade.php                     ✅ NEW
└── admin/
    └── providers/
        └── index.blade.php                  ✅ NEW

routes/
└── web.php                                  ✅ MODIFIED

ROLE_SYSTEM_DOCUMENTATION.md                ✅ NEW
SETUP_GUIDE.md                              ✅ THIS FILE
```

## 🔐 Default Test Credentials

If you created test users via tinker:
- **Admin**: admin@test.com / password
- **Provider**: provider@test.com / password
- **User**: user@test.com / password

## ✅ Verification Checklist

- [ ] Migrations ran successfully
- [ ] Roles seeded (admin, provider, user)
- [ ] Can register as user
- [ ] Can register as provider
- [ ] Provider dashboard accessible
- [ ] Admin can see providers list
- [ ] Admin can approve/reject providers

## 🧪 Testing Workflow

### Test Provider Registration & Approval
1. Register as provider at `/register`
2. Choose "Provider" role
3. Select provider type (parking/vehicle/both)
4. Login and visit `/provider`
5. Status should be "Pending"
6. Logout and login as admin
7. Visit `/admin/providers`
8. Approve the provider
9. Logout and login as provider again
10. Status should now be "Approved"

## 🔍 Common Issues & Solutions

### Issue: Foreign key constraint fails
**Solution**: Run `php artisan migrate:fresh --seed`

### Issue: Class not found errors
**Solution**: Run `composer dump-autoload`

### Issue: Routes not working
**Solution**: Run `php artisan route:clear` then `php artisan route:cache`

### Issue: Views not found
**Solution**: Run `php artisan view:clear`

## 📊 Database Schema Overview

```
roles (3 records)
  ├── id: 1, name: admin
  ├── id: 2, name: provider
  └── id: 3, name: user (default)

users
  ├── role_id (FK -> roles.id)
  ├── name, email, password
  ├── phone, address, profile_photo
  └── status

providers
  ├── user_id (FK -> users.id, unique)
  ├── provider_type (parking/vehicle/both)
  ├── verification_status (pending/approved/rejected)
  └── verification_notes
```

## 🎯 Next Steps

After setup, you can:

1. **Customize Views**: Update blade templates with your design
2. **Add Profile Photos**: Implement file upload for profile_photo
3. **Email Notifications**: Notify providers when approved/rejected
4. **Provider Dashboard**: Add parking/vehicle listing features
5. **Admin Dashboard**: Add more admin management features
6. **Role Permissions**: Extend with more granular permissions

## 📝 API Endpoints (for future API development)

```
POST   /api/register              - Register user/provider
POST   /api/login                 - Login
GET    /api/provider/profile      - Get provider profile
PATCH  /api/provider/profile      - Update provider profile
GET    /api/admin/providers       - List all providers (admin)
POST   /api/admin/providers/{id}/approve - Approve provider
POST   /api/admin/providers/{id}/reject  - Reject provider
```

## 🎨 Customization Tips

### Add More Roles
Edit `RoleSeeder.php` and add new roles:
```php
['name' => 'moderator', 'description' => 'Moderator role'],
```

### Modify Provider Types
Edit the migration to change enum values:
```php
$table->enum('provider_type', ['parking', 'vehicle', 'both', 'hotel']);
```

### Add Provider Fields
Extend the `providers` table:
```php
$table->string('business_name')->nullable();
$table->string('business_license')->nullable();
$table->json('documents')->nullable();
```

## 🌐 Production Deployment

Before deploying to production:

1. **Environment Variables**
   ```
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Optimize**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer install --optimize-autoloader --no-dev
   ```

3. **Security**
   - Use strong APP_KEY
   - Enable HTTPS
   - Set proper file permissions
   - Use queue for emails
   - Add rate limiting

4. **Database**
   - Use proper database user with limited privileges
   - Enable database backups
   - Use migrations in production (not migrate:fresh)

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Breeze](https://laravel.com/docs/starter-kits#breeze)
- [Laravel Authorization](https://laravel.com/docs/authorization)
- [Eloquent Relationships](https://laravel.com/docs/eloquent-relationships)

---

## ✨ Features Implemented

✅ Three-tier role system (Admin, Provider, User)  
✅ Provider verification workflow  
✅ Policy-based authorization  
✅ Custom middleware for role checking  
✅ Enhanced registration with role selection  
✅ Provider dashboard with status tracking  
✅ Admin provider management interface  
✅ Clean, maintainable code structure  
✅ Complete documentation  
✅ Database seeders for initial setup  
✅ Eloquent relationships  
✅ Helper methods for role checking  

---

**Ready to go! 🎉**
