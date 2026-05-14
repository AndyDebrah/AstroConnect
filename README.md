# WiFi Portal System

A complete web-based WiFi portal management system for Starlink internet with Grandstream access point. Users can purchase data packages, and administrators can manage packages and monitor sales.

![WiFi Portal Preview](/public/images/preview.png)

---

## 📋 Project Overview

This system allows you to monetize your WiFi service by:
- **User Registration & Authentication** - Users sign up with phone numbers (no email required)
- **Package Purchasing** - Users buy data packages (hourly, daily, weekly, monthly)
- **Payment Integration** - Mobile Money payment support (MTN, Vodafone, AirtelTigo)
- **Admin Dashboard** - Manage packages, view sales, and monitor users
- **Persistent Login** - Users stay logged in across sessions

---

## 🎯 Key Features

### For Users
✅ Quick signup with phone number  
✅ Automatic login after registration  
✅ Stay logged in (no repeated logins)  
✅ Browse available data packages  
✅ Purchase packages with Mobile Money  
✅ View active subscriptions  
✅ Track purchase history  
✅ Receive SMS notifications  

### For Admins
✅ Comprehensive dashboard with analytics  
✅ Create and manage data packages  
✅ View and export sales reports  
✅ Manage user accounts  
✅ Monitor revenue and transactions  
✅ Toggle package availability  

---

## 🛠️ Technology Stack

- **Backend**: Laravel (PHP Framework)
- **Frontend**: Plain HTML & CSS (No Bootstrap/Tailwind)
- **Database**: MySQL/MariaDB
- **Payment**: Paystack/Flutterwave (Mobile Money)
- **SMS**: Hubtel SMS API (Optional)
- **Server**: Apache/Nginx with PHP 8.1+

---

## 📁 Documentation Files

This project includes comprehensive documentation to guide you through the entire development process:

### 1. [REQUIREMENTS.md](./REQUIREMENTS.md)
Complete project requirements including:
- System requirements and technical stack
- User management specifications
- User portal features
- Admin panel functionality
- Database schema
- Payment integration details
- Security requirements
- UI/UX guidelines
- Testing requirements

### 2. [ARCHITECTURE.md](./ARCHITECTURE.md)
Technical architecture and design:
- System architecture diagram
- File structure
- Database relationships
- Route structure
- Implementation steps
- Session configuration
- Payment integration examples
- CSS design guidelines
- Security checklist

### 3. [IMPLEMENTATION_GUIDE.md](./IMPLEMENTATION_GUIDE.md)
Step-by-step implementation guide with:
- Quick start guide
- Phase-by-phase checklist
- Code snippets and examples
- Common commands
- Troubleshooting tips
- Testing credentials
- Deployment instructions
- Monitoring checklist

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Apache/Nginx web server

### Installation

1. **Clone or download this project**
```bash
cd wifi-portal
```

2. **Install dependencies**
```bash
composer install
```

3. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Edit .env file**
```env
DB_DATABASE=wifi_portal
DB_USERNAME=root
DB_PASSWORD=your_password

SESSION_LIFETIME=43200
SESSION_EXPIRE_ON_CLOSE=false
```

5. **Run migrations and seeders**
```bash
php artisan migrate
php artisan db:seed
```

6. **Start development server**
```bash
php artisan serve
```

7. **Access the application**
```
http://localhost:8000
```

---

## 📦 Database Structure

### Users Table
- id, name, phone, password, is_admin, remember_token, timestamps

### Packages Table
- id, name, duration, price, description, is_active, timestamps

### Purchases Table
- id, user_id, package_id, amount, status, payment_method, transaction_id, expires_at, timestamps

---

## 🔐 Default Credentials

### Admin Account
- **Phone**: 0200000000
- **Password**: admin123

*Change these credentials immediately in production!*

---

## 💳 Payment Integration

This system supports Ghana Mobile Money through:
- **Paystack** (Recommended)
- **Flutterwave**
- **Hubtel Payment Gateway**

### Setup Payment Gateway

1. Sign up for a payment gateway account
2. Get your API keys (Public & Secret)
3. Add keys to `.env`:
```env
PAYSTACK_PUBLIC_KEY=pk_test_xxxxx
PAYSTACK_SECRET_KEY=sk_test_xxxxx
```

4. Implement payment callbacks in `PurchaseController`

---

## 📱 Default Data Packages

The system comes pre-seeded with these packages:

