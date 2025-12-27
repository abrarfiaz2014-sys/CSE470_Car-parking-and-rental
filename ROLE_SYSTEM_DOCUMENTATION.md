# CarPR - User–Provider–Admin Role System

## Complete Implementation Documentation

This document describes the complete User–Provider–Admin structure implemented for the CarPR platform.

---

## 📋 Overview

The system implements a three-tier role-based access control:
- **Admin**: Full system access, can approve/reject providers
- **Provider**: Can list parking spaces or vehicles (requires admin verification)
- **User**: Regular user who can book/rent services

---

## 🗄️ Database Structure

### 1. Roles Table
```sql
- id (PK)
- name (unique: admin, provider, user)
- description
- timestamps
```

### 2. Users Table (Modified)
```sql
- id (PK)
- role_id (FK -> roles.id, default: 3 for 'user')
- name
- email (unique)
- email_verified_at
- password
- phone (nullable)
- address (nullable)
- profile_photo (nullable)
- status (default: 'active')
- remember_token
- timestamps
```

### 3. Providers Table (New)
```sql
- id (PK)
- user_id (FK -> users.id, unique)
- provider_type (enum: parking, vehicle, both)
- verification_status (enum: pending, approved, rejected)
- verification_notes (nullable)
- timestamps
```

---

## 🔧 Models & Relationships

### Role Model (`app/Models/Role.php`)
```php
// Relationships
- hasMany(User::class)

// Helper Methods
- isAdmin(): bool
- isProvider(): bool
- isUser(): bool
```

### User Model (`app/Models/User.php`)
```php
// Relationships
- belongsTo(Role::class)
- hasOne(Provider::class)

// Helper Methods
- isAdmin(): bool
- isProvider(): bool
- isUser(): bool
- hasApprovedProvider(): bool
```

### Provider Model (`app/Models/Provider.php`)
```php
// Relationships
- belongsTo(User::class)

// Helper Methods
- isApproved(): bool
- isPending(): bool
- isRejected(): bool
- approve(?string $notes): void
- reject(string $notes): void
```

---

## 🛣️ Routes

### Provider Routes (Authenticated)
```php
GET    /provider              - View provider dashboard
GET    /provider/create       - Show provider registration form
POST   /provider              - Create provider account
PATCH  /provider              - Update provider information
DELETE /provider              - Delete provider account
```

### Admin Routes (Admin only)
```php
GET    /admin/providers                    - List all providers
POST   /admin/providers/{provider}/approve - Approve a provider
POST   /admin/providers/{provider}/reject  - Reject a provider
```

---

## 🎮 Controllers

### ProviderController (`app/Http/Controllers/ProviderController.php`)

**Public Methods:**
- `index()` - Display provider dashboard
- `create()` - Show provider registration form
- `store(Request)` - Create new provider
- `update(Request)` - Update provider profile
- `destroy()` - Delete provider account

**Admin Methods:**
- `adminIndex()` - List all providers (paginated)
- `approve(Provider, Request)` - Approve provider
- `reject(Provider, Request)` - Reject provider with notes

### RegisteredUserController (`app/Http/Controllers/Auth/RegisteredUserController.php`)

**Enhanced Registration:**
- Supports role selection during registration
- Automatically creates provider record if user registers as provider
- Sets initial verification status to 'pending'

---

## 🔐 Authorization

### ProviderPolicy (`app/Policies/ProviderPolicy.php`)
```php
- viewAny(User): bool          - Admin only
- view(User, Provider): bool   - Admin or own provider
- create(User): bool           - Users without existing provider
- update(User, Provider): bool - Admin or own provider
- delete(User, Provider): bool - Own provider only
```

### Middleware

**CheckRole** (`app/Http/Middleware/CheckRole.php`)
```php
Usage: ->middleware('role:admin,provider')
```

### Gates (defined in AppServiceProvider)
```php
Gate::define('isAdmin', fn($user) => $user->isAdmin());
Gate::define('isProvider', fn($user) => $user->isProvider());
Gate::define('isUser', fn($user) => $user->isUser());
```

---

## 📝 Migrations

### Migration Order
1. `0001_01_01_000000_create_roles_table.php`
2. `0001_01_01_000000_create_users_table.php` (modified)
3. `0001_01_01_000001_create_providers_table.php`

### Running Migrations
```bash
php artisan migrate:fresh --seed
```

---

## 🌱 Seeders

