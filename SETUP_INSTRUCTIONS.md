# How to Run the Laravel E-Commerce Project

## Step-by-Step Setup Instructions

### 1. Install Dependencies

First, make sure you have Composer and Node.js installed. Then run:

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 2. Set Up Environment File

Create or update your `.env` file with these settings:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:367LXVBAgyuP7HnRwDFT1Dz+Sp6V5e/afygTHYcVnDg=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alentijo_db
DB_USERNAME=root
DB_PASSWORD=

GOOGLE_CLIENT_ID=822913091175-kmcg0caadvhlfih5gunstchibn93riel.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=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
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/callback
```

**Important:** Make sure your MySQL database `alentijo_db` exists. If not, create it:
```sql
CREATE DATABASE alentijo_db;
```

### 3. Generate Application Key (if needed)

```bash
php artisan key:generate
```

### 4. Run Database Migrations

This creates all the necessary database tables:

```bash
php artisan migrate --force
```

### 5. Seed the Database

This creates the admin user:

```bash
php artisan db:seed
```

**Admin Credentials:**
- Email: `admin@example.com`
- Password: `admin12`

### 6. Create Storage Link

This links the storage directory for file uploads:

```bash
php artisan storage:link
```

### 7. Build Frontend Assets

```bash
npm run build
```

Or for development with hot reload:

```bash
npm run dev
```

### 8. Start the Development Server

```bash
php artisan serve
```

The application will be available at: **http://127.0.0.1:8000**

## Quick Start (All-in-One)

If you want to run everything at once, you can use the setup script:

```bash
# Windows
setup.bat

# Or manually run these commands in sequence:
composer install
npm install
php artisan migrate --force
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

## Accessing the Application

### User Pages:
- **Home/Properties:** http://127.0.0.1:8000
- **Login:** http://127.0.0.1:8000/login
- **Register:** http://127.0.0.1:8000/register
- **Products:** http://127.0.0.1:8000/products

### Admin Pages:
- **Admin Dashboard:** http://127.0.0.1:8000/admin/dashboard
- **Manage Products:** http://127.0.0.1:8000/admin/products

## Troubleshooting

### If you get permission errors:
```bash
# Windows - Grant permissions
icacls "bootstrap\cache" /grant Users:F /T
icacls "storage" /grant Users:F /T
```

### If database connection fails:
- Make sure MySQL is running
- Check your database credentials in `.env`
- Verify the database `alentijo_db` exists

### If you see "Package discovery" errors:
These are warnings related to OneDrive paths and won't prevent the app from running. You can ignore them or move the project outside OneDrive.

## Next Steps After Setup

1. **Login as Admin:**
   - Go to http://127.0.0.1:8000/login
   - Use: admin@example.com / admin12
   - Access admin dashboard to add products (houses)

2. **Create User Account:**
   - Register a new account or use Google OAuth
   - Browse properties, add to cart, and place orders

3. **Add Products:**
   - As admin, go to Admin → Products → Add New Product
   - Fill in house details (title, description, price, location, etc.)
   - Upload images

Enjoy your e-commerce platform! 🏠

