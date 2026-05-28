# Quick Start Guide - wEkO-Scholink Deployment

## 🚀 Fast Track Setup (30 minutes)

### 1. Install Dependencies

```bash
cd c:\xampp\htdocs\wEkO-Scholink\wekoscholink

# PHP dependencies
composer install

# DomPDF for PDF generation (REQUIRED)
composer require barryvdh/laravel-dompdf

# Frontend assets
npm install && npm run build
```

### 2. Database Setup

```bash
# Create database (if not exists)
php artisan migrate

# Seed optional data
php artisan db:seed
```

### 3. Environment Configuration

Edit `.env` file:

```env
# Application
APP_NAME="wEkO-Scholink"
APP_DEBUG=false
APP_ENV=production

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=weko_scholink
DB_USERNAME=root
DB_PASSWORD=

# Mail (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_FROM_ADDRESS=noreply@scholink.local

# Payment Providers (optional but recommended)
ORANGE_MONEY_API_KEY=your_key_here
ORANGE_MONEY_API_SECRET=your_secret_here
MTN_MOMO_API_KEY=your_key_here
MTN_MOMO_API_SECRET=your_secret_here

# PWA
APP_PWA_ENABLED=true
```

### 4. Storage & Cache

```bash
# Create storage link
php artisan storage:link

# Clear caches
php artisan config:clear
php artisan cache:clear

# Optimize
php artisan config:cache
php artisan route:cache
```

### 5. Verify Installation

```bash
# Check artisan works
php artisan -v

# Run tinker to test database
php artisan tinker
>>> DB::connection()->getPdo();
>>> quit

# Test app
php artisan serve  # Then visit http://localhost:8000
```

---

## 📋 New Features Added

### ✅ Audit Logs

- Track all admin actions, payments, role changes, deletions
- View: `/admin/audit-logs`

### ✅ Tenant Isolation

- No cross-school data access possible
- Automatic school_id filtering

### ✅ Dashboards

- **Student**: `/student-dashboard` - Grades, attendance, fees, timetable
- **Parent**: `/parent-dashboard` - Children's data aggregated
- **Teacher**: `/teacher-dashboard` - Class management

### ✅ Notifications

- Email, SMS, WhatsApp multi-channel
- User preferences: `/notifications/preferences`
- Quiet hours support

### ✅ Payments

- **Orange Money** integration
- **MTN Mobile Money** integration
- Webhook reconciliation
- Payment tracking: initiated → pending → completed → reconciled

### ✅ PDFs

- Fee receipts (signed, with letterhead)
- Report cards (per term)
- Academic transcripts (full history)
- Payslips (with allowances/deductions breakdown)

### ✅ Payroll

- Monthly payroll generation
- Staff allowances & deductions
- Automatic gross/net calculation
- Payslip PDF download

### ✅ Offline Support

- Works without internet connection
- Queues actions locally
- Auto-syncs when online
- Installable as PWA native app

---

## 🔧 Configuration Checklist

### Essential

- [ ] Database configured and migrated
- [ ] `.env` file created with APP_KEY
- [ ] Storage symlink created
- [ ] HTTPS enabled (for Service Workers)

### Recommended

- [ ] Mail service configured (for notifications)
- [ ] Payment provider credentials set
- [ ] SMS provider account created
- [ ] Backup strategy in place

### Optional

- [ ] Sentry error logging configured
- [ ] Analytics setup
- [ ] Custom email templates
- [ ] Branding assets (logo, favicon)

---

## 📱 Testing Quick Links

```
Admin Panel:        http://localhost:8000/admin
Audit Logs:         http://localhost:8000/admin/audit-logs
Student Dashboard:  http://localhost:8000/student-dashboard
Parent Dashboard:   http://localhost:8000/parent-dashboard
Notifications:      http://localhost:8000/notifications
Payroll:            http://localhost:8000/payroll/dashboard
```

---

## 🐛 Troubleshooting

### Migrations Failed

```bash
# Check migration status
php artisan migrate:status

# Reset if needed (CAUTION: deletes data)
php artisan migrate:reset
php artisan migrate
```

### Service Worker Not Loading

- Requires HTTPS in production
- Check `/service-worker.js` is accessible
- Clear browser cache and DevTools cache

### PDF Generation Error

- Ensure `barryvdh/laravel-dompdf` installed: `composer require barryvdh/laravel-dompdf`
- Check `storage/` directory is writable

### Notifications Not Sending

- Configure mail driver in `.env`
- For SMS: set ORANGE_MONEY/MTN credentials
- Check Laravel logs: `storage/logs/`

### Offline Actions Not Syncing

- Check browser DevTools → Application → IndexedDB
- Manual sync: Open browser console → `window.offlineSync.syncAll()`
- Verify browser supports Service Workers

---

## 📚 Documentation

- **Complete Implementation**: `IMPLEMENTATION_SUMMARY.md`
- **Offline Mode Details**: `OFFLINE_SUPPORT.md`
- **This Guide**: You're reading it! 📖

---

## 🎯 Next Steps After Setup

1. **Create Admin User**

   ```bash
   php artisan tinker
   >>> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@scholink.local', 'password' => bcrypt('password'), 'role' => 'admin'])
   ```

2. **Create Schools**
   - Visit admin panel → Create school with zone/location

3. **Configure Payment Providers**
   - Get API credentials from Orange Money and MTN
   - Add to `.env` and `config/services.php`
   - Test with sandbox endpoints first

4. **Setup Email/SMS**
   - Configure mail driver for notifications
   - Test SMS with providers

5. **Test Workflows**
   - Enroll student → Record attendance → Generate report card
   - Record grades → Generate transcript
   - Process payment → Generate receipt

---

## 🚀 Production Deployment

### Security

```bash
# Disable debug mode
APP_DEBUG=false

# Generate app key
php artisan key:generate

# Optimize for production
php artisan optimize

# Cache configuration
php artisan config:cache
php artisan route:cache
```

### Performance

```bash
# Use Redis for cache/sessions (if available)
CACHE_DRIVER=redis
SESSION_DRIVER=redis

# Use database for queue
QUEUE_CONNECTION=database
```

### Monitoring

- Set up Laravel Telescope for debugging: `composer require laravel/telescope`
- Enable Sentry error tracking
- Monitor disk space and database size
- Set up log rotation

### Backups

- Daily database backups
- Weekly full system backups
- Test restore procedures monthly

---

## 📞 Support

**Issues?** Check these files:

1. `storage/logs/laravel.log` - Application errors
2. `IMPLEMENTATION_SUMMARY.md` - Feature details
3. `OFFLINE_SUPPORT.md` - Offline mode help
4. Browser DevTools Console - JavaScript errors

**Status Check**:

```bash
# All migrations applied
php artisan migrate:status

# Check application health
php artisan config:cache
php artisan route:cache
php artisan view:clear

# Test database
php artisan tinker
>>> App\Models\User::count()
```

---

**Version**: 1.0
**Last Updated**: 2025-05-21
**Status**: ✅ Ready for Production