### RoleSeeder (`database/seeders/RoleSeeder.php`)
Seeds three roles:
- **admin** - Administrator with full system access
- **provider** - Service provider who can list parking/vehicles
- **user** - Regular user who can book services

### DatabaseSeeder
Calls RoleSeeder automatically

---

## 📄 Views

### Registration (`resources/views/auth/register.blade.php`)
Enhanced with:
- Role selection dropdown
- Phone and address fields
- Provider type selection (shown dynamically for provider role)
- JavaScript for dynamic field visibility

### Provider Views
- `resources/views/provider/index.blade.php` - Provider dashboard
- `resources/views/provider/create.blade.php` - Become a provider form

### Admin Views
- `resources/views/admin/providers/index.blade.php` - Manage all providers

---

## 🚀 Usage Guide

### For Users

**Register as Regular User:**
1. Visit `/register`
2. Fill in name, email, password
3. Select "User" as role
4. Submit registration

**Register as Provider:**
1. Visit `/register`
2. Fill in name, email, password
3. Select "Provider" as role
4. Choose provider type (parking/vehicle/both)
5. Submit registration (status: pending)
6. Wait for admin approval

### For Providers

**Access Provider Dashboard:**
```
GET /provider
```

**Update Provider Type:**
```
PATCH /provider
Body: { provider_type: 'parking'|'vehicle'|'both' }
```

**Delete Provider Account:**
```
DELETE /provider
```

### For Admins

**View All Providers:**
```
GET /admin/providers
```

**Approve Provider:**
```
POST /admin/providers/{provider}/approve
Body: { notes: 'Optional approval notes' }
```

**Reject Provider:**
```
POST /admin/providers/{provider}/reject
Body: { notes: 'Required rejection reason' }
```

---

## 🧪 Testing

### Create Test Users

**Admin User:**
```php
$admin = User::create([
    'name' => 'Admin User',
    'email' => 'admin@carpr.com',
    'password' => Hash::make('password'),
    'role_id' => Role::where('name', 'admin')->first()->id,
]);
```

**Provider User:**
```php
$provider = User::create([
    'name' => 'Provider User',
    'email' => 'provider@carpr.com',
    'password' => Hash::make('password'),
    'role_id' => Role::where('name', 'provider')->first()->id,
]);

Provider::create([
    'user_id' => $provider->id,
    'provider_type' => 'parking',
    'verification_status' => 'pending',
]);
```

**Regular User:**
```php
$user = User::create([
    'name' => 'Regular User',
    'email' => 'user@carpr.com',
    'password' => Hash::make('password'),
    'role_id' => Role::where('name', 'user')->first()->id,
]);
```

---

## 🔍 Security Features

1. **Foreign Key Constraints**: Cascading deletes for data integrity
2. **Policy-Based Authorization**: Granular access control
3. **Role-Based Middleware**: Route protection
4. **Unique Constraints**: One provider per user
5. **Enum Validation**: Limited provider types and statuses
6. **Gates**: Centralized permission checking

---

## 📊 Status Flow

### Provider Verification Flow
```
Registration → Pending → Admin Review → Approved/Rejected
                                      ↓
                              Can List Services
```

---

## 🎯 Best Practices Implemented

1. ✅ **Clean Code**: PSR-12 coding standards
2. ✅ **Eloquent Relationships**: Proper model relationships
3. ✅ **Authorization**: Policy-based access control
4. ✅ **Validation**: Request validation in controllers
5. ✅ **Database Constraints**: Foreign keys and unique constraints
6. ✅ **Seeders**: Automatic role population
7. ✅ **Helper Methods**: Readable boolean checks
8. ✅ **Middleware**: Reusable role checking
9. ✅ **Views**: Blade components and layouts
10. ✅ **Status Indicators**: Clear visual feedback

---

## 🐛 Troubleshooting

### Issue: "SQLSTATE[23000]: Integrity constraint violation"
**Solution**: Run migrations in order or use `migrate:fresh --seed`

### Issue: "Role middleware not found"
**Solution**: Ensure middleware is registered in `bootstrap/app.php`

### Issue: "Policy not being applied"
**Solution**: Check policy registration in `AppServiceProvider`

---

## 📞 Support

For issues or questions, check:
1. Migration files for database structure
2. Model relationships for data access
3. Policy files for authorization rules
4. Routes file for available endpoints

---

## 📝 License

This implementation follows Laravel best practices and is ready for production use.
