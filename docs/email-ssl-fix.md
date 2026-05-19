# Email System - SSL/TLS Issue Fix

## Problem
The email system is failing with an OpenSSL error when trying to connect to Gmail SMTP.

**Error:** `stream_socket_enable_crypto(): SSL operation failed with code 1. OpenSSL Error messages: error:0A000010:SSL routines::wrong version number`

## Root Cause
- XAMPP's PHP OpenSSL configuration
- TLS version mismatch
- SSL certificate verification issues

## Solutions

### Option 1: Enable OpenSSL Extension (Requires Apache Restart)

1. Open `C:\xampp\php\php.ini`
2. Find line: `;extension=openssl`
3. Remove semicolon: `extension=openssl`
4. **Restart Apache** in XAMPP Control Panel
5. Test again

### Option 2: Use PHPMailer Library (Recommended)

PHPMailer handles SSL/TLS connections better than native PHP sockets.

**Download PHPMailer:**
1. Go to: https://github.com/PHPMailer/PHPMailer/releases
2. Download latest release ZIP
3. Extract to `c:\xampp\htdocs\clinic-report\vendor\phpmailer`

**OR use Composer:**
```bash
composer require phpmailer/phpmailer
```

### Option 3: Use Alternative Email Service

Instead of Gmail SMTP, use:
- **SendGrid** (Free tier: 100 emails/day)
- **Mailgun** (Free tier: 5,000 emails/month)
- **Amazon SES** (Very cheap, reliable)

## Quick Fix for Now

**Restart Apache:**
1. Open XAMPP Control Panel
2. Click "Stop" on Apache
3. Wait 2 seconds
4. Click "Start" on Apache
5. Test email again: `http://localhost/clinic-report/test-email.php`

This should enable the OpenSSL extension that was just configured.
