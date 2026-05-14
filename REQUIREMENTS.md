# WiFi Portal System - Requirements Document

## Project Overview
A web-based WiFi portal system for managing internet access through Starlink with Grandstream access point. Users can purchase data packages, and administrators can manage packages and view sales.

---

## 1. SYSTEM REQUIREMENTS

### 1.1 Technical Stack
- **Backend Framework**: Laravel (PHP)
- **Frontend**: Plain HTML & CSS (No frameworks like Bootstrap, Tailwind, Vue, React)
- **Database**: MySQL/MariaDB
- **Server**: Apache/Nginx with PHP 8.1+
- **Authentication**: Laravel's built-in authentication
- **Session Management**: Persistent login (Remember Me functionality)

### 1.2 Infrastructure
- **Internet Provider**: Starlink
- **Access Point**: Grandstream
- **Hosting**: Local server or cloud hosting
- **SSL**: Required for secure transactions

---

## 2. USER MANAGEMENT

### 2.1 User Registration (Signup)
**Fields Required:**
- Name (Full name)
- Phone Number (Primary identifier, must be unique)
- Password (Minimum 6 characters)
- Password Confirmation

**Business Rules:**
- Phone number is the unique identifier (not email)
- Phone number must be validated for Ghana format (+233 or 0)
- After successful signup, user is automatically logged in
- User session persists indefinitely (remember me enabled by default)
- No email verification required

### 2.2 User Login
**Fields Required:**
- Phone Number
- Password

**Business Rules:**
- Login uses phone number instead of email
- "Remember Me" functionality enabled by default
- After login, user stays logged in across browser sessions
- Failed login attempts should be tracked (security)
- Redirect to user dashboard after successful login

### 2.3 User Session Management
**Requirements:**
- User should NOT be logged out automatically
- Session should persist even after browser close
- User only logs out when they explicitly click "Logout"
- Session token stored in secure cookie
- Session lifetime: 30 days or until manual logout

---

## 3. USER PORTAL

### 3.1 User Dashboard
**Features:**
- Display available data packages
- Show user's name and phone number
- Display active/current package (if any)
- Show package expiration date/time
- Display purchase history
- Quick access to buy packages

### 3.2 Package Display (Main Screen)
**Layout:**
- Grid/card layout showing all available packages
- Each package card displays:
  - Package name (e.g., "3 Hours Plan")
  - Duration (e.g., "3 Hours", "1 Day", "1 Week")
  - Price in GHS (Ghana Cedis)
  - "Buy Now" button

**Package Categories (from reference image):**
1. 3 Hours Plan - GHS 2.00
2. 5 Hours Plan - GHS 3.00
3. 1 Day Plan - GHS 5.00
4. 3 Days Plan - GHS 10.00
5. 1 Week Plan - (Price to be set)
6. 1 Month Plan - (Price to be set)

### 3.3 Package Purchase Flow
**Steps:**
1. User clicks "Buy Now" on a package
2. System displays payment confirmation page
3. User confirms purchase
4. Payment processing (Mobile Money integration)
5. Upon successful payment:
   - Create purchase record
   - Set expiration time (current time + package duration)
   - Show success message
   - Redirect to dashboard showing active package
6. If payment fails:
   - Show error message
   - Allow retry

### 3.4 Purchase History
**Display:**
- List of all purchases made by user
- Show: Package name, Purchase date, Amount, Status, Expiration date
- Filter by: Active, Expired, Failed
- Pagination for long lists

---

## 4. ADMIN PANEL

### 4.1 Admin Authentication
**Requirements:**
- Separate admin flag in user table (is_admin boolean)
- Admin users login through same login page
- After login, admins redirected to admin dashboard
- Regular users cannot access admin routes

### 4.2 Admin Dashboard
**Metrics/Overview:**
- Total revenue (all time)
- Revenue today
- Revenue this week
- Revenue this month
- Total number of users
- Active users (with active packages)
- Total packages sold
- Recent transactions (last 10)

### 4.3 Package Management
**Features:**
- **Create New Package:**
  - Name
  - Duration (dropdown: 1 Hour, 3 Hours, 5 Hours, 1 Day, 3 Days, 1 Week, 2 Weeks, 1 Month)
  - Price (GHS)
  - Description (optional)
  - Active/Inactive status

- **Edit Package:**
  - Modify all package details
  - Cannot delete package if it has associated purchases
  - Can deactivate instead

- **List All Packages:**
  - View all packages in table format
  - Show: Name, Duration, Price, Status, Actions (Edit, Toggle Active)
  - Indicate active/inactive with color coding

### 4.4 Sales Management
**Features:**
- **View All Purchases:**
  - Complete list of all transactions
  - Columns: ID, User Name, User Phone, Package Name, Amount, Status, Purchase Date, Expiration Date
  - Filter by:
    - Date range
    - Status (Pending, Completed, Failed)
    - User
    - Package
  - Search by phone number or name
  - Export to CSV/Excel