| Package | Duration | Price (GHS) |
|---------|----------|-------------|
| 3 Hours Plan | 3 Hours | 2.00 |
| 5 Hours Plan | 5 Hours | 3.00 |
| 1 Day Plan | 1 Day | 5.00 |
| 3 Days Plan | 3 Days | 10.00 |
| 1 Week Plan | 1 Week | 20.00 |
| 1 Month Plan | 1 Month | 50.00 |

*You can modify these packages from the admin panel after deployment.*

---

## 🎨 Design Reference

The UI design is based on the ODOYE WiFi Portal style:
- Clean, modern card-based layout
- Blue-to-purple gradient buttons
- White cards with subtle shadows
- Responsive grid layout
- Mobile-first design approach

![Design Reference](./docs/design-reference.png)

---

## 🔧 Configuration

### Session Management (Persistent Login)

In `config/session.php`:
```php
'lifetime' => env('SESSION_LIFETIME', 43200), // 30 days
'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),
```

This ensures users stay logged in even after closing the browser.

### Phone Number Format

The system accepts Ghana phone numbers in these formats:
- `0200000000` (Local format)
- `+233200000000` (International format)

Phone validation is handled in the SignupRequest and LoginRequest.

---

## 📊 Features Roadmap

### Phase 1 (Current)
- [x] User registration and authentication
- [x] Package display and purchase
- [x] Admin dashboard
- [x] Package management
- [x] Sales reporting

### Phase 2 (Planned)
- [ ] Mobile Money payment integration
- [ ] SMS notifications
- [ ] Email notifications
- [ ] Voucher system
- [ ] Referral program

### Phase 3 (Future)
- [ ] Data usage monitoring
- [ ] Multiple device tracking
- [ ] Auto-renewal option
- [ ] Bandwidth management integration
- [ ] WhatsApp notifications

---

## 🧪 Testing

### Run Tests
```bash
php artisan test
```

### Test Scenarios

1. **User Registration**
   - Sign up with phone number
   - Verify auto-login
   - Check persistent session

2. **Package Purchase**
   - Browse packages
   - Initiate purchase
   - Complete payment
   - Verify activation

3. **Admin Operations**
   - Create package
   - Edit package
   - View sales
   - Export reports

---

## 🚀 Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Configure production database
- [ ] Set up SSL certificate (HTTPS)
- [ ] Configure payment gateway keys
- [ ] Run migrations on production: `php artisan migrate --force`
- [ ] Run seeders: `php artisan db:seed --force`
- [ ] Set proper file permissions
- [ ] Configure web server (Apache/Nginx)
- [ ] Set up automated backups
- [ ] Configure monitoring tools

### Deployment Commands
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📝 License

This project is open-source and available for personal and commercial use.

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

---

## 📞 Support

For support and questions:
- Check the [IMPLEMENTATION_GUIDE.md](./IMPLEMENTATION_GUIDE.md)
- Review [REQUIREMENTS.md](./REQUIREMENTS.md)
- Consult [ARCHITECTURE.md](./ARCHITECTURE.md)

---

## 🎓 Learning Resources

### Laravel Documentation
- [Laravel Official Docs](https://laravel.com/docs)
- [Laravel Authentication](https://laravel.com/docs/authentication)
- [Laravel Eloquent ORM](https://laravel.com/docs/eloquent)

### Payment Gateways
- [Paystack Documentation](https://paystack.com/docs)
- [Flutterwave Documentation](https://developer.flutterwave.com/docs)
- [Hubtel Payment API](https://developers.hubtel.com)

---

## ⚠️ Important Notes

1. **Security**: Always use HTTPS in production
2. **Passwords**: Change default admin password immediately
3. **Backups**: Set up automated database backups
4. **Testing**: Test payment integration thoroughly in sandbox mode
5. **Monitoring**: Monitor error logs and transaction failures

---

## 📈 Success Metrics

Track these metrics to measure success:
- Number of registered users
- Total revenue generated
- Average revenue per user
- Package popularity
- User retention rate
- Payment success rate

---

## 🙏 Acknowledgments

- Laravel Framework
- Ghana Mobile Money Operators
- Payment Gateway Providers
- Open Source Community

---

**Built with ❤️ for WiFi service providers in Ghana**

**Version**: 1.0.0  
**Last Updated**: May 14, 2026

---

## 🔗 Quick Links

- [Requirements Documentation](./REQUIREMENTS.md)
- [Architecture Guide](./ARCHITECTURE.md)
- [Implementation Checklist](./IMPLEMENTATION_GUIDE.md)

---

**Ready to start building? Follow the [IMPLEMENTATION_GUIDE.md](./IMPLEMENTATION_GUIDE.md) step by step!**
