# WiFi Portal - Implementation Checklist & Quick Reference

## QUICK START GUIDE

### 1. Initial Setup (15 minutes)
```bash
# Create Laravel project
composer create-project laravel/laravel wifi-portal
cd wifi-portal

# Configure environment
cp .env.example .env
php artisan key:generate

# Edit .env file
DB_DATABASE=wifi_portal
DB_USERNAME=root
DB_PASSWORD=your_password
SESSION_LIFETIME=43200
SESSION_EXPIRE_ON_CLOSE=false
```

---

## IMPLEMENTATION CHECKLIST

### Phase 1: Database Setup ☐
- [ ] Create users migration with phone field
- [ ] Create packages migration
- [ ] Create purchases migration
- [ ] Run migrations: `php artisan migrate`
- [ ] Create AdminSeeder for default admin user
- [ ] Create PackageSeeder for initial packages
- [ ] Run seeders: `php artisan db:seed`

### Phase 2: Models ☐
- [ ] Create User model (extends Authenticatable)
- [ ] Add relationships: user->purchases(), user->activePurchases()
- [ ] Create Package model
- [ ] Add relationships: package->purchases()
- [ ] Create Purchase model
- [ ] Add relationships: purchase->user(), purchase->package()
- [ ] Add method: purchase->isActive()

### Phase 3: Authentication ☐
- [ ] Create AuthController
- [ ] Implement showSignup() method
- [ ] Implement signup() with auto-login
- [ ] Implement showLogin() method
- [ ] Implement login() with remember me
- [ ] Implement logout() method
- [ ] Update config/session.php for persistent sessions
- [ ] Test signup auto-login
- [ ] Test login persistence across browser sessions

### Phase 4: User Portal ☐
- [ ] Create UserController
- [ ] Implement dashboard() - show available packages
- [ ] Implement subscriptions() - show active packages
- [ ] Implement history() - show purchase history
- [ ] Create PurchaseController
- [ ] Implement initiatePurchase() method
- [ ] Implement payment confirmation page
- [ ] Implement payment callback handler

### Phase 5: Admin Panel ☐
- [ ] Create AdminMiddleware
- [ ] Create AdminController
- [ ] Implement admin dashboard with metrics
- [ ] Implement package management (CRUD)
- [ ] Implement sales view and reports
- [ ] Implement user management
- [ ] Implement CSV export functionality

### Phase 6: Routes ☐
- [ ] Define public routes (/, signup, login)
- [ ] Define auth routes (dashboard, subscriptions, history)
- [ ] Define admin routes with middleware
- [ ] Test all routes with authentication
- [ ] Test admin authorization

### Phase 7: Views (HTML/CSS) ☐
- [ ] Create layouts/app.blade.php (main layout)
- [ ] Create layouts/user.blade.php (user layout)
- [ ] Create layouts/admin.blade.php (admin layout)
- [ ] Create auth/signup.blade.php
- [ ] Create auth/login.blade.php
- [ ] Create user/dashboard.blade.php (packages grid)
- [ ] Create user/subscriptions.blade.php
- [ ] Create user/history.blade.php
- [ ] Create user/purchase.blade.php (payment page)
- [ ] Create admin/dashboard.blade.php
- [ ] Create admin/packages/index.blade.php
- [ ] Create admin/packages/create.blade.php
- [ ] Create admin/packages/edit.blade.php
- [ ] Create admin/sales/index.blade.php
- [ ] Create admin/users/index.blade.php

### Phase 8: CSS Styling ☐
- [ ] Create public/css/style.css
- [ ] Design navigation bar
- [ ] Style package cards with gradient buttons
- [ ] Implement responsive grid layout
- [ ] Style forms (signup, login)
- [ ] Style admin tables
- [ ] Add hover effects and transitions
- [ ] Test mobile responsiveness (360px+)
- [ ] Test tablet view (768px+)
- [ ] Test desktop view (1024px+)

### Phase 9: Payment Integration ☐
- [ ] Choose payment gateway (Paystack recommended)
- [ ] Sign up for payment gateway account
- [ ] Get API keys
- [ ] Add keys to .env file
- [ ] Create PaymentService class
- [ ] Implement initializePayment() method
- [ ] Implement verifyPayment() method
- [ ] Implement payment callback route
- [ ] Test payment flow in sandbox mode
- [ ] Test payment success scenario
- [ ] Test payment failure scenario