- **Sales Reports:**
  - Daily sales summary
  - Weekly sales summary
  - Monthly sales summary
  - Package popularity report
  - Revenue trends graph

### 4.5 User Management (Admin)
**Features:**
- View all users
- Search users by name or phone
- View user's purchase history
- Manually activate/deactivate user accounts
- View user details (name, phone, registration date, total purchases, total spent)

---

## 5. DATABASE SCHEMA

### 5.1 Users Table
```
- id (Primary Key)
- name (VARCHAR 255)
- phone (VARCHAR 20, UNIQUE)
- password (VARCHAR 255, HASHED)
- is_admin (BOOLEAN, DEFAULT false)
- remember_token (VARCHAR 100)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### 5.2 Packages Table
```
- id (Primary Key)
- name (VARCHAR 255)
- duration (VARCHAR 50) - e.g., "3 Hours", "1 Day"
- price (DECIMAL 10,2)
- description (TEXT, NULLABLE)
- is_active (BOOLEAN, DEFAULT true)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### 5.3 Purchases Table
```
- id (Primary Key)
- user_id (Foreign Key -> users.id)
- package_id (Foreign Key -> packages.id)
- amount (DECIMAL 10,2)
- status (VARCHAR 50) - pending, completed, failed
- payment_method (VARCHAR 50, NULLABLE) - mobile_money, card, cash
- transaction_id (VARCHAR 100, NULLABLE)
- expires_at (TIMESTAMP, NULLABLE)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

---

## 6. PAYMENT INTEGRATION

### 6.1 Payment Methods
**Primary Method**: Mobile Money (MTN Mobile Money, Vodafone Cash, AirtelTigo Money)

### 6.2 Payment Flow
1. User selects package
2. User selects payment method (Mobile Money)
3. User enters mobile money number
4. System initiates payment request to payment gateway
5. User receives prompt on phone to authorize payment
6. User authorizes payment
7. Payment gateway sends callback to system
8. System updates purchase status and activates package

### 6.3 Payment Gateway
**Recommended for Ghana:**
- Paystack (supports Mobile Money)
- Flutterwave (supports Mobile Money)
- Hubtel Payment Gateway (Ghana-specific)

### 6.4 Payment Status Handling
- **Pending**: Payment initiated, waiting for confirmation
- **Completed**: Payment successful, package activated
- **Failed**: Payment failed or canceled

---

## 7. SECURITY REQUIREMENTS

### 7.1 Authentication Security
- Passwords hashed using bcrypt (Laravel default)
- CSRF protection on all forms
- Rate limiting on login attempts (max 5 attempts per 15 minutes)
- Secure session management
- HTTP-only cookies for session tokens

### 7.2 Authorization
- Middleware to protect user routes (auth middleware)
- Middleware to protect admin routes (auth + admin middleware)
- Users cannot access other users' data
- Regular users cannot access admin panel

### 7.3 Data Protection
- Phone numbers stored in consistent format
- Sensitive data encrypted at rest (payment details)
- SSL/TLS for all connections
- Regular database backups

### 7.4 Input Validation
- Server-side validation on all forms
- SQL injection prevention (Laravel Eloquent ORM)
- XSS protection (Laravel Blade escaping)
- Phone number format validation

---

## 8. USER INTERFACE REQUIREMENTS

### 8.1 Design Style (Based on Reference Image)
**Color Scheme:**
- Primary: Blue gradient (#3b82f6 to #8b5cf6)
- Background: Light gray/white
- Cards: White with subtle shadow
- Text: Dark gray (#1f2937)
- Accent: Purple for "Buy Now" buttons

**Layout:**
- Clean, modern card-based design
- Responsive (mobile-friendly)
- Grid layout for packages (2 columns on mobile, 3-4 on desktop)
- Top navigation bar with logo and user menu

### 8.2 Navigation
**User Portal:**
- Dashboard (default view with packages)
- My Subscriptions (active packages)
- Purchase History
- Profile/Settings
- Logout

**Admin Panel:**
- Dashboard (overview & stats)
- Packages Management
- Sales Management
- Users Management
- Logout

### 8.3 Responsive Design
- Mobile-first approach
- Works on phones (minimum 360px width)
- Tablet optimization (768px+)
- Desktop optimization (1024px+)
- Touch-friendly buttons and inputs

---

## 9. NOTIFICATION SYSTEM

### 9.1 User Notifications
- SMS notification on successful purchase
- SMS notification 1 hour before package expiration
- Success/error messages on all actions (flash messages)

### 9.2 Admin Notifications
- Email notification on new purchase
- Daily sales summary email (optional)
- Alert on failed payments

---

## 10. REPORTING & ANALYTICS

### 10.1 Admin Reports
- Daily sales report
- Weekly sales report
- Monthly sales report
- Package performance report
- User growth report
- Revenue trends

### 10.2 Export Features
- Export sales data to CSV
- Export user list to CSV
- Export purchase history to CSV
- Date range filtering for exports

---

## 11. ADDITIONAL FEATURES (FUTURE ENHANCEMENTS)

### 11.1 Phase 2 Features
- Voucher/promo code system
- Referral program
- Package bundles (discounts for multiple purchases)
- Auto-renewal option
- Multiple device tracking per user
- Data usage monitoring

### 11.2 Integration Opportunities
- WhatsApp notifications
- SMS API for notifications
- Email marketing integration
- Analytics dashboard (Google Analytics)
- Bandwidth management integration with Grandstream

---

## 12. DEPLOYMENT REQUIREMENTS

### 12.1 Server Requirements
- PHP 8.1 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Apache/Nginx web server
- SSL certificate
- Minimum 2GB RAM
- 20GB storage

### 12.2 Environment Configuration
- Production environment variables
- Database credentials
- Payment gateway API keys
- Session configuration
- Cache configuration (Redis/Memcached recommended)

### 12.3 Performance
- Page load time < 2 seconds
- API response time < 500ms
- Handle 100+ concurrent users
- Database query optimization
- Asset minification (CSS/JS)

---

## 13. TESTING REQUIREMENTS

### 13.1 Testing Checklist
- [ ] User registration works correctly
- [ ] User auto-login after signup
- [ ] Persistent login (remember me)
- [ ] Package purchase flow
- [ ] Payment integration
- [ ] Admin package creation/editing
- [ ] Sales reporting accuracy
- [ ] Mobile responsiveness
- [ ] Security (SQL injection, XSS, CSRF)
- [ ] Browser compatibility (Chrome, Firefox, Safari, Edge)

---

## 14. MAINTENANCE & SUPPORT

### 14.1 Backup Strategy
- Daily database backups
- Weekly full system backups
- Backup retention: 30 days
- Automated backup to cloud storage

### 14.2 Monitoring
- Server uptime monitoring
- Application error logging
- Payment gateway status monitoring
- Database performance monitoring

### 14.3 Updates
- Regular security updates
- Laravel framework updates
- PHP version updates
- Database optimization

---

## 15. DOCUMENTATION DELIVERABLES

### 15.1 User Documentation
- User guide (how to sign up, buy packages)
- FAQ section
- Troubleshooting guide

### 15.2 Admin Documentation
- Admin manual
- Package management guide
- Sales report guide
- System configuration guide

### 15.3 Technical Documentation
- Installation guide
- Database schema documentation
- API documentation (if applicable)
- Deployment guide
- Environment setup guide

---

## 16. SUCCESS METRICS

### 16.1 Key Performance Indicators (KPIs)
- Number of registered users
- Conversion rate (signups to purchases)
- Average revenue per user
- Package popularity
- User retention rate
- Payment success rate
- System uptime percentage

---

## PROJECT TIMELINE (Estimated)

### Phase 1: Core Development (2-3 weeks)
- Database setup and migrations
- Authentication system
- User portal (package display & purchase)
- Basic admin panel

### Phase 2: Payment Integration (1 week)
- Mobile Money integration
- Payment flow testing
- Transaction handling

### Phase 3: Admin Features (1 week)
- Package management
- Sales reporting
- User management

### Phase 4: UI/UX Polish (1 week)
- CSS styling (matching reference design)
- Responsive design
- User experience improvements

### Phase 5: Testing & Deployment (1 week)
- Comprehensive testing
- Bug fixes
- Deployment setup
- Documentation

**Total Estimated Time**: 6-7 weeks

---

## NOTES & CONSIDERATIONS

1. **Phone Number Format**: Decide on consistent format for Ghana phone numbers
2. **Currency**: All prices in Ghana Cedis (GHS)
3. **Time Zone**: Africa/Accra (Ghana Standard Time)
4. **Language**: English
5. **Payment Gateway**: Choose between Paystack, Flutterwave, or Hubtel
6. **SMS Provider**: For notifications (e.g., Hubtel SMS API)
7. **Grandstream Integration**: May require API for bandwidth control (future feature)

---

## APPROVAL CHECKLIST

- [ ] Requirements reviewed and approved
- [ ] Database schema approved
- [ ] UI/UX design approved (reference image)
- [ ] Payment gateway selected
- [ ] Hosting provider selected
- [ ] Timeline approved
- [ ] Budget approved

---

**Document Version**: 1.0
**Date**: May 14, 2026
**Prepared for**: WiFi Portal Project (Starlink + Grandstream)
