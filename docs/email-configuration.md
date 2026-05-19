# Email Configuration Guide for Clinic Report System

## Current Email Setup

**Email Method:** Native PHP `mail()` function (NOT an API)

The system uses PHP's built-in `mail()` function, which requires a mail server to be configured.

---

## Why Emails Are Not Sending

XAMPP by default does NOT have email configured. You need one of these options:

### Option 1: Use XAMPP Mercury (Local Testing Only)
- Mercury Mail Server comes with XAMPP
- Good for local testing
- Emails won't actually send to real addresses
- **Not recommended for production**

### Option 2: Use Gmail SMTP (Recommended)
- Use Gmail to send real emails
- Requires Gmail account
- Needs App Password (not regular password)
- **Best for production use**

### Option 3: Use SendGrid/Mailgun API
- Professional email service
- Requires account signup
- More reliable for production
- Requires code changes

---

## Quick Fix: Configure Gmail SMTP

I'll update the EmailService to use Gmail SMTP instead of native mail().

### Steps:

1. **Get Gmail App Password:**
   - Go to Google Account settings
   - Enable 2-Factor Authentication
   - Generate App Password for "Mail"
   - Copy the 16-character password

2. **Update EmailService** (I'll do this for you)

3. **Test email sending**

---

## Alternative: Test Without Email

The system still works without email! You can:
- Copy the report link manually
- Share the QR code
- Access reports via the admin panel

The verification token and QR code are already generated and working!

---

Would you like me to:
1. Update the system to use Gmail SMTP? (You'll need to provide Gmail credentials)
2. Keep it as-is and just use the QR code/link sharing?
3. Set up a different email service?