### Phase 10: Notifications (Optional) ☐
- [ ] Choose SMS provider (Hubtel recommended)
- [ ] Create SmsService class
- [ ] Implement purchase confirmation SMS
- [ ] Implement expiration reminder SMS
- [ ] Test SMS delivery

### Phase 11: Testing ☐
- [ ] Test user signup flow
- [ ] Test auto-login after signup
- [ ] Test persistent login (close and reopen browser)
- [ ] Test user login with phone number
- [ ] Test package display
- [ ] Test package purchase flow
- [ ] Test payment integration
- [ ] Test admin login
- [ ] Test package CRUD operations
- [ ] Test sales reports
- [ ] Test CSV export
- [ ] Test user management
- [ ] Test on mobile devices
- [ ] Test on different browsers
- [ ] Test security (SQL injection, XSS, CSRF)

### Phase 12: Deployment ☐
- [ ] Choose hosting provider
- [ ] Set up production server
- [ ] Install PHP 8.1+, MySQL, Apache/Nginx
- [ ] Upload application files
- [ ] Configure .env for production
- [ ] Set APP_ENV=production
- [ ] Set APP_DEBUG=false
- [ ] Run migrations on production database
- [ ] Run seeders
- [ ] Set up SSL certificate
- [ ] Configure domain
- [ ] Test production deployment
- [ ] Set up automated backups
- [ ] Set up error monitoring
- [ ] Document admin credentials

---

## CODE SNIPPETS

### 1. Database Migration Example
```php
// 2024_01_01_000001_create_users_table.php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('phone')->unique();
    $table->string('password');
    $table->boolean('is_admin')->default(false);
    $table->rememberToken();
    $table->timestamps();
});
```

### 2. User Model with Relationships
```php
class User extends Authenticatable
{
    protected $fillable = ['name', 'phone', 'password', 'is_admin'];
    protected $hidden = ['password', 'remember_token'];
    
    public function purchases() {
        return $this->hasMany(Purchase::class);
    }
    
    public function activePurchases() {
        return $this->purchases()
            ->where('status', 'completed')
            ->where('expires_at', '>', now());
    }
}
```

### 3. Auth Controller Signup with Auto-Login
```php
public function signup(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|unique:users,phone',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
    ]);

    // Auto-login with remember me
    Auth::login($user, true);

    return redirect()->route('user.dashboard');
}
```

### 4. Login with Remember Me
```php
public function login(Request $request)
{
    $credentials = $request->only('phone', 'password');
    
    if (Auth::attempt($credentials, true)) { // true = remember me
        $request->session()->regenerate();
        return redirect()->route('user.dashboard');
    }

    return back()->withErrors(['phone' => 'Invalid credentials']);
}
```

### 5. Admin Middleware
```php
namespace App\Http\Middleware;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized');
        }
        return $next($request);
    }
}
```

### 6. Routes Definition
```php
// Public routes
Route::get('/', fn() => redirect()->route('login'));
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// User routes (requires auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/subscriptions', [UserController::class, 'subscriptions'])->name('user.subscriptions');
    Route::get('/history', [UserController::class, 'history'])->name('user.history');
    Route::post('/purchase/{package}', [PurchaseController::class, 'initiate'])->name('purchase.initiate');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin routes (requires auth + admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('packages', PackageController::class);
    Route::get('/sales', [AdminController::class, 'sales'])->name('admin.sales');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
});
```

### 7. Package Card HTML (User Dashboard)
```html
<div class="package-card">
    <h3>{{ $package->name }}</h3>
    <div class="duration">
        <i class="icon-clock"></i> {{ $package->duration }}
    </div>
    <div class="price">
        <span class="currency">GHS</span>
        <span class="amount">{{ number_format($package->price, 2) }}</span>
    </div>
    <form action="{{ route('purchase.initiate', $package) }}" method="POST">
        @csrf
        <button type="submit" class="btn-buy">Buy Now</button>
    </form>
</div>
```

### 8. CSS for Package Cards
```css
.package-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    text-align: center;
}

.btn-buy {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    color: white;
    padding: 12px 32px;
    border-radius: 8px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    margin-top: 16px;
    transition: transform 0.2s;
}

.btn-buy:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(59, 130, 246, 0.3);
}
```

