# Mailtrap Troubleshooting Guide

## ✅ Mailtrap Test Results

The test email was sent successfully! This means Mailtrap is configured correctly.

## Common Issues and Solutions

### 1. Emails Not Appearing in Mailtrap

**Check these:**

1. **Verify .env Configuration:**
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=sandbox.smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=dbc26285b98f3f
   MAIL_PASSWORD=7f3bbf8394f346
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=noreply@yourapp.com
   MAIL_FROM_NAME="${APP_NAME}"
   ```

2. **Clear Config Cache:**
   ```bash
   php artisan config:clear
   ```

3. **Check Mailtrap Inbox:**
   - Go to https://mailtrap.io/inboxes
   - Make sure you're checking the correct inbox
   - Check if inbox is active (not paused)

4. **Test Email Sending:**
   ```bash
   php artisan mail:test
   ```

### 2. Verification Emails Not Sending

**Possible Causes:**

1. **User Model Issues:**
   - Make sure `User` model implements `MustVerifyEmail`
   - Check `app/Models/User.php`

2. **Event Not Firing:**
   - The `Registered` event should fire automatically
   - Check Laravel logs: `storage/logs/laravel.log`

3. **Email Queue Issues:**
   - If using queues, make sure queue worker is running
   - For testing, emails should send immediately

### 3. Verification Link Not Working

**Check:**

1. **APP_URL in .env:**
   ```env
   APP_URL=http://127.0.0.1:8000
   ```
   - Must match your actual application URL
   - No trailing slash

2. **Signed Route Middleware:**
   - Verification links use signed routes
   - Make sure `APP_KEY` is set in .env

3. **Link Expiration:**
   - Links don't expire by default
   - Check if link was copied correctly from Mailtrap

### 4. Configuration Issues

**Fixed Issues:**
- ✅ Changed `scheme` to `encryption` in mail config (Laravel 11 uses `encryption`)
- ✅ Added error logging for email sending
- ✅ Created test command to verify Mailtrap connection

### 5. Testing Email Verification

**Steps:**

1. Register a new account
2. Check Laravel logs: `storage/logs/laravel.log`
3. Look for: "Verification email sent to: [email]"
4. Check Mailtrap inbox
5. Click verification link
6. Try logging in

### 6. Debug Commands

**Test Mailtrap Connection:**
```bash
php artisan mail:test
```

**Check Mail Configuration:**
```bash
php artisan config:show mail
```

**Clear All Caches:**
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

**Check Logs:**
```bash
# Windows PowerShell
Get-Content storage/logs/laravel.log -Tail 100

# Or open the file directly
```

### 7. Mailtrap Dashboard

- **Inbox URL:** https://mailtrap.io/inboxes
- **Check:** Email Testing → Inboxes → Your Inbox
- **Verify:** SMTP Settings match your .env file

### 8. Still Not Working?

1. **Check Laravel Logs:**
   - Look for errors in `storage/logs/laravel.log`
   - Search for "mail", "smtp", "verification"

2. **Verify Credentials:**
   - Double-check Mailtrap username and password
   - Make sure no extra spaces in .env file

3. **Test with Simple Email:**
   ```bash
   php artisan mail:test
   ```
   If this works, the issue is with verification emails specifically

4. **Check Network/Firewall:**
   - Make sure port 2525 is not blocked
   - Check if antivirus is blocking SMTP connections

## Current Configuration Status

✅ Mail Driver: `smtp`
✅ SMTP Host: `sandbox.smtp.mailtrap.io`
✅ SMTP Port: `2525`
✅ SMTP Encryption: `tls`
✅ Username: Set
✅ Password: Set
✅ Test Email: Sent Successfully

## Next Steps

1. Register a new account
2. Check Mailtrap inbox immediately
3. If email doesn't appear, check Laravel logs
4. Use "Resend Verification Email" button if needed

