# Email Verification with Mailtrap Setup

## Overview
This application uses Mailtrap for email testing and verification. When users register or sign in, they receive email verification notifications that appear in your Mailtrap inbox.

## How It Works

### Registration Flow:
1. User fills out the registration form (optionally uploads profile picture)
2. User account is created
3. **Email verification notification is automatically sent to Mailtrap**
4. User is redirected to login page with success message
5. User must verify email before logging in

### Login Flow:
1. User attempts to login
2. System checks if email is verified
3. If not verified, user is logged out and redirected to login with error message
4. If verified, user is logged in successfully

## Mailtrap Configuration

### Step 1: Get Mailtrap Credentials
1. Go to [Mailtrap.io](https://mailtrap.io)
2. Sign up or log in
3. Create a new inbox (or use existing)
4. Go to "SMTP Settings" → "Laravel 7+"
5. Copy your credentials

### Step 2: Update .env File
Add these lines to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourapp.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Step 3: Test Email Verification
1. Register a new account
2. Check your Mailtrap inbox
3. You should see the verification email
4. Click the verification link in Mailtrap
5. You'll be redirected and can now login

## Email Verification Routes

- `/email/verify` - Shows verification notice page
- `/email/verify/{id}/{hash}` - Verifies email when link is clicked
- `/email/verification-notification` - Resends verification email

## Features

✅ Automatic email verification on registration
✅ Email verification check on login
✅ Resend verification email option
✅ Beautiful verification page with Mailtrap info
✅ Profile picture upload during registration (optional)
✅ Secure signed verification links

## Troubleshooting

### Emails not appearing in Mailtrap:
1. Check `.env` file has correct Mailtrap credentials
2. Run `php artisan config:clear`
3. Check Mailtrap inbox is active
4. Verify SMTP settings match Mailtrap dashboard

### Verification link not working:
1. Make sure `APP_URL` in `.env` is correct
2. Check that signed route middleware is working
3. Verify the link hasn't expired

### User can't login after registration:
- This is expected! Users must verify email first
- Check Mailtrap for the verification email
- Use "Resend Verification Email" if needed

