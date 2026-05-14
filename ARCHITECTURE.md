# WiFi Portal - Technical Architecture & Implementation Guide

## ARCHITECTURE OVERVIEW

```
┌─────────────────────────────────────────────────────────────┐
│                        User Browser                         │
│                    (HTML/CSS/JavaScript)                    │
└─────────────────────────────────────────────────────────────┘
                            ↓ HTTP/HTTPS
┌─────────────────────────────────────────────────────────────┐
│                     Web Server Layer                        │
│                   (Apache/Nginx + PHP-FPM)                  │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                    Laravel Application                      │
│  ┌──────────────┬──────────────┬──────────────────────┐   │
│  │   Routes     │ Controllers  │    Middleware        │   │
│  │   (web.php)  │ (Auth, User, │  (Auth, Admin)       │   │
│  │              │  Admin)      │                      │   │
│  └──────────────┴──────────────┴──────────────────────┘   │
│  ┌──────────────┬──────────────┬──────────────────────┐   │
│  │   Models     │   Views      │    Services          │   │
│  │ (User, Pkg,  │ (Blade HTML) │  (Payment, SMS)      │   │
│  │  Purchase)   │              │                      │   │
│  └──────────────┴──────────────┴──────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                      Database Layer                         │
│              MySQL/MariaDB (users, packages,                │
│                    purchases tables)                        │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                   External Services                         │
│  ┌──────────────┬──────────────┬──────────────────────┐   │
│  │  Payment API │   SMS API    │   Grandstream API    │   │
│  │  (Paystack)  │  (Hubtel)    │   (Future)          │   │
│  └──────────────┴──────────────┴──────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

---

## FILE STRUCTURE

```
wifi-portal/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php         # Signup, Login, Logout
│   │   │   ├── UserController.php         # User dashboard, packages
│   │   │   ├── PurchaseController.php     # Package purchase flow
│   │   │   └── AdminController.php        # Admin panel logic
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php           # Check if user logged in
│   │   │   └── AdminMiddleware.php        # Check if user is admin
│   │   └── Requests/                      # Form validation requests
│   │       ├── SignupRequest.php
│   │       └── PackageRequest.php
│   ├── Models/
│   │   ├── User.php                       # User model with auth
│   │   ├── Package.php                    # Package model
│   │   └── Purchase.php                   # Purchase model
│   └── Services/                          # Business logic
│       ├── PaymentService.php             # Payment gateway integration
│       └── SmsService.php                 # SMS notifications
├── config/
│   ├── database.php                       # Database configuration
│   ├── session.php                        # Session settings (remember me)
│   └── services.php                       # Third-party API keys
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_packages_table.php
│   │   └── 2024_01_01_000003_create_purchases_table.php
│   └── seeders/
│       ├── AdminSeeder.php                # Create default admin user
│       └── PackageSeeder.php              # Seed initial packages
├── public/
│   ├── css/
│   │   └── style.css                      # Main stylesheet
│   ├── js/
│   │   └── main.js                        # Frontend JavaScript
│   └── images/                            # Logo, icons
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php              # Main layout template
│       │   ├── user.blade.php             # User layout
│       │   └── admin.blade.php            # Admin layout
│       ├── auth/
│       │   ├── signup.blade.php           # Registration form
│       │   └── login.blade.php            # Login form
│       ├── user/
│       │   ├── dashboard.blade.php        # User main page (packages)
│       │   ├── subscriptions.blade.php    # Active packages
│       │   ├── history.blade.php          # Purchase history
│       │   └── purchase.blade.php         # Payment confirmation
│       └── admin/
│           ├── dashboard.blade.php        # Admin overview
│           ├── packages/
│           │   ├── index.blade.php        # List packages
│           │   ├── create.blade.php       # Create package
│           │   └── edit.blade.php         # Edit package
│           ├── sales/
│           │   ├── index.blade.php        # View sales
│           │   └── report.blade.php       # Sales reports
│           └── users/
│               └── index.blade.php        # Manage users
├── routes/
│   └── web.php                            # All route definitions
├── .env                                   # Environment variables
├── composer.json                          # PHP dependencies
└── REQUIREMENTS.md                        # Project requirements
```

---

## DATABASE RELATIONSHIPS

```
Users (1) ────< (Many) Purchases
                        │
                        │ (Many)
                        ↓
                    (1) Packages