### 9. Admin Seeder
```php
class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'phone' => '0200000000',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);
    }
}
```

### 10. Package Seeder
```php
class PackageSeeder extends Seeder
{
    public function run()
    {
        $packages = [
            ['name' => '3 Hours Plan', 'duration' => '3 Hours', 'price' => 2.00],
            ['name' => '5 Hours Plan', 'duration' => '5 Hours', 'price' => 3.00],
            ['name' => '1 Day Plan', 'duration' => '1 Day', 'price' => 5.00],
            ['name' => '3 Days Plan', 'duration' => '3 Days', 'price' => 10.00],
            ['name' => '1 Week Plan', 'duration' => '1 Week', 'price' => 20.00],
            ['name' => '1 Month Plan', 'duration' => '1 Month', 'price' => 50.00],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}
```

---

## COMMON COMMANDS

### Development
```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Fresh migration (drops all tables)
php artisan migrate:fresh

# Run seeders
php artisan db:seed

# Create migration
php artisan make:migration create_table_name

# Create model
php artisan make:model ModelName

# Create controller
php artisan make:controller ControllerName

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Production
```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Clear all caches
php artisan optimize:clear
```

---

## TROUBLESHOOTING

### Issue: User not staying logged in
**Solution:** Check session configuration
- Verify SESSION_LIFETIME in .env
- Verify SESSION_EXPIRE_ON_CLOSE=false
- Ensure Auth::login($user, true) has true parameter

### Issue: Admin routes accessible by regular users
**Solution:** Check middleware registration
- Verify AdminMiddleware in app/Http/Kernel.php
- Ensure routes use ['auth', 'admin'] middleware

### Issue: Payment callback not working
**Solution:** Check webhook URL
- Ensure callback URL is publicly accessible
- Verify HTTPS in production
- Check payment gateway logs

### Issue: Phone validation failing
**Solution:** Adjust validation rules
- Use regex for Ghana phone format
- Allow +233 or 0 prefix

### Issue: CSS not loading
**Solution:** Check asset paths
- Use asset('css/style.css') in Blade
- Run `php artisan storage:link` if needed
- Clear browser cache

---

## TESTING CREDENTIALS

### Admin Account
- Phone: 0200000000
- Password: admin123

### Test User Account
- Phone: 0201234567
- Password: test123

### Test Payment (Sandbox)
- Test Card: 4084084084084081
- CVV: 408
- Expiry: Any future date

---

## SECURITY BEST PRACTICES

1. **Never commit .env file to version control**
2. **Use HTTPS in production**
3. **Keep Laravel and dependencies updated**
4. **Use strong admin passwords**
5. **Enable rate limiting on login**
6. **Sanitize all user inputs**
7. **Use prepared statements (Eloquent does this)**
8. **Keep error logging enabled but hide errors from users**
9. **Regular database backups**
10. **Monitor failed login attempts**

---

## DEPLOYMENT COMMANDS

```bash
# On server
git clone your-repo.git
cd wifi-portal
composer install --optimize-autoloader --no-dev
cp .env.example .env
# Edit .env with production settings
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## MONITORING CHECKLIST

- [ ] Set up application error logging
- [ ] Monitor server resources (CPU, RAM, Disk)
- [ ] Track payment gateway status
- [ ] Monitor user registrations
- [ ] Track purchase success rate
- [ ] Set up automated database backups
- [ ] Configure uptime monitoring
- [ ] Set up alerts for critical errors

---

## NEXT STEPS AFTER DEPLOYMENT

1. **Test thoroughly in production**
2. **Monitor first transactions closely**
3. **Gather user feedback**
4. **Plan feature improvements**
5. **Schedule regular maintenance**
6. **Document any production issues**
7. **Train admin users**
8. **Create user documentation/FAQ**

---

## SUPPORT CONTACTS

### Payment Gateway Support
- Paystack: support@paystack.com
- Flutterwave: support@flutterwave.com
- Hubtel: support@hubtel.com

### SMS Provider Support
- Hubtel SMS: sms-support@hubtel.com

### Hosting Support
- Contact your hosting provider

---

**Remember**: Start small, test thoroughly, and iterate based on user feedback!

**Good luck with your WiFi Portal project! 🚀**
