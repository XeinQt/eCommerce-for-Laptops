# Mailtrap Setup Guide

This guide will help you configure Mailtrap for email testing in your Laravel application.

## What is Mailtrap?

Mailtrap is an email testing service that captures all emails sent by your application without actually sending them to real recipients. This is perfect for development and testing.

## Step 1: Create a Mailtrap Account

1. Go to [https://mailtrap.io](https://mailtrap.io)
2. Sign up for a free account (no credit card required)
3. Verify your email address

## Step 2: Get Your Mailtrap Credentials

1. After logging in, go to **Email Testing** → **Inboxes**
2. Click on your inbox (or create a new one)
3. Select **SMTP Settings** tab
4. Choose **Laravel** from the integration dropdown
5. You'll see your credentials:
   - **Host**: `sandbox.smtp.mailtrap.io`
   - **Port**: `2525` (or `465` for SSL, `587` for TLS)
   - **Username**: (your Mailtrap username)
   - **Password**: (your Mailtrap password)

## Step 3: Configure Your .env File

Add these settings to your `.env` file:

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

Replace:
- `your_mailtrap_username` with your actual Mailtrap username
- `your_mailtrap_password` with your actual Mailtrap password
- `noreply@yourapp.com` with your desired sender email
- `"${APP_NAME}"` will use your app name from APP_NAME in .env

## Step 4: Test Email Sending

1. Register a new user account in your application
2. Check your Mailtrap inbox - you should see the verification email
3. Click on the email to view its contents
4. Click the verification link in the email to verify the user's email

## Step 5: View Emails in Mailtrap

- All emails sent by your application will appear in your Mailtrap inbox
- You can view the HTML, plain text, and raw email content
- You can also check email headers and debug information

## Troubleshooting

### Emails not appearing in Mailtrap

1. Check that your `.env` file has the correct Mailtrap credentials
2. Clear Laravel config cache: `php artisan config:clear`
3. Make sure you're using the correct port (2525 for TLS)
4. Check Laravel logs: `storage/logs/laravel.log`

### Email verification not working

1. Make sure `APP_URL` in `.env` matches your application URL
2. Check that email verification routes are properly set up
3. Verify that the User model implements `MustVerifyEmail`

## Production Setup

When deploying to production, you'll need to:
1. Replace Mailtrap with a real email service (SendGrid, Mailgun, AWS SES, etc.)
2. Update your `.env` file with production email credentials
3. Test email sending in a staging environment first

## Additional Resources

- [Mailtrap Documentation](https://mailtrap.io/docs)
- [Laravel Mail Documentation](https://laravel.com/docs/mail)