```

**Relationships:**
- One User can have many Purchases
- One Package can have many Purchases
- Each Purchase belongs to one User and one Package

---

## ROUTE STRUCTURE

### Public Routes (No Authentication)
```
GET  /                          → Redirect to login or dashboard
GET  /signup                    → Show signup form
POST /signup                    → Process signup
GET  /login                     → Show login form
POST /login                     → Process login
```

### Protected Routes (Requires Authentication)
```
GET  /dashboard                 → User dashboard (show packages)
GET  /subscriptions             → Active subscriptions
GET  /history                   → Purchase history
POST /purchase/{package}        → Initiate purchase
GET  /purchase/{purchase}/pay   → Payment page
POST /payment/callback          → Payment gateway callback
POST /logout                    → Logout user
```

### Admin Routes (Requires Admin Role)
```
GET  /admin                     → Admin dashboard
GET  /admin/packages            → List packages
GET  /admin/packages/create     → Create package form
POST /admin/packages            → Store new package
GET  /admin/packages/{id}/edit  → Edit package form
PUT  /admin/packages/{id}       → Update package
POST /admin/packages/{id}/toggle → Toggle active status
GET  /admin/sales               → View sales
GET  /admin/sales/export        → Export sales to CSV
GET  /admin/users               → Manage users
```

---

## IMPLEMENTATION STEPS

### Step 1: Environment Setup
```bash
# Install Laravel
composer create-project laravel/laravel wifi-portal

# Configure .env file
DB_DATABASE=wifi_portal
DB_USERNAME=root
DB_PASSWORD=your_password

SESSION_LIFETIME=43200  # 30 days in minutes
SESSION_EXPIRE_ON_CLOSE=false

# Payment Gateway (Paystack example)
PAYSTACK_PUBLIC_KEY=your_public_key
PAYSTACK_SECRET_KEY=your_secret_key

# SMS API (Hubtel example)
HUBTEL_CLIENT_ID=your_client_id
HUBTEL_CLIENT_SECRET=your_client_secret
```

### Step 2: Create Migrations
```bash
php artisan make:migration create_users_table
php artisan make:migration create_packages_table
php artisan make:migration create_purchases_table
php artisan migrate
```

### Step 3: Create Models
```bash
php artisan make:model User
php artisan make:model Package
php artisan make:model Purchase
```

### Step 4: Create Controllers
```bash
php artisan make:controller AuthController
php artisan make:controller UserController
php artisan make:controller PurchaseController
php artisan make:controller AdminController
```

### Step 5: Create Middleware
```bash
php artisan make:middleware AdminMiddleware
```

### Step 6: Create Seeders
```bash
php artisan make:seeder AdminSeeder
php artisan make:seeder PackageSeeder
php artisan db:seed
```

### Step 7: Create Views
- Design HTML templates with plain CSS
- Implement responsive design
- Add JavaScript for interactivity

### Step 8: Payment Integration
- Integrate Paystack/Flutterwave API
- Implement payment callback handling
- Test payment flow

### Step 9: Testing
- Test all user flows
- Test admin functionality
- Security testing
- Mobile responsiveness testing

### Step 10: Deployment
- Configure production server
- Set up SSL certificate
- Configure payment gateway
- Deploy application
- Monitor and maintain

---

## SESSION CONFIGURATION (For Persistent Login)

In `config/session.php`:
```php
'lifetime' => env('SESSION_LIFETIME', 43200), // 30 days
'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),
'encrypt' => true,
'secure' => env('SESSION_SECURE_COOKIE', true), // true in production
'same_site' => 'lax',
```

In `AuthController` login method:
```php
Auth::attempt($credentials, true); // true = remember me
```

---

## PAYMENT INTEGRATION EXAMPLE (Paystack)

### PaymentService.php
```php
class PaymentService
{
    public function initializePayment($purchase)
    {
        $url = "https://api.paystack.co/transaction/initialize";
        
        $fields = [
            'email' => $purchase->user->phone . '@wifiportal.com',
            'amount' => $purchase->amount * 100, // In kobo
            'reference' => $purchase->id,
            'callback_url' => route('payment.callback'),
            'metadata' => [
                'purchase_id' => $purchase->id,
                'user_id' => $purchase->user_id,
            ]
        ];
        
        // Make API call to Paystack
        // Return authorization URL
    }
    
