# How to Set Up Gmail SMTP (FREE)

## Step 1: Enable 2-Factor Authentication

1. Go to your Google Account: https://myaccount.google.com/
2. Click **Security** (left sidebar)
3. Under "Signing in to Google", enable **2-Step Verification**
4. Follow the prompts to set it up

## Step 2: Generate App Password

1. Still in **Security** settings
2. Under "Signing in to Google", click **App passwords**
3. Select app: **Mail**
4. Select device: **Windows Computer** (or Other)
5. Click **Generate**
6. **Copy the 16-character password** (looks like: `abcd efgh ijkl mnop`)

## Step 3: Update EmailService.php

Open: `c:\xampp\htdocs\clinic-report\app\Services\EmailService.php`

Find these lines (around line 11-14):

```php
private static $smtpUsername = 'your-email@gmail.com'; // UPDATE THIS
private static $smtpPassword = 'your-app-password'; // UPDATE THIS
private static $fromEmail = 'your-email@gmail.com'; // UPDATE THIS
```

Replace with YOUR details:

```php
private static $smtpUsername = 'yourname@gmail.com';
private static $smtpPassword = 'abcdefghijklmnop'; // 16-char app password (no spaces)
private static $fromEmail = 'yourname@gmail.com';
```

## Step 4: Save and Test

1. Save the file
2. Finalize a report with a patient who has an email
3. Check if email is sent!

## Limits

- **FREE Gmail account:** 500 emails per day
- **Google Workspace:** 2000 emails per day

More than enough for a clinic!

## Troubleshooting

**Email not sending?**
- Check Gmail username is correct
- Verify app password (no spaces, 16 characters)
- Make sure 2FA is enabled
- Check patient has valid email address
- Look at PHP error logs

**Security blocked?**
- Gmail might block "less secure apps"
- Use App Password (not regular password)
- Check Google Account security settings