    public function verifyPayment($reference)
    {
        // Verify payment with Paystack
        // Update purchase status
    }
}
```

---

## CSS DESIGN GUIDELINES

Based on the reference image:

```css
/* Color Palette */
:root {
    --primary-blue: #3b82f6;
    --primary-purple: #8b5cf6;
    --bg-light: #f3f4f6;
    --text-dark: #1f2937;
    --white: #ffffff;
    --border-color: #e5e7eb;
}

/* Layout */
- Maximum width: 1200px
- Package cards: Grid layout with 2-3 columns
- Card shadow: 0 4px 6px rgba(0,0,0,0.1)
- Border radius: 12px
- Padding: 24px

/* Typography */
- Font family: System fonts (sans-serif)
- Heading: 24px, bold
- Body: 16px, regular
- Small text: 14px

/* Buttons */
- Background: Linear gradient (blue to purple)
- Padding: 12px 24px
- Border radius: 8px
- Font weight: 600
- Text color: White
- Hover: Slightly darker gradient
```

---

## SECURITY CHECKLIST

- [x] Passwords hashed with bcrypt
- [x] CSRF protection on all forms
- [x] SQL injection prevention (Eloquent ORM)
- [x] XSS protection (Blade escaping)
- [x] Rate limiting on login
- [x] HTTPS/SSL in production
- [x] Session security (HTTP-only cookies)
- [x] Input validation on all forms
- [x] Admin authorization middleware
- [x] Secure payment handling

---

## TESTING SCENARIOS

### User Registration Flow
1. Visit /signup
2. Fill in: Name, Phone, Password
3. Submit form
4. Verify user created in database
5. Verify user automatically logged in
6. Verify redirect to dashboard

### Package Purchase Flow
1. Login as user
2. View available packages
3. Click "Buy Now"
4. Confirm purchase
5. Enter Mobile Money number
6. Complete payment
7. Verify purchase record created
8. Verify package activated
9. Check expiration time set correctly

### Admin Package Management
1. Login as admin
2. Navigate to Packages
3. Create new package
4. Edit existing package
5. Toggle package status
6. Verify changes reflected on user dashboard

---

## DEPLOYMENT CHECKLIST

### Pre-Deployment
- [ ] Update .env for production
- [ ] Set APP_ENV=production
- [ ] Set APP_DEBUG=false
- [ ] Generate APP_KEY
- [ ] Configure database credentials
- [ ] Configure payment gateway keys
- [ ] Set up SSL certificate

### Deployment
- [ ] Upload files to server
- [ ] Run migrations
- [ ] Run seeders (admin user, packages)
- [ ] Set proper file permissions
- [ ] Configure web server (Apache/Nginx)
- [ ] Test all functionality
- [ ] Monitor error logs

### Post-Deployment
- [ ] Monitor performance
- [ ] Set up automated backups
- [ ] Configure monitoring tools
- [ ] Document admin credentials
- [ ] Train admin users

---

## MAINTENANCE TASKS

### Daily
- Monitor error logs
- Check payment gateway status
- Verify backup completion

### Weekly
- Review sales reports
- Check system performance
- Update packages if needed

### Monthly
- Security updates
- Database optimization
- User growth analysis
- Revenue analysis

---

**This architecture ensures scalability, security, and maintainability for the WiFi portal system.**
